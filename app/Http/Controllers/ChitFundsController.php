<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChitScheme;
use App\Models\ChitParticipant;
use App\Models\ChitInstallment;
use App\Models\ChitPayment;
use App\Models\User;
use App\Services\SMSService;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ChitFundsController extends Controller
{
    /**
     * Chit Funds Landing Page
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->guest(route('login'))->with('info', 'Please login to access the Chit Funds Savings Scheme.');
        }

        $schemes = ChitScheme::where('is_active', true)->orderBy('sort_order')->get();
        $firstTenClaimed = ChitParticipant::where('is_first_ten_offer', true)->count();
        $remainingFirstTen = max(0, 10 - $firstTenClaimed);

        return view('pages.chit-funds.index', compact('schemes', 'firstTenClaimed', 'remainingFirstTen'));
    }

    /**
     * Join a Chit Scheme (Customer Registration & Schedule Generation)
     */
    public function join(Request $request, SMSService $smsService)
    {
        $validated = $request->validate([
            'scheme_id' => 'required|exists:chit_schemes,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|digits:10',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => 'nullable|string|max:500',
            'customer_city' => 'required|string|max:100',
            'customer_state' => 'required|string|max:100',
            'customer_pincode' => 'required|digits:6',
        ]);

        $scheme = ChitScheme::findOrFail($validated['scheme_id']);

        try {
            return DB::transaction(function () use ($validated, $scheme, $smsService) {
                // 1. Prioritize authenticated user or auto-login/register user by phone number (reusing SmartCheckout pattern)
                $userId = Auth::id();
                if (!$userId) {
                    $user = User::firstOrCreate(
                        ['phone' => $validated['customer_phone']],
                        [
                            'name' => $validated['customer_name'],
                            'email' => $validated['customer_email'] ?: null,
                            'password' => Hash::make(Str::random(12)),
                            'is_active' => true,
                        ]
                    );

                    if (empty($user->name) || preg_match('/^User-\d+$/', $user->name)) {
                        $user->update([
                            'name' => $validated['customer_name'],
                            'email' => $validated['customer_email'] ?: $user->email,
                        ]);
                    }

                    Auth::login($user);
                    $userId = $user->id;
                } else {
                    $user = Auth::user();
                    if ($user && (empty($user->name) || preg_match('/^User-\d+$/', $user->name))) {
                        $user->update(['name' => $validated['customer_name']]);
                    }
                }

                // 2. Atomic First-10 Eligibility Check with Table Locking
                $claimedFirstTen = ChitParticipant::where('is_first_ten_offer', true)
                    ->lockForUpdate()
                    ->count();
                $isFirstTenEligible = ($claimedFirstTen < 10);

                // 3. Create Participant Record
                $joiningDate = Carbon::today();
                $startDate = Carbon::today();

                $participant = ChitParticipant::create([
                    'user_id' => $userId,
                    'scheme_id' => $scheme->id,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_email' => $validated['customer_email'] ?? null,
                    'customer_address' => $validated['customer_address'] ?? null,
                    'customer_city' => $validated['customer_city'],
                    'customer_state' => $validated['customer_state'],
                    'customer_pincode' => $validated['customer_pincode'],
                    'monthly_installment' => $scheme->monthly_amount,
                    'total_scheme_amount' => $scheme->total_amount,
                    'bonus_amount' => $scheme->bonus_amount,
                    'total_benefit' => $scheme->total_benefit,
                    'total_paid' => 0,
                    'installments_completed' => 0,
                    'status' => 'active',
                    'joining_date' => $joiningDate,
                    'start_date' => $startDate,
                    'is_first_ten_offer' => $isFirstTenEligible,
                ]);

                // 4. Generate 8-Month Installment Schedule
                // Month 1 due immediately / on or before the 10th
                // Subsequent months due on or before 10th of every subsequent month
                for ($i = 1; $i <= 8; $i++) {
                    if ($i === 1) {
                        // If today is past the 10th, give 7 days or 10th of next month; otherwise 10th of current month
                        $dueDate = Carbon::today()->day <= 10
                            ? Carbon::today()->setDay(10)
                            : Carbon::today()->addDays(7);
                    } else {
                        $dueDate = Carbon::today()->addMonths($i - 1)->setDay(10);
                    }

                    ChitInstallment::create([
                        'participant_id' => $participant->id,
                        'installment_number' => $i,
                        'due_date' => $dueDate,
                        'amount' => $scheme->monthly_amount,
                        'amount_paid' => 0,
                        'status' => 'pending',
                    ]);
                }

                // 5. Send WhatsApp notifications
                $whatsappUrl = '';
                try {
                    $waMsg = "🎉 *Radhe Crackers - Chit Funds Savings Scheme Confirmation*\n\n"
                        . "Dear {$participant->customer_name},\n"
                        . "Thank you for joining our 8-Month Chit Funds Savings Scheme!\n\n"
                        . "📋 *Plan:* {$scheme->name}\n"
                        . "💰 *Monthly Installment:* ₹" . number_format($scheme->monthly_amount, 2) . "\n"
                        . "🎁 *Bonus Amount:* ₹" . number_format($scheme->bonus_amount, 2) . "\n"
                        . "🎆 *Total Benefit:* ₹" . number_format($scheme->total_benefit, 2) . "\n"
                        . "🗓️ *Duration:* 8 Months (Pay on or before 10th of each month)\n"
                        . "🎁 *Special Offer:* Free 2028 Calendar included!"
                        . ($isFirstTenEligible ? "\n⭐ *Special Offer:* You are eligible for 1 FREE 30-Shot Crackers (First 10 bookings offer)!" : "")
                        . "\n\nTrack your progress at: " . route('chit-funds.dashboard');

                    $whatsappUrl = "https://wa.me/91" . $participant->customer_phone . "?text=" . urlencode($waMsg);
                } catch (\Throwable $waEx) {
                    Log::warning('Chit Funds WhatsApp notification error: ' . $waEx->getMessage());
                }

                session([
                    'chit_participant_id' => $participant->id,
                    'chit_phone' => $participant->customer_phone,
                ]);
                $paymentUrl = route('chit-funds.payment', $participant->id);
                $dashboardUrl = route('chit-funds.dashboard', ['participant_id' => $participant->id]);

                return response()->json([
                    'success' => true,
                    'message' => 'Successfully joined the Chit Funds savings scheme!',
                    'participant_id' => $participant->id,
                    'customer_name' => $participant->customer_name,
                    'scheme_name' => $scheme->name,
                    'monthly_amount' => $scheme->monthly_amount,
                    'is_first_ten' => $isFirstTenEligible,
                    'whatsapp_url' => $whatsappUrl,
                    'payment_url' => $paymentUrl,
                    'redirect_url' => $dashboardUrl,
                    'dashboard_url' => $dashboardUrl,
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('Error joining Chit Funds: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Could not complete registration. Please try again: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Submit an Installment Payment (Matches existing UPI / UTR payment architecture)
     */
    public function payInstallment(Request $request)
    {
        $validated = $request->validate([
            'participant_id' => 'required|exists:chit_participants,id',
            'installment_number' => 'required|integer|min:1|max:8',
            'amount' => 'required|numeric|min:1',
            'upi_id' => 'nullable|string|max:255',
            'transaction_id' => 'required|string|min:4|max:255',
            'notes' => 'nullable|string|max:500',
            'payment_screenshot' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $participant = ChitParticipant::findOrFail($validated['participant_id']);

        $respondError = function (string $message, int $status = 422) use ($request) {
            if (!$request->expectsJson() && !$request->ajax()) {
                return redirect()->back()->withInput()->with('error', $message);
            }
            return response()->json(['success' => false, 'message' => $message], $status);
        };

        $existingPending = ChitPayment::where('participant_id', $participant->id)
            ->where('installment_number', $validated['installment_number'])
            ->where('status', 'pending')
            ->orderByDesc('id')
            ->first();

        // Prevent duplicate transaction ID submission against other records
        $existingTxnQuery = ChitPayment::where('transaction_id', $validated['transaction_id']);
        if ($existingPending) {
            $existingTxnQuery->where('id', '!=', $existingPending->id);
        }
        if ($existingTxnQuery->exists()) {
            return $respondError('This Transaction ID / UTR has already been submitted for verification.');
        }

        // Require screenshot on new submissions if no screenshot exists yet
        if (!$request->hasFile('payment_screenshot') && (!$existingPending || empty($existingPending->screenshot_path))) {
            return $respondError('Please upload a screenshot of your payment receipt.');
        }

        $storedScreenshotPath = null;
        if ($request->hasFile('payment_screenshot')) {
            $storedScreenshotPath = $request->file('payment_screenshot')->store('chit-screenshots', 'public');
        }

        try {
            $installment = null;
            $savedPayment = null;

            $guardError = DB::transaction(function () use ($participant, $validated, $storedScreenshotPath, $existingPending, &$installment, &$savedPayment) {
                $installment = ChitInstallment::where('participant_id', $participant->id)
                    ->where('installment_number', $validated['installment_number'])
                    ->lockForUpdate()
                    ->first();

                $alreadyVerified = ChitPayment::where('participant_id', $participant->id)
                    ->where('installment_number', $validated['installment_number'])
                    ->where('status', 'verified')
                    ->exists();

                if ($alreadyVerified || ($installment && ($installment->status === 'paid' || (float)$installment->amount_paid >= (float)$installment->amount))) {
                    return "Month {$validated['installment_number']} has already been paid.";
                }

                if ($installment && $installment->status !== 'paid' && !$installment->isUnlocked()) {
                    $unlockDateStr = $installment->unlock_date ? $installment->unlock_date->format('d M, Y') : 'its scheduled date';
                    return "Month {$installment->installment_number} is locked until {$unlockDateStr}.";
                }

                if ($existingPending) {
                    if ($storedScreenshotPath && !empty($existingPending->screenshot_path) && $existingPending->screenshot_path !== $storedScreenshotPath) {
                        Storage::disk('public')->delete($existingPending->screenshot_path);
                    }
                    $existingPending->update([
                        'installment_id' => $installment ? $installment->id : $existingPending->installment_id,
                        'amount' => $validated['amount'],
                        'payment_method' => 'UPI',
                        'upi_id' => $validated['upi_id'] ?? $existingPending->upi_id,
                        'transaction_id' => $validated['transaction_id'],
                        'screenshot_path' => $storedScreenshotPath ?: $existingPending->screenshot_path,
                        'notes' => $validated['notes'] ?? $existingPending->notes ?? 'Installment payment submitted via UPI',
                    ]);
                    $savedPayment = $existingPending->fresh();
                } else {
                    // Create Payment record in pending verification state until admin approves
                    $savedPayment = ChitPayment::create([
                        'participant_id' => $participant->id,
                        'installment_id' => $installment ? $installment->id : null,
                        'installment_number' => $validated['installment_number'],
                        'amount' => $validated['amount'],
                        'payment_method' => 'UPI',
                        'upi_id' => $validated['upi_id'] ?? null,
                        'transaction_id' => $validated['transaction_id'],
                        'screenshot_path' => $storedScreenshotPath,
                        'status' => 'pending',
                        'notes' => $validated['notes'] ?? 'Installment payment submitted via UPI',
                    ]);
                }

                return null;
            });

            if ($guardError !== null) {
                if ($storedScreenshotPath) {
                    Storage::disk('public')->delete($storedScreenshotPath);
                }
                return $respondError($guardError);
            }

            // Send Automated WhatsApp Alert (+ Screenshot) to Admin
            try {
                $smsService = app(\App\Services\SMSService::class);
                $smsService->sendChitPaymentAdminAlert($participant, $installment, $savedPayment);
            } catch (\Throwable $waEx) {
                Log::error('Chit Funds Admin WhatsApp Alert Error: ' . $waEx->getMessage());
            }

            $paymentUrl = route('chit-funds.payment', ['id' => $participant->id, 'installment' => $validated['installment_number']]);

            if (!$request->expectsJson() && !$request->ajax()) {
                return redirect($paymentUrl)->with('success', 'Payment details and screenshot submitted! Awaiting admin verification.');
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment details and screenshot submitted! Awaiting admin verification.',
                'payment_url' => $paymentUrl,
                'redirect_url' => $paymentUrl,
                'dashboard_url' => route('chit-funds.dashboard'),
            ]);
        } catch (\Throwable $e) {
            if ($storedScreenshotPath) {
                Storage::disk('public')->delete($storedScreenshotPath);
            }
            Log::error('Error submitting Chit payment: ' . $e->getMessage());

            return $respondError('Failed to record payment: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Dedicated Order/Chit Scheme Payment Page (Replicates Checkout Show Page)
     */
    public function paymentPage($id, Request $request)
    {
        if (!Auth::check()) {
            return redirect()->guest(route('login'))->with('info', 'Please login to access the Chit Funds payment page.');
        }

        $participant = ChitParticipant::with(['scheme', 'installments', 'payments'])->findOrFail($id);

        // Security / Authorization check
        $user = Auth::user();
        $isAuthorized = ($user && ($user->id === $participant->user_id || $user->phone === $participant->customer_phone || $user->is_admin))
            || session('chit_participant_id') == $participant->id
            || $request->input('phone') === $participant->customer_phone;

        // Determine which installment to view/pay
        $targetInstallmentNum = (int)$request->input('installment', 0);
        if ($targetInstallmentNum >= 1 && $targetInstallmentNum <= 8) {
            $candidate = $participant->installments->firstWhere('installment_number', $targetInstallmentNum);
            if ($candidate && ($candidate->status === 'paid' || $candidate->isUnlocked())) {
                $selectedInstallment = $candidate;
            } else {
                $selectedInstallment = $participant->nextPendingInstallment() ?: $participant->installments->first();
                $unlockDateStr = ($candidate && $candidate->unlock_date) ? $candidate->unlock_date->format('d M, Y') : 'its scheduled date';
                session()->flash('error', "Month {$targetInstallmentNum} is locked until {$unlockDateStr}.");
            }
        } else {
            $selectedInstallment = $participant->nextPendingInstallment() ?: $participant->installments->first();
        }

        // Check if there is an active pending or verified payment record for this installment
        $monthPayments = $participant->payments->where('installment_number', $selectedInstallment->installment_number);
        $pendingPayment = $monthPayments->firstWhere('status', 'pending');
        $latestRejectedPayment = (!$pendingPayment && $selectedInstallment->status !== 'paid')
            ? $monthPayments->firstWhere('status', 'rejected')
            : null;

        return view('pages.chit-funds.payment', compact('participant', 'selectedInstallment', 'pendingPayment', 'latestRejectedPayment', 'isAuthorized'));
    }

    /**
     * Serve uploaded payment receipt screenshot securely to participant or admin.
     */
    public function viewPaymentScreenshot($paymentId)
    {
        $payment = ChitPayment::with('participant')->findOrFail($paymentId);
        $user = Auth::user();
        $participant = $payment->participant;

        $isAuthorized = ($user && $user->is_admin)
            || ($participant && (
                ($user && ($user->id === $participant->user_id || $user->phone === $participant->customer_phone))
                || session('chit_participant_id') == $participant->id
            ));

        if (!$isAuthorized) {
            abort(403, 'Unauthorized to view payment screenshot.');
        }

        if (empty($payment->screenshot_path) || !Storage::disk('public')->exists($payment->screenshot_path)) {
            abort(404, 'Payment screenshot not found.');
        }

        return response()->file(Storage::disk('public')->path($payment->screenshot_path));
    }

    /**
     * Download Chit Funds Registration & Payment Receipt (PDF)
     */
    public function downloadReceiptPdf($id)
    {
        $participant = ChitParticipant::with(['scheme', 'installments', 'payments'])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.chit-funds-receipt', compact('participant'))->setPaper('a4', 'portrait');
        return $pdf->download('chit-funds-receipt-CF-' . str_pad($participant->id, 4, '0', STR_PAD_LEFT) . '.pdf');
    }

    /**
     * Customer Chit Funds Dashboard
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->guest(route('login'))->with('info', 'Please login to access your Chit Funds dashboard.');
        }

        $participantId = $request->query('participant_id') ?: session('chit_participant_id');
        $searchPhone = $request->query('phone') ?: session('chit_phone');

        $query = ChitParticipant::with(['scheme', 'installments', 'payments']);

        if (!empty($participantId)) {
            $participants = (clone $query)->where('id', $participantId)->get();
        } else {
            $participants = collect();
        }

        if ($participants->isEmpty()) {
            $participants = (clone $query)
                ->where(function ($q) use ($user, $searchPhone) {
                    $q->where('user_id', $user->id);
                    if (!empty($user->phone)) {
                        $q->orWhere('customer_phone', $user->phone);
                    }
                    if (!empty($searchPhone)) {
                        $q->orWhere('customer_phone', $searchPhone);
                    }
                })
                ->orderBy('id', 'desc')
                ->get();
        }

        // If still empty and user is admin, show the latest registered participant so admin can test
        if ($participants->isEmpty() && ($user->is_admin || $user->email === 'admin@radhecrackers.com')) {
            $participants = (clone $query)->orderBy('id', 'desc')->take(1)->get();
        }

        foreach ($participants as $p) {
            $paidCount = $p->installments->where('status', 'paid')->count();
            if ($paidCount !== (int)$p->installments_completed) {
                $p->recalculateProgress();
                $p->refresh();
            }
        }

        return view('pages.chit-funds.dashboard', compact('participants', 'searchPhone'));
    }
}

