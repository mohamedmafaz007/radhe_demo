<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderLog;
use App\Models\Stock;
use App\Models\Payment;
use App\Models\GstBill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Services\PDFService;
use App\Services\WhatsAppService;

class AdminController extends Controller
{
    protected $pdfService;
    protected $whatsappService;

    public function __construct(PDFService $pdfService, WhatsAppService $whatsappService)
    {
        $this->pdfService = $pdfService;
        $this->whatsappService = $whatsappService;
    }

    /**
     * Admin Dashboard
     */
    public function dashboard(Request $request)
    {
        $selectedYear = $request->input('year', date('Y'));

        $userQuery = User::query();
        $orderQuery = Order::query();
        $paymentQuery = Payment::query();
        $activityQuery = OrderLog::query();

        if ($selectedYear !== 'all') {
            $userQuery->whereYear('created_at', $selectedYear);
            $orderQuery->whereYear('created_at', $selectedYear);
            $paymentQuery->whereYear('created_at', $selectedYear);
            $activityQuery->whereYear('created_at', $selectedYear);
        }

        // Today's Actions Breakdown
        $todayDate = \Carbon\Carbon::today();

        // 1. Today's Orders
        $todayOrders = Order::with('user')->whereDate('created_at', $todayDate)->latest()->get();
        $todayOrdersCount = $todayOrders->count();
        $todayOrdersRevenue = $todayOrders->sum(function($o) {
            return (float)($o->total_amount ?: ($o->total ?: 0));
        });

        // 2. Today's Order Activity Logs
        $todayLogs = OrderLog::with(['order.user', 'order'])->whereDate('created_at', $todayDate)->latest()->get();

        // 3. Today's Paid & Verified Orders & Payments
        $todayPaidOrders = Order::with('user')
            ->where(function($q) {
                $q->where('payment_status', 'paid')
                  ->orWhere(function($sub) {
                      $sub->whereIn('status', ['confirmed', 'dispatched', 'completed'])
                          ->where(function($p) {
                              $p->where('payment_status', 'paid')
                                ->orWhere('receive_amount', '>', 0);
                          });
                  });
            })
            ->where(function($q) use ($todayDate) {
                $q->whereDate('paid_at', $todayDate)
                  ->orWhere(function($sub) use ($todayDate) {
                      $sub->whereNull('paid_at')
                          ->where(function($d) use ($todayDate) {
                              $d->whereDate('updated_at', $todayDate)
                                ->orWhereDate('created_at', $todayDate);
                          });
                  });
            })
            ->latest()
            ->get();

        $todayPayments = Payment::with(['order.user', 'order'])
            ->where(function($q) use ($todayDate) {
                $q->whereDate('created_at', $todayDate)
                  ->orWhereDate('verified_at', $todayDate);
            })
            ->latest()
            ->get();

        $paidOrderIds = $todayPaidOrders->pluck('id')->toArray();
        $standaloneVerifiedPayments = $todayPayments->filter(function($p) use ($paidOrderIds) {
            return $p->status === 'verified' && !in_array($p->order_id, $paidOrderIds);
        });

        $todayPaymentsVerifiedCount = $todayPaidOrders->count() + $standaloneVerifiedPayments->count();
        $todayPaymentsVerifiedAmount = $todayPaidOrders->sum(function($o) {
            return ($o->receive_amount !== null && (float)$o->receive_amount > 0)
                ? (float)$o->receive_amount
                : (float)($o->total_amount ?: ($o->total ?: 0));
        }) + $standaloneVerifiedPayments->sum('amount');

        // 4. Today's Registered Users
        $todayUsers = User::whereDate('created_at', $todayDate)->latest()->get();
        $todayUsersCount = $todayUsers->count();

        // 5. Today's GST Bills
        $todayGstBills = GstBill::whereDate('created_at', $todayDate)->latest()->get();
        $todayGstBillsCount = $todayGstBills->count();
        $todayGstBillsAmount = $todayGstBills->sum('grand_total');

        // Build a unified chronological timeline for Today's Breakdown
        $todayTimeline = collect();

        // Add Orders
        foreach ($todayOrders as $order) {
            $customerName = $order->customer_name ?: ($order->user->name ?? 'Guest Customer');
            $customerMobile = $order->customer_mobile ?: ($order->user->phone ?? '');
            $amount = '₹' . number_format($order->total_amount ?: $order->total, 2);
            
            $todayTimeline->push([
                'timestamp' => $order->created_at,
                'time' => $order->created_at->format('h:i A'),
                'type' => 'order_created',
                'badge' => '🛍️ New Order',
                'badge_color' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'icon' => 'fas fa-shopping-cart text-emerald-600',
                'title' => "Order #{$order->id} placed by {$customerName}",
                'subtitle' => "Mobile: " . ($customerMobile ?: 'N/A') . " • Total: {$amount}",
                'status_badge' => strtoupper($order->status),
                'status_color' => $order->status === 'completed' ? 'bg-green-500 text-white' : ($order->status === 'confirmed' ? 'bg-blue-500 text-white' : ($order->status === 'dispatched' ? 'bg-purple-500 text-white' : 'bg-yellow-500 text-white')),
                'link' => route('admin.orders', ['search' => $order->id]),
            ]);
        }

        // Add Logs / Status Updates
        foreach ($todayLogs as $log) {
            $orderId = $log->order_id;
            $customerName = $log->order ? ($log->order->customer_name ?: ($log->order->user->name ?? 'Customer')) : 'Customer';
            
            $todayTimeline->push([
                'timestamp' => $log->created_at,
                'time' => $log->created_at->format('h:i A'),
                'type' => 'order_log',
                'badge' => '🔄 Status Update',
                'badge_color' => 'bg-blue-100 text-blue-800 border-blue-300',
                'icon' => 'fas fa-sync-alt text-blue-600',
                'title' => "Order #{$orderId} ({$customerName}) status changed",
                'subtitle' => $log->notes ?: "Status updated to " . ucfirst($log->status),
                'status_badge' => strtoupper($log->status ?: 'UPDATED'),
                'status_color' => 'bg-gray-700 text-white',
                'link' => route('admin.orders', ['search' => $orderId]),
            ]);
        }

        // Add Paid Orders to Payments Timeline
        foreach ($todayPaidOrders as $paidOrder) {
            $customerName = $paidOrder->customer_name ?: ($paidOrder->user->name ?? 'Customer');
            $customerMobile = $paidOrder->customer_mobile ?: ($paidOrder->user->phone ?? '');
            $amtValue = ($paidOrder->receive_amount !== null && (float)$paidOrder->receive_amount > 0)
                ? (float)$paidOrder->receive_amount
                : (float)($paidOrder->total_amount ?: ($paidOrder->total ?: 0));
            $amt = '₹' . number_format($amtValue, 2);
            $paidTime = $paidOrder->paid_at ?: ($paidOrder->updated_at ?: $paidOrder->created_at);

            $todayTimeline->push([
                'timestamp' => $paidTime,
                'time' => $paidTime->format('h:i A'),
                'type' => 'payment',
                'badge' => '✅ Paid & Verified',
                'badge_color' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'icon' => 'fas fa-check-circle text-emerald-600',
                'title' => "Payment of {$amt} verified for Order #{$paidOrder->id}",
                'subtitle' => "Customer: {$customerName}" . ($customerMobile ? " • {$customerMobile}" : "") . " • Status: " . ucfirst($paidOrder->status),
                'status_badge' => 'PAID',
                'status_color' => 'bg-emerald-600 text-white',
                'link' => route('admin.orders', ['search' => $paidOrder->id]),
            ]);
        }

        // Add Payments from Payment table (skip if already added via todayPaidOrders)
        foreach ($todayPayments as $payment) {
            if ($payment->status === 'verified' && in_array($payment->order_id, $paidOrderIds)) {
                continue;
            }
            $orderId = $payment->order_id;
            $amt = '₹' . number_format($payment->amount, 2);
            $isVerified = $payment->status === 'verified';
            
            $todayTimeline->push([
                'timestamp' => $payment->verified_at ?: $payment->created_at,
                'time' => ($payment->verified_at ?: $payment->created_at)->format('h:i A'),
                'type' => 'payment',
                'badge' => $isVerified ? '✅ Payment Verified' : '💳 Payment Submitted',
                'badge_color' => $isVerified ? 'bg-green-100 text-green-800 border-green-300' : 'bg-amber-100 text-amber-800 border-amber-300',
                'icon' => $isVerified ? 'fas fa-check-circle text-green-600' : 'fas fa-credit-card text-amber-600',
                'title' => "Payment of {$amt} for Order #{$orderId}",
                'subtitle' => "UPI / Txn: " . ($payment->transaction_id ?: ($payment->upi_id ?: 'N/A')) . ($payment->notes ? " • Notes: {$payment->notes}" : ""),
                'status_badge' => strtoupper($payment->status),
                'status_color' => $isVerified ? 'bg-green-600 text-white' : 'bg-amber-600 text-white',
                'link' => route('admin.payments'),
            ]);
        }

        // Add New Users
        foreach ($todayUsers as $u) {
            $todayTimeline->push([
                'timestamp' => $u->created_at,
                'time' => $u->created_at->format('h:i A'),
                'type' => 'user_registered',
                'badge' => '👤 User Registered',
                'badge_color' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                'icon' => 'fas fa-user-plus text-indigo-600',
                'title' => "New customer registration: {$u->name}",
                'subtitle' => "Phone: " . ($u->phone ?: 'N/A') . " • Email: " . ($u->email ?: 'N/A'),
                'status_badge' => 'REGISTERED',
                'status_color' => 'bg-indigo-600 text-white',
                'link' => route('admin.users'),
            ]);
        }

        // Add GST Bills
        foreach ($todayGstBills as $gb) {
            $amt = '₹' . number_format($gb->grand_total, 2);
            $todayTimeline->push([
                'timestamp' => $gb->created_at,
                'time' => $gb->created_at->format('h:i A'),
                'type' => 'gst_bill',
                'badge' => '🧾 GST Bill Created',
                'badge_color' => 'bg-purple-100 text-purple-800 border-purple-300',
                'icon' => 'fas fa-file-invoice-dollar text-purple-600',
                'title' => "GST Bill #{$gb->bill_number} generated for {$gb->customer_name}",
                'subtitle' => "Grand Total: {$amt} • GST / Aadhaar: " . ($gb->customer_gstin ?: 'N/A'),
                'status_badge' => 'GENERATED',
                'status_color' => 'bg-purple-600 text-white',
                'link' => route('admin.gst-bills.index', ['search' => $gb->bill_number]),
            ]);
        }

        // Sort timeline by timestamp descending
        $todayTimeline = $todayTimeline->sortByDesc('timestamp')->values();

        $todayBreakdown = [
            'orders_count' => $todayOrdersCount,
            'orders_revenue' => $todayOrdersRevenue,
            'payments_count' => $todayPaymentsVerifiedCount,
            'payments_amount' => $todayPaymentsVerifiedAmount,
            'users_count' => $todayUsersCount,
            'gst_bills_count' => $todayGstBillsCount,
            'gst_bills_amount' => $todayGstBillsAmount,
            'orders_list' => $todayOrders,
            'timeline' => $todayTimeline,
        ];

        $stats = [
            'total_users' => $userQuery->count(),
            'total_orders' => (clone $orderQuery)->count(),
            'verified_payments' => (clone $orderQuery)->whereIn('status', ['confirmed', 'dispatched', 'completed'])->where('payment_status', 'paid')->sum('total'),
            'stock_items' => Stock::active()->count(),
            'today_orders' => $todayOrdersCount,
            'today_payments' => $todayPaymentsVerifiedCount,
            'today_payments_count' => $todayPaymentsVerifiedCount,
            'today_payments_amount' => $todayPaymentsVerifiedAmount,
            'recent_activity' => $activityQuery->with('order')->latest()->take(5)->get(),
            'verified_payment_details' => $paymentQuery->whereNotNull('verified_at')->latest()->take(5)->get(['amount','upi_id','transaction_id','notes','created_at']),
            
            // Order status counts
            'pending_orders' => (clone $orderQuery)->where('status', 'pending')->count(),
            'confirmed_orders' => (clone $orderQuery)->where('status', 'confirmed')->count(),
            'dispatched_orders' => (clone $orderQuery)->where('status', 'dispatched')->count(),
            'completed_orders' => (clone $orderQuery)->where('status', 'completed')->count(),
        ];

        // Get unique years from orders
        $years = Order::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        if (!in_array(date('Y'), $years)) {
            array_unshift($years, (int)date('Y'));
        }

        return view('admin.dashboard', compact('stats', 'todayBreakdown', 'selectedYear', 'years'));
    }

    /**
     * Order Management
     */
    public function orders(Request $request)
    {
        $query = Order::with(['user', 'items', 'payment']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            if ($request->payment_status === 'paid') {
                $query->whereHas('payment', function($q) {
                    $q->whereNotNull('verified_at');
                });
            } else {
                $query->whereDoesntHave('payment', function($q) {
                    $q->whereNotNull('verified_at');
                });
            }
        }

        $orders = $query->latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Order Details
     */
    public function orderDetails($id)
    {
        $order = Order::with(['user', 'items', 'payment', 'logs'])->findOrFail($id);
        return view('admin.orders.details', compact('order'));
    }

    /**
     * Update Order Status
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $oldStatus = strtolower($order->status);
        $newStatus = strtolower($request->status);

        if (in_array($oldStatus, ['confirmed', 'dispatched', 'completed']) && $newStatus === 'pending') {
            return redirect()->back()->with('error', 'Once the status is Confirmed, it cannot be changed back to Pending.');
        }

        $order->update(['status' => $request->status]);

        // Recalculate stock ordered_counts dynamically
        \App\Models\Stock::recalculateOrderedCounts();

        // Log the status change
        OrderLog::create([
            'order_id' => $order->id,
            'status' => $newStatus,
            'changed_by' => 'admin',
            'notes' => "Status changed from {$oldStatus} to {$newStatus}"
        ]);

        // Send WhatsApp notification if status is dispatched or completed
        if (in_array($newStatus, ['dispatched', 'completed'])) {
            $this->whatsappService->sendOrderStatusUpdate($order);
        }

        return redirect()->back()->with('success', 'Order status updated successfully');
    }

    /**
     * Regenerate Order PDF
     */
    public function regenerateOrderPDF($id)
    {
        try {
            $order = Order::with(['user', 'items'])->findOrFail($id);
            
            \Log::info('Generating PDF for order: ' . $order->id);
            
            $response = $this->pdfService->downloadOrderConfirmation($order);
            
            \Log::info('PDF generated successfully for order: ' . $order->id);
            
            return $response;
        } catch (\Exception $e) {
            \Log::error('PDF generation failed: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Failed to generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Payment Management
     */
    public function payments(Request $request)
    {
        $query = Payment::with(['order.user']);

        if ($request->filled('status')) {
            if ($request->status === 'verified') {
                $query->whereNotNull('verified_at');
            } else {
                $query->whereNull('verified_at');
            }
        }

        $payments = $query->latest()->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    /**
     * Verify Payment
     */
    public function verifyPayment($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'verified_at' => now(),
            'verified_by' => Auth::id()
        ]);

        // Update order status if needed
        $payment->order->update(['payment_status' => 'paid']);

        return redirect()->back()->with('success', 'Payment verified successfully');
    }

    /**
     * Stock Management
     */
    public function stocks()
    {
        $stocks = Stock::latest()->paginate(15);
        return view('admin.stocks.index', compact('stocks'));
    }

    /**
     * Add Stock
     */
    public function addStock(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        Stock::create($request->all());

        return redirect()->back()->with('success', 'Stock item added successfully');
    }

    /**
     * Update Stock
     */
    public function updateStock(Request $request, $id)
    {
        $stock = Stock::findOrFail($id);
        $stock->update($request->all());

        return redirect()->back()->with('success', 'Stock updated successfully');
    }

    /**
     * Delete Stock
     */
    public function deleteStock($id)
    {
        $stock = Stock::findOrFail($id);
        $stock->delete();

        return redirect()->back()->with('success', 'Stock deleted successfully');
    }

    /**
     * Stock Logs
     */
    public function stockLogs()
    {
        $logs = Stock::withTrashed()->latest()->paginate(15);
        return view('admin.stocks.logs', compact('logs'));
    }

    /**
     * User Management
     */
    public function users()
    {
        $users = User::withCount('orders')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * User Details
     */
    public function userDetails($id)
    {
        $user = User::with(['orders.items', 'payments'])->findOrFail($id);
        return view('admin.users.details', compact('user'));
    }

    /**
     * Block/Unblock User
     */
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'unblocked' : 'blocked';
        return redirect()->back()->with('success', "User {$status} successfully");
    }

    /**
     * PDF Manager
     */
    public function pdfManager()
    {
        $priceListExists = Storage::disk('public')->exists('pdfs/price-list.pdf');
        $orderPDFs = Storage::disk('public')->files('pdfs/orders');

        return view('admin.pdf-manager', compact('priceListExists', 'orderPDFs'));
    }

    /**
     * Upload Price List
     */
    public function uploadPriceList(Request $request)
    {
        $request->validate([
            'price_list' => 'required|file|mimes:pdf|max:10240'
        ]);

        $file = $request->file('price_list');
        $file->storeAs('public/pdfs', 'price-list.pdf');

        return redirect()->back()->with('success', 'Price list uploaded successfully');
    }

    /**
     * Download Order PDF
     */
    public function downloadOrderPDF($filename)
    {
        $path = "public/pdfs/orders/{$filename}";
        
        if (!Storage::exists($path)) {
            abort(404);
        }

        return Storage::download($path);
    }

    /**
     * WhatsApp Links
     */
    public function whatsappLinks()
    {
        return view('admin.whatsapp-links');
    }

    /**
     * Generate WhatsApp OTP Link
     */
    public function generateOTPLink(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'name' => 'required|string'
        ]);

        $otp = rand(100000, 999999);
        $message = "Hi {$request->name}, your OTP for Radhe Crackers login is: {$otp}. Valid for 5 minutes.";

        $whatsappLink = $this->whatsappService->generateOTPLink($request->phone, $message);

        return response()->json(['link' => $whatsappLink]);
    }

    /**
     * Generate Order Summary Link
     */
    public function generateOrderSummaryLink(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id'
        ]);

        $order = Order::with(['user', 'items'])->findOrFail($request->order_id);
        $message = $this->whatsappService->generateOrderSummaryMessage($order);

        $whatsappLink = $this->whatsappService->generateOrderLink($order->user->phone, $message);

        return response()->json(['link' => $whatsappLink]);
    }

    /**
     * Settings
     */
    public function settings()
    {
        $settings = [
            'business_name' => config('app.name'),
            'admin_email' => config('mail.from.address'),
            'upi_id' => config('app.upi_id', ''),
            'otp_expiry' => config('app.otp_expiry', 5),
            'stock_release_interval' => config('app.stock_release_interval', 10),
            'stock_release_quantity' => config('app.stock_release_quantity', 10),
            'stock_expiry_time' => config('app.stock_expiry_time', 10),
        ];

        return view('admin.settings', compact('settings'));
    }

    /**
     * Update Settings
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'admin_email' => 'required|email',
            'upi_id' => 'required|string|max:255',
            'otp_expiry' => 'required|integer|min:1|max:60',
            'stock_release_interval' => 'required|integer|min:1|max:60',
            'stock_release_quantity' => 'required|integer|min:1|max:100',
            'stock_expiry_time' => 'required|integer|min:1|max:60',
        ]);

        // Update config or database settings
        // This would typically be stored in database or config files

        return redirect()->back()->with('success', 'Settings updated successfully');
    }

    /**
     * Export Orders
     */
    public function exportOrders(Request $request)
    {
        // Check if CSV content is in session (from Livewire)
        if (session()->has('export_csv_content')) {
            $csvContent = session('export_csv_content');
            $filename = session('export_csv_filename');
            
            // Clear session data
            session()->forget(['export_csv_content', 'export_csv_filename']);
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv; charset=UTF-8')
                ->header('Content-Disposition', "attachment; filename={$filename}");
        }

        // Fallback: generate CSV directly
        $selectedYear = $request->input('selected_year', $request->input('year'));

        $query = Order::with(['user', 'items', 'payment']);

        if ($selectedYear !== '' && $selectedYear !== null && $selectedYear !== 'all') {
            $query->whereYear('created_at', $selectedYear);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_mobile', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->get();

        return $this->exportOrdersCSV($orders, $selectedYear);
    }

    /**
     * Export Orders CSV
     */
    private function exportOrdersCSV($orders, $selectedYear = null)
    {
        $filename = 'orders_' . ($selectedYear && $selectedYear !== 'all' ? "year_{$selectedYear}_" : "") . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];
        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // CSV Headers
            fputcsv($file, ['Order ID', 'Customer', 'Phone', 'Items', 'Total', 'Received Amount', 'Status', 'Date']);
            foreach ($orders as $order) {
                // Decode HTML entities (e.g. &quot; => ") in item names
                $items = collect($order->items_json ?? [])->pluck('product_name')->filter()->map(function($name) {
                    return html_entity_decode($name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                })->implode(', ');

                if (empty($items) && $order->items) {
                    $items = $order->items->pluck('product_name')->filter()->map(function($name) {
                        return html_entity_decode($name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    })->implode(', ');
                }

                $customerName = $order->customer_name ?: ($order->user->name ?? 'Guest');
                $customerPhone = $order->customer_mobile ?: ($order->user->phone ?? '');
                $totalAmount = number_format((float)($order->total_amount ?: $order->total), 2, '.', '');

                $receivedAmountVal = $order->receive_amount !== null
                    ? (float)$order->receive_amount
                    : (in_array(strtolower($order->status ?? ''), ['confirmed', 'dispatched', 'completed']) ? (float)($order->total_amount ?: $order->total) : 0);
                $receivedAmount = number_format($receivedAmountVal, 2, '.', '');

                fputcsv($file, [
                    $order->id,
                    $customerName,
                    $customerPhone,
                    $items,
                    $totalAmount,
                    $receivedAmount,
                    $order->status,
                    $order->created_at ? $order->created_at->format('Y-m-d H:i:s') : ''
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Users
     */
    public function exportUsers(Request $request)
    {
        // Check if CSV content is in session (from Livewire)
        if (session()->has('export_csv_content')) {
            $csvContent = session('export_csv_content');
            $filename = session('export_csv_filename');
            
            // Clear session data
            session()->forget(['export_csv_content', 'export_csv_filename']);
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', "attachment; filename={$filename}");
        }

        // Fallback: generate CSV directly
        $selectedYear = $request->input('selected_year', $request->input('year'));
        $query = User::withCount('orders');
        if ($selectedYear !== '' && $selectedYear !== null && $selectedYear !== 'all') {
            $query->whereYear('created_at', $selectedYear);
        }
        $users = $query->get();
        return $this->exportUsersCSV($users, $selectedYear);
    }

    /**
     * Export Payments
     */
    public function exportPayments(Request $request)
    {
        // Check if CSV content is in session (from Livewire)
        if (session()->has('export_csv_content')) {
            $csvContent = session('export_csv_content');
            $filename = session('export_csv_filename');
            
            // Clear session data
            session()->forget(['export_csv_content', 'export_csv_filename']);
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', "attachment; filename={$filename}");
        }

        // Fallback: generate CSV directly
        $selectedYear = $request->input('selected_year', $request->input('year'));
        $query = Payment::with(['order.user']);
        if ($selectedYear !== '' && $selectedYear !== null && $selectedYear !== 'all') {
            $query->whereYear('created_at', $selectedYear);
        }
        $payments = $query->get();
        return $this->exportPaymentsCSV($payments, $selectedYear);
    }

    /**
     * Export Stocks
     */
    /**
     * Export Stocks
     */
    public function exportStocks(Request $request)
    {
        // Check if CSV content is in session (from Livewire)
        if (session()->has('export_csv_content')) {
            $csvContent = session('export_csv_content');
            $filename = session('export_csv_filename');
            
            // Clear session data
            session()->forget(['export_csv_content', 'export_csv_filename']);
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', "attachment; filename={$filename}");
        }

        // Fallback: generate CSV directly with year filtering
        $selectedYear = $request->has('selected_year') ? $request->input('selected_year') : ($request->has('year') ? $request->input('year') : null);

        $query = Stock::query();

        if ($selectedYear !== '' && $selectedYear !== null && $selectedYear !== 'all') {
            $query->whereYear('created_at', $selectedYear);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status_filter')) {
            $status = $request->input('status_filter');
            switch($status) {
                case 'active':
                    $query->where('is_active', true);
                    break;
                case 'inactive':
                    $query->where('is_active', false);
                    break;
                case 'available':
                    $query->where('show_on_shop', true);
                    break;
                case 'out_of_stock':
                    $query->where('show_on_shop', false);
                    break;
            }
        }

        $stocks = $query->get();

        // Calculate year-specific ordered counts
        $ordersQuery = \App\Models\Order::query()->whereNotIn('status', ['cancelled', 'pending']);
        if ($selectedYear !== '' && $selectedYear !== null && $selectedYear !== 'all') {
            $ordersQuery->whereYear('created_at', $selectedYear);
        }
        $orders = $ordersQuery->get();

        $countByStockId = [];
        $countByName = [];
        foreach ($orders as $ord) {
            $items = is_array($ord->items_json) ? $ord->items_json : json_decode($ord->items_json ?? '[]', true);
            if (is_array($items) && count($items) > 0) {
                foreach ($items as $item) {
                    $pId = $item['product_id'] ?? $item['stock_id'] ?? null;
                    $name = $item['product_name'] ?? $item['item_name'] ?? null;
                    $qty = (int)($item['quantity'] ?? 0);
                    if ($qty > 0) {
                        if ($pId) $countByStockId[$pId] = ($countByStockId[$pId] ?? 0) + $qty;
                        if ($name) $countByName[$name] = ($countByName[$name] ?? 0) + $qty;
                    }
                }
            } else {
                foreach ($ord->items as $oi) {
                    $qty = (int)($oi->quantity ?? 0);
                    if ($qty > 0) {
                        if ($oi->stock_id) $countByStockId[$oi->stock_id] = ($countByStockId[$oi->stock_id] ?? 0) + $qty;
                        if ($oi->product_name) $countByName[$oi->product_name] = ($countByName[$oi->product_name] ?? 0) + $qty;
                    }
                }
            }
        }

        foreach ($stocks as $stock) {
            if ($selectedYear !== '' && $selectedYear !== null && $selectedYear !== 'all') {
                $stock->ordered_count = $countByStockId[$stock->id] ?? $countByName[$stock->item_name] ?? 0;
            }
        }

        return $this->exportStocksCSV($stocks, $selectedYear);
    }

    /**
     * Export Users CSV
     */
    private function exportUsersCSV($users, $selectedYear = null)
    {
        $filename = 'users_' . ($selectedYear && $selectedYear !== 'all' ? "year_{$selectedYear}_" : "") . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, ['User ID', 'Name', 'Phone', 'Email', 'Status', 'Total Orders', 'Created Date']);
            
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->phone,
                    $user->email ?? 'N/A',
                    $user->is_active ? 'Active' : 'Inactive',
                    $user->orders_count,
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Payments CSV
     */
    private function exportPaymentsCSV($payments, $selectedYear = null)
    {
        $filename = 'payments_' . ($selectedYear && $selectedYear !== 'all' ? "year_{$selectedYear}_" : "") . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, ['Payment ID', 'Order ID', 'Customer', 'Amount', 'UPI ID', 'Transaction ID', 'Status', 'Created Date']);
            
            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->id,
                    $payment->order_id,
                    $payment->order->user->name ?? 'N/A',
                    $payment->amount,
                    $payment->upi_id,
                    $payment->transaction_id,
                    $payment->status,
                    $payment->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Stocks CSV
     */
    private function exportStocksCSV($stocks, $selectedYear = null)
    {
        $filename = 'stocks_' . ($selectedYear && $selectedYear !== 'all' ? "year_{$selectedYear}_" : "") . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];
        $callback = function() use ($stocks) {
            $file = fopen('php://output', 'w');
            // CSV Headers (match bulk upload template)
            fputcsv($file, [
                'item_name', 'category', 'description', 'quantity', 'price', 'original_price', 'discount_percentage', 'special_discount_percentage', 'is_active', 'show_on_shop', 'is_popular', 'is_latest', 'expires_at', 'ordered_count', 'last_released_at', 'next_release_at', 'youtube_url', 'image'
            ]);
            foreach ($stocks as $stock) {
                fputcsv($file, [
                    $stock->item_name,
                    $stock->category,
                    $stock->description,
                    $stock->quantity,
                    $stock->price,
                    $stock->original_price,
                    $stock->discount_percentage,
                    $stock->special_discount_percentage,
                    $stock->is_active ? '1' : '0',
                    $stock->show_on_shop ? '1' : '0',
                    $stock->is_popular ? '1' : '0',
                    $stock->is_latest ? '1' : '0',
                    $stock->expires_at ? $stock->expires_at->format('Y-m-d H:i:s') : '',
                    $stock->ordered_count,
                    $stock->last_released_at ? $stock->last_released_at->format('Y-m-d H:i:s') : '',
                    $stock->next_release_at ? $stock->next_release_at->format('Y-m-d H:i:s') : '',
                    $stock->youtube_url,
                    $stock->image
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}