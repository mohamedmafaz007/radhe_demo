<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChitScheme;
use App\Models\ChitParticipant;
use App\Models\ChitInstallment;
use App\Models\ChitPayment;
use App\Models\ChitAuditLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ChitFundsController extends Controller
{
    /**
     * Chit Funds Management Central Router / Overview Dashboard
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'overview');
        if ($tab === 'payments') {
            $tab = 'payment-details';
        }

        // Auto-update overdue installments if due date has passed
        ChitInstallment::where('status', 'pending')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);

        // 1. Overview Statistics
        $totalParticipants = ChitParticipant::count();
        $activeParticipants = ChitParticipant::where('status', 'active')->count();
        $completedParticipants = ChitParticipant::where('status', 'completed')->count();

        $totalCollected = ChitPayment::where('status', 'verified')->sum('amount');
        $totalExpected = ChitParticipant::sum('total_scheme_amount');
        $totalPending = max(0, $totalExpected - $totalCollected);

        // Current month calculations
        $currentMonthStart = Carbon::now()->startOfMonth();
        $currentMonthEnd = Carbon::now()->endOfMonth();

        $paymentsThisMonth = ChitPayment::where('status', 'verified')
            ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
            ->sum('amount');
        $paymentsThisMonthCount = ChitPayment::where('status', 'verified')
            ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
            ->count();

        // Active pending or overdue installments due up to the end of current month
        $pendingInstallmentsBaseQuery = ChitInstallment::with(['participant.scheme'])
            ->whereIn('status', ['pending', 'overdue'])
            ->whereHas('participant', function ($q) {
                $q->where('status', 'active');
            })
            ->where(function ($q) {
                $q->where('due_date', '<=', Carbon::now()->endOfMonth())
                  ->orWhere('status', 'overdue');
            });

        $installmentsPendingThisMonth = (clone $pendingInstallmentsBaseQuery)->sum('amount');
        $installmentsPendingThisMonthCount = (clone $pendingInstallmentsBaseQuery)->count();

        // Bonus liability
        $totalBonusLiability = ChitParticipant::whereIn('status', ['active', 'completed'])->sum('bonus_amount');

        // First 10 offer claimed
        $firstTenClaimed = ChitParticipant::where('is_first_ten_offer', true)->count();

        $stats = [
            'total_participants' => $totalParticipants,
            'active_participants' => $activeParticipants,
            'completed_participants' => $completedParticipants,
            'total_collected' => $totalCollected,
            'total_expected' => $totalExpected,
            'total_pending' => $totalPending,
            'payments_this_month' => $paymentsThisMonth,
            'payments_this_month_count' => $paymentsThisMonthCount,
            'pending_this_month' => $installmentsPendingThisMonth,
            'pending_this_month_count' => $installmentsPendingThisMonthCount,
            'total_bonus_liability' => $totalBonusLiability,
            'first_ten_claimed' => $firstTenClaimed,
            'first_ten_remaining' => max(0, 10 - $firstTenClaimed),
        ];

        // 2. Schemes with aggregated metrics
        $schemes = ChitScheme::withCount([
            'participants',
            'participants as active_count' => function ($q) {
                $q->where('status', 'active');
            },
            'participants as completed_count' => function ($q) {
                $q->where('status', 'completed');
            }
        ])->orderBy('sort_order')->get();

        foreach ($schemes as $sch) {
            $sch->total_collected = ChitPayment::whereHas('participant', function ($q) use ($sch) {
                $q->where('scheme_id', $sch->id);
            })->where('status', 'verified')->sum('amount');

            $sch->total_expected = $sch->participants_count * $sch->total_amount;
            $sch->total_pending = max(0, $sch->total_expected - $sch->total_collected);

            // Paid this month
            $sch->paid_this_month_count = ChitPayment::whereHas('participant', function ($q) use ($sch) {
                $q->where('scheme_id', $sch->id);
            })->where('status', 'verified')
              ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
              ->distinct('participant_id')
              ->count('participant_id');

            $sch->pending_this_month_count = max(0, $sch->active_count - $sch->paid_this_month_count);
        }

        // 3. Search & Filter for All Participants
        $search = $request->input('search');
        $schemeFilter = $request->input('scheme_id');
        $statusFilter = $request->input('status');

        $participantsQuery = ChitParticipant::with(['scheme', 'installments', 'payments'])
            ->orderBy('id', 'desc');

        if (!empty($search)) {
            $participantsQuery->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('customer_city', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        if (!empty($schemeFilter)) {
            $participantsQuery->where('scheme_id', $schemeFilter);
        }

        if (!empty($statusFilter)) {
            $participantsQuery->where('status', $statusFilter);
        }

        $participants = $participantsQuery->paginate(15)->withQueryString();

        // 4. Monthly Installment Matrix (with customer search & scheme filtering)
        $trackingSearch = $request->input('tracking_search');
        $trackingSchemeFilter = $request->input('tracking_scheme_id');

        $trackingQuery = ChitParticipant::with(['scheme', 'installments'])
            ->orderBy('id', 'desc');

        if (!empty($trackingSearch)) {
            $trackingQuery->where(function ($q) use ($trackingSearch) {
                $q->where('customer_name', 'like', "%{$trackingSearch}%")
                  ->orWhere('customer_phone', 'like', "%{$trackingSearch}%")
                  ->orWhere('id', $trackingSearch)
                  ->orWhereHas('scheme', function ($sq) use ($trackingSearch) {
                      $sq->where('name', 'like', "%{$trackingSearch}%");
                  });
            });
        }

        if (!empty($trackingSchemeFilter)) {
            $trackingQuery->where('scheme_id', $trackingSchemeFilter);
        }

        $trackingParticipants = $trackingQuery->paginate(15, ['*'], 'tracking_page')->withQueryString();
        $allTrackingParticipants = ChitParticipant::with(['scheme', 'installments'])->orderBy('customer_name')->get();

        // 5. Payment Management (Customer UTR & Screenshot Verification Queue)
        $paymentsQuery = ChitPayment::with(['participant.scheme', 'installment', 'verifiedBy'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'verified' THEN 1 ELSE 2 END")
            ->orderBy('id', 'desc');

        $paymentSearch = $request->input('payment_search');
        $paymentStatusFilter = $request->input('payment_status');
        $paymentSchemeFilter = $request->input('payment_scheme_id');
        $pendingVerificationCount = ChitPayment::where('status', 'pending')->count();

        if (!empty($paymentSearch)) {
            $paymentsQuery->where(function ($q) use ($paymentSearch) {
                $q->where('transaction_id', 'like', "%{$paymentSearch}%")
                  ->orWhere('upi_id', 'like', "%{$paymentSearch}%")
                  ->orWhereHas('participant', function ($sub) use ($paymentSearch) {
                      $sub->where('customer_name', 'like', "%{$paymentSearch}%")
                          ->orWhere('customer_phone', 'like', "%{$paymentSearch}%");
                  });
            });
        }

        if (!empty($paymentStatusFilter)) {
            $paymentsQuery->where('status', $paymentStatusFilter);
        }

        if (!empty($paymentSchemeFilter)) {
            $paymentsQuery->whereHas('participant', function ($q) use ($paymentSchemeFilter) {
                $q->where('scheme_id', $paymentSchemeFilter);
            });
        }

        $payments = $paymentsQuery->paginate(15, ['*'], 'payment_page')->withQueryString();

        // 6. Pending Payments (Overdue or currently due unpaid installments)
        $pendingInstallments = (clone $pendingInstallmentsBaseQuery)
            ->orderBy('due_date', 'asc')
            ->paginate(15, ['*'], 'pending_page');

        // 7. Completed Schemes
        $completedSchemesList = ChitParticipant::with(['scheme', 'payments'])
            ->where('status', 'completed')
            ->orderBy('completion_date', 'desc')
            ->paginate(15, ['*'], 'completed_page');

        // 8. Special Offers
        $calendarParticipants = ChitParticipant::with('scheme')->orderBy('id', 'desc')->paginate(15, ['*'], 'calendar_page');
        $firstTenParticipants = ChitParticipant::with('scheme')->where('is_first_ten_offer', true)->orderBy('id', 'asc')->get();

        // 9. Recent Activity Timeline
        $recentPayments = ChitPayment::with('participant')->latest()->take(8)->get();

        $layout = 'layouts.chitfunds-admin';
        $baseRoute = 'chitfunds.index';

        return view('admin.chit-funds.index', compact(
            'layout', 'baseRoute',
            'tab', 'stats', 'schemes', 'participants', 'trackingParticipants',
            'payments', 'pendingInstallments', 'completedSchemesList',
            'calendarParticipants', 'firstTenParticipants', 'recentPayments',
            'search', 'schemeFilter', 'statusFilter', 'paymentSearch', 'paymentStatusFilter', 'paymentSchemeFilter',
            'pendingVerificationCount', 'installmentsPendingThisMonthCount', 'allTrackingParticipants', 'trackingSearch', 'trackingSchemeFilter'
        ));
    }

    /**
     * Get individual participant details (JSON / AJAX for Modal)
     */
    public function getParticipantDetails($id)
    {
        $participant = ChitParticipant::with(['scheme', 'installments', 'payments.verifiedBy', 'auditLogs.admin'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'participant' => $participant,
            'installments' => $participant->installments,
            'payments' => $participant->payments,
            'audit_logs' => $participant->auditLogs,
        ]);
    }

    /**
     * Update participant information with audit log
     */
    public function updateParticipant(Request $request, $id)
    {
        $participant = ChitParticipant::findOrFail($id);

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|digits:10',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => 'nullable|string|max:500',
            'customer_city' => 'nullable|string|max:100',
            'customer_state' => 'nullable|string|max:100',
            'customer_pincode' => 'nullable|digits:6',
            'status' => 'required|in:active,completed,inactive',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $oldValues = $participant->only([
            'customer_name', 'customer_phone', 'customer_email',
            'customer_address', 'customer_city', 'customer_state',
            'customer_pincode', 'status', 'admin_notes'
        ]);

        $participant->update($validated);

        // Record Audit Log
        ChitAuditLog::create([
            'participant_id' => $participant->id,
            'admin_id' => Auth::id(),
            'action' => 'updated_participant_info',
            'old_values' => $oldValues,
            'new_values' => $validated,
            'notes' => 'Admin updated participant profile',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Participant details updated successfully!',
        ]);
    }

    /**
     * Delete Participant & Associated Chit Records
     */
    public function deleteParticipant($id)
    {
        $participant = ChitParticipant::find($id);
        if (!$participant) {
            return response()->json([
                'success' => true,
                'message' => 'Customer record already deleted or not found.',
            ]);
        }

        try {
            DB::transaction(function () use ($participant, $id) {
                // Delete only Chit Funds records (payments, installments, audit logs, and participant)
                // Main user account and cracker orders remain completely untouched!
                ChitPayment::where('participant_id', $participant->id)->delete();
                ChitInstallment::where('participant_id', $participant->id)->delete();
                ChitAuditLog::where('participant_id', $participant->id)->delete();
                $participant->delete();
            });

            return response()->json([
                'success' => true,
                'message' => "Customer #CF-" . str_pad($id, 4, '0', STR_PAD_LEFT) . " has been removed from Chit Funds successfully.",
            ]);
        } catch (\Throwable $e) {
            \Log::error('Error deleting Chit Participant #' . $id . ': ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete customer: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clear All Installment Transactions & Reset Installment Payment Progress
     */
    public function clearAllPayments(Request $request)
    {
        try {
            $count = ChitPayment::count();
            if ($count === 0) {
                return response()->json([
                    'success' => true,
                    'cleared_count' => 0,
                    'message' => 'No installment transactions to clear.',
                ]);
            }

            $screenshotPaths = ChitPayment::whereNotNull('screenshot_path')
                ->pluck('screenshot_path')
                ->filter()
                ->all();

            DB::transaction(function () {
                ChitInstallment::query()->update([
                    'status' => 'pending',
                    'amount_paid' => 0,
                    'paid_at' => null,
                ]);

                ChitPayment::query()->delete();

                foreach (ChitParticipant::all() as $participant) {
                    $participant->recalculateProgress();
                }
            });

            foreach ($screenshotPaths as $path) {
                try {
                    Storage::disk('public')->delete($path);
                } catch (\Throwable $ignored) {
                    // Ignore missing/ephemeral files on serverless storage
                }
            }

            return response()->json([
                'success' => true,
                'cleared_count' => $count,
                'message' => "Cleared {$count} installment transaction(s) successfully.",
            ]);
        } catch (\Throwable $e) {
            Log::error('Error clearing all Chit payments: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear installment transactions: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check whether an installment month is already fully paid or has a verified payment
     */
    private function isInstallmentAlreadyPaid(int $participantId, int $installmentNumber, ?ChitInstallment $installment = null, ?int $ignorePaymentId = null): bool
    {
        if ($installment && ($installment->status === 'paid' || (float)$installment->amount_paid >= (float)$installment->amount)) {
            return true;
        }

        $query = ChitPayment::where('participant_id', $participantId)
            ->where('installment_number', $installmentNumber)
            ->where('status', 'verified');

        if ($ignorePaymentId !== null) {
            $query->where('id', '!=', $ignorePaymentId);
        }

        return $query->exists();
    }

    /**
     * Verify a Payment
     */
    public function verifyPayment(Request $request, $id)
    {
        $payment = ChitPayment::with(['participant', 'installment'])->findOrFail($id);

        if ($payment->status === 'verified') {
            return response()->json(['success' => false, 'message' => 'Payment is already verified.'], 422);
        }

        if ($this->isInstallmentAlreadyPaid((int)$payment->participant_id, (int)$payment->installment_number, $payment->installment, (int)$payment->id)) {
            return response()->json([
                'success' => false,
                'message' => "The user has already paid the amount for Month {$payment->installment_number}!",
            ], 422);
        }

        $verifiedInstallment = null;

        DB::transaction(function () use ($payment, &$verifiedInstallment) {
            $installment = ChitInstallment::where('participant_id', $payment->participant_id)
                ->where('installment_number', $payment->installment_number)
                ->lockForUpdate()
                ->first();

            $payment->update([
                'installment_id' => $installment ? $installment->id : $payment->installment_id,
                'status' => 'verified',
                'verified_at' => now(),
                'verified_by' => Auth::id(),
            ]);

            if ($installment) {
                $installment->status = 'paid';
                $installment->amount_paid = max((float)$installment->amount, (float)$payment->amount);
                $installment->paid_at = now();
                $installment->save();
                $verifiedInstallment = $installment;
            }

            if ($payment->participant) {
                $payment->participant->recalculateProgress();
            }

            ChitAuditLog::create([
                'participant_id' => $payment->participant_id,
                'admin_id' => Auth::id(),
                'action' => 'verified_payment',
                'notes' => "Verified Payment #{$payment->id} for ₹" . number_format($payment->amount, 2) . " (Txn: {$payment->transaction_id})",
            ]);
        });

        // Send WhatsApp Payment Receipt to Customer
        $whatsappSent = false;
        try {
            $smsService = app(\App\Services\SMSService::class);
            $whatsappSent = (bool)$smsService->sendChitInstallmentPaidCustomerNotification(
                $payment->participant ? $payment->participant->fresh() : null,
                $verifiedInstallment ?: $payment->installment,
                $payment->fresh()
            );
        } catch (\Throwable $waEx) {
            Log::error('Chit Funds Customer WhatsApp Receipt Error: ' . $waEx->getMessage());
        }

        return response()->json([
            'success' => true,
            'whatsapp_sent' => $whatsappSent,
            'message' => 'Payment verified & marked as PAID! Customer dashboard updated and WhatsApp payment confirmation sent.',
        ]);
    }

    /**
     * Directly update or toggle an installment status (Paid <-> Pending)
     * Requested by user: Admin can edit & update that the person paid, and it reflects live immediately!
     */
    public function toggleInstallmentStatus(Request $request)
    {
        $validated = $request->validate([
            'installment_id' => 'nullable|exists:chit_installments,id',
            'participant_id' => 'required_without:installment_id|exists:chit_participants,id',
            'installment_number' => 'required_without:installment_id|integer|min:1|max:8',
            'target_status' => 'required|in:paid,pending',
        ]);

        if (!empty($validated['installment_id'])) {
            $installment = ChitInstallment::with('participant')->findOrFail($validated['installment_id']);
            $participant = $installment->participant;
        } else {
            $participant = ChitParticipant::findOrFail($validated['participant_id']);
            $installment = ChitInstallment::where('participant_id', $participant->id)
                ->where('installment_number', $validated['installment_number'])
                ->firstOrFail();
        }

        $targetStatus = $validated['target_status'];

        DB::transaction(function () use ($installment, $participant, $targetStatus) {
            if ($targetStatus === 'paid') {
                $installment->status = 'paid';
                $installment->amount_paid = $installment->amount;
                $installment->paid_at = now();
                $installment->save();

                // Find or create verified payment record (preferring pending before older rows)
                $payment = ChitPayment::where(function ($q) use ($installment, $participant) {
                        $q->where('installment_id', $installment->id)
                          ->orWhere(function ($sub) use ($participant, $installment) {
                              $sub->where('participant_id', $participant->id)
                                  ->where('installment_number', $installment->installment_number);
                          });
                    })
                    ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'verified' THEN 1 ELSE 2 END")
                    ->orderByDesc('id')
                    ->first();
                if ($payment) {
                    $payment->update([
                        'status' => 'verified',
                        'amount' => $installment->amount,
                        'verified_at' => now(),
                        'verified_by' => Auth::id(),
                    ]);
                } else {
                    ChitPayment::create([
                        'participant_id' => $participant->id,
                        'installment_id' => $installment->id,
                        'installment_number' => $installment->installment_number,
                        'amount' => $installment->amount,
                        'payment_method' => 'Admin Direct Update',
                        'transaction_id' => 'ADMIN-' . strtoupper(Str::random(8)),
                        'status' => 'verified',
                        'verified_at' => now(),
                        'verified_by' => Auth::id(),
                        'notes' => 'Marked as Paid by Admin in Management Panel',
                    ]);
                }

                ChitAuditLog::create([
                    'participant_id' => $participant->id,
                    'admin_id' => Auth::id(),
                    'action' => 'marked_installment_paid',
                    'notes' => "Admin marked Month {$installment->installment_number} as PAID for ₹" . number_format($installment->amount, 2),
                ]);
            } else {
                // Set to pending
                $installment->status = 'pending';
                $installment->amount_paid = 0;
                $installment->paid_at = null;
                $installment->save();

                // Mark any payment for this installment as rejected
                ChitPayment::where('installment_id', $installment->id)
                    ->orWhere(function ($q) use ($participant, $installment) {
                        $q->where('participant_id', $participant->id)
                          ->where('installment_number', $installment->installment_number);
                    })
                    ->update([
                        'status' => 'rejected',
                        'notes' => 'Status set to Pending by Admin',
                    ]);

                ChitAuditLog::create([
                    'participant_id' => $participant->id,
                    'admin_id' => Auth::id(),
                    'action' => 'marked_installment_pending',
                    'notes' => "Admin reset Month {$installment->installment_number} status to PENDING",
                ]);
            }

            // Immediately recalculate participant totals, completed counts & progress
            $participant->recalculateProgress();
        });

        $refreshed = $participant->fresh();

        if ($targetStatus === 'paid') {
            try {
                $payment = ChitPayment::where('installment_id', $installment->id)->first();
                $smsService = app(\App\Services\SMSService::class);
                $smsService->sendChitInstallmentPaidCustomerNotification($refreshed, $installment, $payment);
            } catch (\Throwable $waEx) {
                Log::error('Chit Funds Customer WhatsApp Receipt Error: ' . $waEx->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Month {$installment->installment_number} for {$participant->customer_name} marked as " . strtoupper($targetStatus) . " successfully! Live website and customer dashboard updated.",
            'new_status' => $targetStatus,
            'installment_number' => $installment->installment_number,
            'paid_at' => $installment->paid_at ? $installment->paid_at->format('d M, Y') : Carbon::now()->format('d M, Y'),
            'total_paid' => $refreshed->total_paid,
            'pending_amount' => $refreshed->pending_amount,
            'installments_completed' => $refreshed->installments_completed,
            'progress_percent' => $refreshed->progress_percent,
        ]);
    }

    /**
     * Reject a Payment
     */
    public function rejectPayment(Request $request, $id)
    {
        $payment = ChitPayment::with('participant')->findOrFail($id);

        $notes = $request->input('notes', 'Payment rejected by admin');

        DB::transaction(function () use ($payment, $notes) {
            $payment->update([
                'status' => 'rejected',
                'notes' => $notes,
            ]);

            if ($payment->participant) {
                $payment->participant->recalculateProgress();
            }

            ChitAuditLog::create([
                'participant_id' => $payment->participant_id,
                'admin_id' => Auth::id(),
                'action' => 'rejected_payment',
                'notes' => "Rejected Payment #{$payment->id} (Reason: {$notes})",
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Payment marked as rejected.',
        ]);
    }

    /**
     * Record Manual / Offline Payment (Cash / In-person UPI)
     */
    public function recordManualPayment(Request $request)
    {
        $validated = $request->validate([
            'participant_id' => 'required|exists:chit_participants,id',
            'installment_number' => 'required|integer|min:1|max:8',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string|max:50',
            'transaction_id' => 'required|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $participant = ChitParticipant::findOrFail($validated['participant_id']);

        if (ChitPayment::where('transaction_id', $validated['transaction_id'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This Reference / Receipt # has already been recorded.',
            ], 422);
        }

        $result = DB::transaction(function () use ($participant, $validated) {
            $installment = ChitInstallment::where('participant_id', $participant->id)
                ->where('installment_number', $validated['installment_number'])
                ->lockForUpdate()
                ->first();

            if ($this->isInstallmentAlreadyPaid((int)$participant->id, (int)$validated['installment_number'], $installment)) {
                return [
                    'already_paid' => true,
                    'installment' => $installment,
                    'payment' => null,
                ];
            }

            $payment = ChitPayment::create([
                'participant_id' => $participant->id,
                'installment_id' => $installment ? $installment->id : null,
                'installment_number' => $validated['installment_number'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_id' => $validated['transaction_id'],
                'status' => 'verified', // Admin recorded offline payments are immediately verified
                'verified_at' => now(),
                'verified_by' => Auth::id(),
                'is_manual' => true,
                'notes' => $validated['notes'] ?? 'Manual offline payment recorded by admin',
            ]);

            if ($installment) {
                $installment->amount_paid = min($installment->amount, $installment->amount_paid + $validated['amount']);
                $installment->status = 'paid';
                $installment->paid_at = now();
                $installment->save();
            }

            $participant->recalculateProgress();

            ChitAuditLog::create([
                'participant_id' => $participant->id,
                'admin_id' => Auth::id(),
                'action' => 'recorded_manual_payment',
                'new_values' => $validated,
                'notes' => "Admin recorded manual payment of ₹" . number_format($validated['amount'], 2) . " for Month {$validated['installment_number']}",
            ]);

            return [
                'already_paid' => false,
                'installment' => $installment,
                'payment' => $payment,
            ];
        });

        if (!empty($result['already_paid'])) {
            return response()->json([
                'success' => false,
                'message' => "The user has already paid the amount for Month {$validated['installment_number']}! Duplicate payment cannot be added.",
            ], 422);
        }

        $installment = $result['installment'];
        $createdPayment = $result['payment'];

        // Send WhatsApp Payment Receipt to Customer
        try {
            $smsService = app(\App\Services\SMSService::class);
            $smsService->sendChitInstallmentPaidCustomerNotification($participant, $installment, $createdPayment);
        } catch (\Throwable $waEx) {
            Log::error('Chit Funds Customer WhatsApp Receipt Error: ' . $waEx->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Manual payment successfully recorded and verified!',
            'redirect_url' => route('admin.chit-funds.index', ['tab' => 'tracking']),
        ]);
    }

    /**
     * Toggle Delivery Status of Special Offers
     */
    public function toggleOfferDelivery(Request $request, $id)
    {
        $participant = ChitParticipant::findOrFail($id);
        $offerType = $request->input('offer_type'); // 'calendar' or '30_shot'

        if ($offerType === 'calendar') {
            $participant->calendar_offer_delivered = !$participant->calendar_offer_delivered;
            $msg = $participant->calendar_offer_delivered ? 'Calendar marked as Delivered!' : 'Calendar delivery status reset.';
        } elseif ($offerType === '30_shot') {
            $participant->first_ten_offer_delivered = !$participant->first_ten_offer_delivered;
            $msg = $participant->first_ten_offer_delivered ? '30-Shot offer marked as Delivered!' : '30-Shot offer delivery status reset.';
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid offer type.']);
        }

        $participant->save();

        ChitAuditLog::create([
            'participant_id' => $participant->id,
            'admin_id' => Auth::id(),
            'action' => 'toggled_offer_delivery',
            'notes' => "Updated {$offerType} offer delivery to: " . ($participant->{$offerType . '_offer_delivered'} ? 'Delivered' : 'Pending'),
        ]);

        return response()->json([
            'success' => true,
            'message' => $msg,
        ]);
    }

    /**
     * Stream a UTF-8 CSV download (with BOM so Microsoft Excel displays ₹ cleanly).
     */
    private function streamCsvResponse(string $filename, array $headings, iterable $rows, callable $mapRow)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($headings, $rows, $mapRow) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM for Excel compatibility (prevents ₹ rendering as â‚¹)
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $headings);

            foreach ($rows as $row) {
                fputcsv($file, $mapRow($row));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Format date/time as non-numeric text in CSV so Excel never displays ######## in default column widths.
     */
    private function formatCsvDateTime($date, ?\Carbon\Carbon $fallbackTime = null): string
    {
        if (!$date) {
            return '';
        }
        $dt = $date instanceof \Carbon\Carbon ? $date : \Carbon\Carbon::parse($date);
        $timeSource = $fallbackTime ?: $dt;
        return $dt->format('d M Y') . ' | ' . $timeSource->format('h:i A');
    }

    /**
     * Export Reports (CSV, Excel, PDF)
     */
    public function exportReport(Request $request)
    {
        $format = $request->query('format', 'csv');
        $type = $request->query('type', 'participants');

        if ($type === 'payments') {
            $data = ChitPayment::with(['participant.scheme'])->orderBy('id', 'desc')->get();
            $filename = 'Chit_Funds_Payments_' . date('Y-m-d') . '.' . ($format === 'pdf' ? 'pdf' : 'csv');

            if ($format === 'csv') {
                return $this->streamCsvResponse(
                    $filename,
                    ['Payment ID', 'Customer Name', 'Phone', 'Scheme', 'Month #', 'Amount (INR)', 'Method', 'Transaction ID', 'Status', 'Date'],
                    $data,
                    fn ($p) => [
                        $p->id,
                        $p->participant->customer_name ?? 'N/A',
                        $p->participant->customer_phone ?? 'N/A',
                        $p->participant->scheme->name ?? 'N/A',
                        $p->installment_number,
                        $p->amount,
                        $p->payment_method,
                        $p->transaction_id,
                        ucfirst($p->status),
                        $this->formatCsvDateTime($p->created_at),
                    ]
                );
            }
        }

        // Default: Export Participants
        $participants = ChitParticipant::with('scheme')->orderBy('id', 'desc')->get();
        $filename = 'Chit_Funds_Participants_' . date('Y-m-d') . '.' . ($format === 'pdf' ? 'pdf' : 'csv');

        if ($format === 'csv') {
            return $this->streamCsvResponse(
                $filename,
                [
                    'Participant ID', 'Customer Name', 'Phone', 'Email', 'Delivery Address', 'City', 'State', 'Pincode',
                    'Scheme Plan', 'Monthly Amount', 'Total Scheme Amount', 'Bonus Amount',
                    'Total Benefit', 'Total Paid', 'Completed Months', 'Status', 'Free 30-Shot', 'Joined Date'
                ],
                $participants,
                fn ($part) => [
                    $part->id,
                    $part->customer_name,
                    $part->customer_phone,
                    $part->customer_email,
                    $part->customer_address,
                    $part->customer_city,
                    $part->customer_state,
                    $part->customer_pincode,
                    $part->scheme->name ?? 'N/A',
                    $part->monthly_installment,
                    $part->total_scheme_amount,
                    $part->bonus_amount,
                    $part->total_benefit,
                    $part->total_paid,
                    $part->installments_completed . '/8',
                    ucfirst($part->status),
                    $part->is_first_ten_offer ? 'Yes' : 'No',
                    $this->formatCsvDateTime($part->joining_date, $part->created_at),
                ]
            );
        }

        // PDF Export
        $pdf = Pdf::loadView('pdf.chit-funds-report', compact('participants'))->setPaper('a4', 'landscape');
        return $pdf->download($filename);
    }
}

