<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\BestOffersController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\PriceListController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\Auth\OTPLoginController;
use App\Http\Controllers\TrackOrderController;
use App\Livewire\Admin\HomeContentManager;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;









// Public Unauthenticated PDF Direct Binary Stream Route for WhatsApp & Customers
Route::get('/public-pdf/{id}', function ($id) {
    $order = \App\Models\Order::with(['user', 'payment', 'logs'])->find($id);
    if (!$order) {
        abort(404);
    }
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.user-order-invoice', compact('order'))->setPaper('a4', 'portrait');
    return response($pdf->output(), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="Radhe_Crackers_Order_#' . $id . '.pdf"',
        'Cache-Control' => 'no-cache, no-store, must-revalidate, max-age=0',
        'Pragma' => 'no-cache',
        'Expires' => '0',
    ]);
})->name('public.pdf_invoice');

















// Public routes
Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/payment-options', function () {
    return view('pages.payment-options');
})->name('payment-options');

// Require authentication for these pages
Route::middleware('auth')->group(function () {
    // Chit Funds Routes (Savings Scheme - Login Required)
    Route::get('/chit-funds', [App\Http\Controllers\ChitFundsController::class, 'index'])->name('chit-funds.index');
    Route::post('/chit-funds/join', [App\Http\Controllers\ChitFundsController::class, 'join'])->name('chit-funds.join');
    Route::post('/chit-funds/pay', [App\Http\Controllers\ChitFundsController::class, 'payInstallment'])->name('chit-funds.pay');
    Route::get('/chit-funds/payment/{id}', [App\Http\Controllers\ChitFundsController::class, 'paymentPage'])->name('chit-funds.payment');
    Route::get('/chit-funds/payment/{id}/screenshot', [App\Http\Controllers\ChitFundsController::class, 'viewPaymentScreenshot'])->name('chit-funds.payment.screenshot');
    Route::get('/chit-funds/receipt/{id}', [App\Http\Controllers\ChitFundsController::class, 'downloadReceiptPdf'])->name('chit-funds.receipt');
    Route::get('/chit-funds/dashboard', [App\Http\Controllers\ChitFundsController::class, 'dashboard'])->name('chit-funds.dashboard');

    Route::get('/estimate', [ShopController::class, 'index'])->name('shop');
    Route::get('/quotation', [App\Http\Controllers\ExpressShopController::class, 'index'])->name('express-shop');
    Route::post('/quotation/estimate-pdf', [App\Http\Controllers\ExpressShopController::class, 'estimatePdf'])->name('express-shop.estimate-pdf');
    Route::get('/combos', [App\Http\Controllers\ComboOfferController::class, 'index'])->name('combos');
    Route::get('/price-list', [PriceListController::class, 'show'])->name('price-list');
    Route::get('/track-order', [TrackOrderController::class, 'show'])->name('track-order.show');
    Route::post('/track-order', [TrackOrderController::class, 'track'])->name('track-order.track');
});

// Remove or comment out the old public versions of these routes
// Route::get('/shop', [ShopController::class, 'index'])->name('shop');
// Route::get('/express-shop', [App\Http\Controllers\ExpressShopController::class, 'index'])->name('express-shop');
// Route::post('/express-shop/estimate-pdf', [App\Http\Controllers\ExpressShopController::class, 'estimatePdf'])->name('express-shop.estimate-pdf');
// Route::get('/price-list', [\App\Http\Controllers\PriceListController::class, 'show'])->name('price-list');
// Route::get('/track-order', [TrackOrderController::class, 'show'])->name('track-order.show');
// Route::post('/track-order', [TrackOrderController::class, 'track'])->name('track-order.track');

Route::get('/sale-products', [BestOffersController::class, 'index'])->name('sale-products');
Route::get('/sale-products/{category}', [BestOffersController::class, 'getByCategory'])->name('sale-products.category');

// Authentication routes
Route::get('/login', [OTPLoginController::class, 'showLoginForm'])->name('login');
Route::post('/login/send-otp', [OTPLoginController::class, 'sendOtp'])->name('login.sendOtp');
Route::post('/login/verify-otp', [OTPLoginController::class, 'verifyOtp'])->name('login.verifyOtp');
Route::post('/logout', [OTPController::class, 'logout'])->name('logout');

// Protected user routes
Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');

    Route::get('/order', [OrderController::class, 'showOrderForm'])->name('order.form');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
    Route::get('/order/{id}', [OrderController::class, 'showOrder'])->name('order.show');
    Route::get('/order/{id}/pdf', [OrderController::class, 'downloadPDF'])->name('order.pdf');
});

// Checkout routes (accessible by guests and users)
Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'showForm'])->name('checkout.form');
Route::post('/checkout', [App\Http\Controllers\CheckoutController::class, 'submitForm'])->name('checkout.submit');

// Smart Checkout routes
Route::get('/smart-checkout', [App\Http\Controllers\SmartCheckoutController::class, 'show'])->name('smart-checkout.show');
Route::post('/smart-checkout', [App\Http\Controllers\SmartCheckoutController::class, 'submit'])->name('smart-checkout.submit');
Route::post('/api/coupons/validate', [App\Http\Controllers\SmartCheckoutController::class, 'validateCoupon'])->name('smart-checkout.validate-coupon');
Route::get('/api/coupons/available', [App\Http\Controllers\SmartCheckoutController::class, 'getAvailableCoupons'])->name('smart-checkout.available-coupons');
Route::post('/smart-checkout/draft', [App\Http\Controllers\SmartCheckoutController::class, 'saveDraft'])->name('smart-checkout.save-draft');
Route::get('/smart-checkout/draft', [App\Http\Controllers\SmartCheckoutController::class, 'loadDraft'])->name('smart-checkout.load-draft');
Route::get('/api/csrf-token', function () {
    return response()->json([
        'csrf_token' => csrf_token()
    ]);
})->name('api.csrf-token');

Route::get('/price-list', [PriceListController::class, 'show'])->name('price-list');
Route::get('/price-list/download', [\App\Http\Controllers\PriceListController::class, 'download'])->middleware('auth')->name('price-list.download');

Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('orders', [UserOrderController::class, 'index'])->name('orders');
    Route::get('orders/{order}', [UserOrderController::class, 'show'])->name('orders.show');
    Route::get('orders/{order}/pdf', [UserOrderController::class, 'downloadPdf'])->name('orders.pdf');
    Route::get('orders-export-csv', [UserOrderController::class, 'exportCsv'])->name('orders.export.csv');
    // New invoice-style PDF routes
    Route::get('orders/{order}/invoice-pdf', [UserOrderController::class, 'downloadInvoicePdf'])->name('orders.invoice_pdf');
    Route::get('order-invoice-pdf', [UserOrderController::class, 'downloadAllInvoicePdf'])->name('orders.invoice_pdf_all');
});

Route::post('/admin/stocks/{id}/toggle-active', [App\Http\Controllers\Admin\StockController::class, 'toggleStockStatus'])
    ->name('admin.stocks.toggle-active');
    
// Redirect singular /chitfund URLs to standalone /chitfunds portal
Route::get('/chitfund', fn () => redirect('/chitfunds'));
Route::get('/chitfund/{any}', fn (string $any) => redirect('/chitfunds/' . $any))->where('any', '.*');

// Standalone Chit Funds Admin Portal (/chitfunds)
Route::prefix('chitfunds')->name('chitfunds.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'showChitFundsLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'chitFundsLogin']);
    Route::post('/logout', [App\Http\Controllers\Auth\AdminLoginController::class, 'chitFundsLogout'])->name('logout');

    Route::middleware('chitfunds.auth')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ChitFundsController::class, 'index'])->name('index');
        Route::get('/participant/{id}', [App\Http\Controllers\Admin\ChitFundsController::class, 'getParticipantDetails'])->name('participant.details');
        Route::post('/participant/{id}/update', [App\Http\Controllers\Admin\ChitFundsController::class, 'updateParticipant'])->name('participant.update');
        Route::match(['post', 'delete'], '/participant/{id}/delete', [App\Http\Controllers\Admin\ChitFundsController::class, 'deleteParticipant'])->name('participant.delete');
        Route::post('/installment/toggle-status', [App\Http\Controllers\Admin\ChitFundsController::class, 'toggleInstallmentStatus'])->name('installment.toggle');
        Route::post('/payment/{id}/verify', [App\Http\Controllers\Admin\ChitFundsController::class, 'verifyPayment'])->name('payment.verify');
        Route::post('/payment/{id}/reject', [App\Http\Controllers\Admin\ChitFundsController::class, 'rejectPayment'])->name('payment.reject');
        Route::post('/payment/manual', [App\Http\Controllers\Admin\ChitFundsController::class, 'recordManualPayment'])->name('payment.manual');
        Route::post('/payments/clear-all', [App\Http\Controllers\Admin\ChitFundsController::class, 'clearAllPayments'])->name('payments.clear-all');
        Route::post('/offers/{id}/toggle', [App\Http\Controllers\Admin\ChitFundsController::class, 'toggleOfferDelivery'])->name('offers.toggle');
        Route::get('/export', [App\Http\Controllers\Admin\ChitFundsController::class, 'exportReport'])->name('export');
    });
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin index redirect
    Route::get('/', function () {
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('admin.login');
    });

    // Admin Login
    Route::get('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Auth\AdminLoginController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('admin.auth')->group(function () {
        // Export Orders (CSV, filter by status)
        Route::get('/orders/export', [App\Http\Controllers\AdminController::class, 'exportOrders'])->name('orders.export');
        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
        
        // Orders Management
        Route::get('/orders', function () {
            return view('admin.orders.index');
        })->name('orders');
        Route::get('/orders/{id}', function ($id) {
            return view('admin.orders.details', compact('id'));
        })->name('orders.details');
        
        // Payments Management
        Route::get('/payments', function () {
            return view('admin.payments.index');
        })->name('payments');

        // GST Bills Management
        Route::get('/gst-bills', [App\Http\Controllers\Admin\GstBillController::class, 'index'])->name('gst-bills.index');
        Route::get('/gst-bills/create', [App\Http\Controllers\Admin\GstBillController::class, 'create'])->name('gst-bills.create');
        Route::post('/gst-bills', [App\Http\Controllers\Admin\GstBillController::class, 'store'])->name('gst-bills.store');
        Route::get('/gst-bills/{id}/pdf', [App\Http\Controllers\Admin\GstBillController::class, 'showPdf'])->name('gst-bills.pdf');
        Route::delete('/gst-bills/{id}', [App\Http\Controllers\Admin\GstBillController::class, 'destroy'])->name('gst-bills.destroy');

        // Stock Management
        Route::get('/stocks', [App\Http\Controllers\Admin\StockController::class, 'index'])->name('stocks');
        Route::get('/stocks/add', [App\Http\Controllers\Admin\StockController::class, 'addForm'])->name('stocks.add');
        Route::post('/stocks/add', [App\Http\Controllers\Admin\StockController::class, 'store'])->name('stocks.store');
        Route::get('/stocks/{id}/edit', [App\Http\Controllers\Admin\StockController::class, 'edit'])->name('stocks.edit');
        Route::delete('/stocks/{id}', [App\Http\Controllers\Admin\StockController::class, 'destroy'])->name('stocks.destroy');
        Route::put('/stocks/{id}', [App\Http\Controllers\Admin\StockController::class, 'update'])->name('stocks.update');
        Route::post('/stocks/{id}/remove-image', [App\Http\Controllers\Admin\StockController::class, 'removeImage'])->name('stocks.remove-image');
        Route::get('/stocks/ordering', function () {
            return view('admin.stocks.ordering');
        })->name('stocks.ordering');
        Route::post('/stocks/{id}/toggle-show-on-shop', [App\Http\Controllers\Admin\StockController::class, 'toggleShowOnShop'])->name('stocks.toggle-show-on-shop');
        Route::post('/stocks/{id}/toggle-show-on-home', [App\Http\Controllers\Admin\StockController::class, 'toggleShowOnHome'])->name('stocks.toggle-show-on-home');
        Route::get('/stocks/logs', function () {
            return view('admin.stocks.logs');
        })->name('stocks.logs');
        Route::match(['get', 'post'], '/stocks/download-template', [App\Http\Controllers\Admin\StockController::class, 'downloadTemplate'])->name('stocks.download-template');
        Route::post('/stocks/import-csv', [App\Http\Controllers\Admin\StockController::class, 'importCsv'])->name('stocks.import-csv');
        Route::post('/stocks/preview-import', [App\Http\Controllers\Admin\StockController::class, 'previewImport'])->name('stocks.preview-import');
        Route::post('/stocks/bulk-deactivate-year', [App\Http\Controllers\Admin\StockController::class, 'bulkDeactivateYear'])->name('stocks.bulk-deactivate-year');
        Route::post('/stocks/bulk-hide-year', [App\Http\Controllers\Admin\StockController::class, 'bulkHideYear'])->name('stocks.bulk-hide-year');
        Route::post('/stocks/bulk-activate-year', [App\Http\Controllers\Admin\StockController::class, 'bulkActivateYear'])->name('stocks.bulk-activate-year');
        Route::post('/stocks/bulk-show-year', [App\Http\Controllers\Admin\StockController::class, 'bulkShowYear'])->name('stocks.bulk-show-year');
        Route::post('/stocks/bulk-delete-year', [App\Http\Controllers\Admin\StockController::class, 'bulkDeleteYear'])->name('stocks.bulk-delete-year');
        
    
        // Coupon Management
        Route::get('/coupons', [App\Http\Controllers\Admin\CouponController::class, 'index'])->name('coupons');
        Route::get('/coupons/create', [App\Http\Controllers\Admin\CouponController::class, 'create'])->name('coupons.create');
        Route::post('/coupons', [App\Http\Controllers\Admin\CouponController::class, 'store'])->name('coupons.store');
        Route::get('/coupons/{coupon}/edit', [App\Http\Controllers\Admin\CouponController::class, 'edit'])->name('coupons.edit');
        Route::put('/coupons/{coupon}', [App\Http\Controllers\Admin\CouponController::class, 'update'])->name('coupons.update');
        Route::delete('/coupons/{coupon}', [App\Http\Controllers\Admin\CouponController::class, 'destroy'])->name('coupons.destroy');
        Route::patch('/coupons/{coupon}/toggle-status', [App\Http\Controllers\Admin\CouponController::class, 'toggleStatus'])->name('coupons.toggle-status');
        Route::get('/coupons/{coupon}/usage', [App\Http\Controllers\Admin\CouponController::class, 'usage'])->name('coupons.usage');
        Route::get('/coupons/generate-code', [App\Http\Controllers\Admin\CouponController::class, 'generateCode'])->name('coupons.generate-code');
        Route::get('/coupons/demo', function () {
            return view('admin.coupons.demo');
        })->name('coupons.demo');
        Route::post('/coupons/import', [App\Http\Controllers\Admin\CouponController::class, 'importCsv'])->name('coupons.import');
        Route::get('/coupons/export-csv', [App\Http\Controllers\Admin\CouponController::class, 'exportCsv'])->name('coupons.export-csv');
        Route::get('/coupons/download-template', [App\Http\Controllers\Admin\CouponController::class, 'downloadTemplate'])->name('coupons.download-template');
        
        // API Routes for Coupons (for frontend integration)
        Route::prefix('api')->name('api.')->group(function () {
            Route::post('/coupons/validate', [App\Http\Controllers\Api\CouponController::class, 'validate'])->name('coupons.validate');
            Route::get('/coupons/available', [App\Http\Controllers\Api\CouponController::class, 'available'])->name('coupons.available');
        });
        
        // User Management
        Route::get('/users', function () {
            return view('admin.users.index');
        })->name('users');
        Route::get('/users/{id}', function ($id) {
            return view('admin.users.details', compact('id'));
        })->name('users.details');
        // Export Ordered Items CSV (product name and count only)
        Route::get('/export/ordered-items', [App\Http\Controllers\Admin\StockController::class, 'exportOrderedItems'])->name('export.ordered-items');
        
        // Content Management
        Route::get('/content', function () {
            return view('admin.content');
        })->name('content');
        
        // PDF Manager
        Route::get('/pdf-manager', function () {
            return view('admin.pdf-manager');
        })->name('pdf-manager');
        
        // WhatsApp Links
        Route::get('/whatsapp-links', function () {
            return view('admin.whatsapp-links');
        })->name('whatsapp-links');
        
        // Settings
        Route::get('/settings', function () {
            return view('admin.settings');
        })->name('settings');
        
        // CSV Export
        Route::get('/export/orders', [App\Http\Controllers\AdminController::class, 'exportOrders'])->name('export.orders');
        Route::get('/export/users', [App\Http\Controllers\AdminController::class, 'exportUsers'])->name('export.users');
        Route::get('/export/payments', [App\Http\Controllers\AdminController::class, 'exportPayments'])->name('export.payments');
        Route::get('/export/stocks', [App\Http\Controllers\AdminController::class, 'exportStocks'])->name('export.stocks');

        // New route for viewing the order confirmation PDF inline in the browser
        Route::get('/orders/{order}/view-pdf', [\App\Http\Controllers\Admin\OrderController::class, 'viewPdf'])->name('orders.view_pdf');
        
        // New route for downloading the order confirmation PDF
        Route::get('/orders/{order}/download-pdf', [\App\Http\Controllers\Admin\OrderController::class, 'downloadPdf'])->name('orders.download_pdf');
        
        // New route for downloading the order invoice PDF
        Route::get('/orders/{order}/download-invoice-pdf', [\App\Http\Controllers\Admin\OrderController::class, 'downloadInvoicePdf'])->name('orders.download_invoice_pdf');
        
        // New route for downloading all orders invoice PDF
        Route::get('/orders/download-all-invoice-pdf', [\App\Http\Controllers\Admin\OrderController::class, 'downloadAllInvoicePdf'])->name('orders.download_all_invoice_pdf');

        // Category Management
        Route::get('/categories', \App\Http\Livewire\Admin\Categories::class)->name('categories');
        // Home Page Products CRUD & quick toggles
        Route::post('homepage_products/{id}/toggle-popular', [App\Http\Controllers\Admin\HomepageProductController::class, 'togglePopular'])->name('homepage_products.toggle_popular');
        Route::post('homepage_products/{id}/toggle-latest', [App\Http\Controllers\Admin\HomepageProductController::class, 'toggleLatest'])->name('homepage_products.toggle_latest');
        Route::post('homepage_products/sync-from-stocks', [App\Http\Controllers\Admin\HomepageProductController::class, 'syncFromStocks'])->name('homepage_products.sync_from_stocks');
        Route::resource('homepage_products', App\Http\Controllers\Admin\HomepageProductController::class);

        // Homepage Category Cards Management (Best For Your Categories - 2026)
        Route::post('homepage_categories/{id}/toggle', [App\Http\Controllers\Admin\HomepageCategoryController::class, 'toggle'])->name('homepage_categories.toggle');
        Route::post('homepage_categories/reset-defaults', [App\Http\Controllers\Admin\HomepageCategoryController::class, 'resetDefaults'])->name('homepage_categories.reset_defaults');
        Route::resource('homepage_categories', App\Http\Controllers\Admin\HomepageCategoryController::class);

        // Hero Carousel Management
        Route::post('hero_carousel/{id}/toggle', [App\Http\Controllers\Admin\HeroCarouselController::class, 'toggle'])->name('hero_carousel.toggle');
        Route::resource('hero_carousel', App\Http\Controllers\Admin\HeroCarouselController::class);

        Route::get('/admin/galleryImages-upload', \App\Livewire\Admin\StockImageUpload::class)->name('galleryImages-upload.index');
    });
});

    Route::get('/run-migrations', function () {
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            return 'Migration output: <pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
        } catch (\Exception $e) {
            return 'Error during migration: ' . $e->getMessage();
        }
    });

// Comprehensive fallback storage route for serving product images on Hostinger / shared hosting
Route::get('/storage/{path}', function ($path) {
    // 1. Clean path of duplicate prefixes
    $cleanFilename = preg_replace('#^(public/|storage/|stocks/|homepage_products/)+#', '', $path);
    $filename = basename($path);

    // List of candidate paths to locate the uploaded file
    $candidates = [
        storage_path('app/public/stocks/' . $cleanFilename),
        storage_path('app/public/stocks/' . $filename),
        storage_path('app/public/homepage_products/' . $cleanFilename),
        storage_path('app/public/homepage_products/' . $filename),
        storage_path('app/public/' . $path),
        storage_path('app/public/' . $cleanFilename),
        public_path('storage/stocks/' . $cleanFilename),
        public_path('storage/stocks/' . $filename),
        public_path('storage/homepage_products/' . $cleanFilename),
        public_path('storage/homepage_products/' . $filename),
        public_path('storage/' . $path),
        public_path('storage/' . $cleanFilename),
        public_path('storage/' . $filename),
        public_path('stocks/' . $cleanFilename),
        public_path('stocks/' . $filename),
        public_path('uploads/' . $cleanFilename),
        public_path('uploads/' . $filename),
        public_path($path),
        public_path($cleanFilename),
        public_path($filename),
        base_path('public/storage/stocks/' . $filename),
        base_path('public/storage/' . $cleanFilename),
        base_path('public/' . $filename),
        base_path('storage/app/public/stocks/' . $filename),
        base_path('storage/stocks/' . $filename),
        base_path('storage/' . $cleanFilename),
        base_path('stocks/' . $filename),
        base_path($cleanFilename),
        base_path($filename),
    ];

    foreach ($candidates as $filePath) {
        if (file_exists($filePath) && !is_dir($filePath)) {
            \App\Models\Stock::syncUploadedFile($path);
            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $mimeTypes = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'svg' => 'image/svg+xml',
                'pdf' => 'application/pdf',
            ];
            $mime = $mimeTypes[$ext] ?? (function_exists('mime_content_type') ? (mime_content_type($filePath) ?: 'image/jpeg') : 'image/jpeg');
            return response()->file($filePath, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    // Default fallback firework image if requested file is missing from disk
    $defaultCandidates = [
        public_path('images/firework-default.png'),
        base_path('images/firework-default.png'),
        base_path('public/images/firework-default.png'),
    ];
    foreach ($defaultCandidates as $defImg) {
        if (file_exists($defImg)) {
            return response()->file($defImg, [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'no-cache, private',
            ]);
        }
    }

    abort(404);
})->where('path', '.*');

// Route fallback for direct stock image URLs
Route::get('/stocks/{path}', function ($path) {
    return redirect('/storage/stocks/' . $path);
})->where('path', '.*');

// Route fallback for relative image URLs requested from /estimate/
Route::get('/estimate/{filename}', function ($filename) {
    return redirect('/storage/stocks/' . basename($filename));
})->where('filename', '.*?\.(jpg|jpeg|png|gif|webp|svg)$');

// Direct root image route fallback handler for images without /storage/ prefix
Route::get('/{filename}', function ($filename) {
    $cleanFilename = basename($filename);
    $candidates = [
        public_path('storage/stocks/' . $cleanFilename),
        storage_path('app/public/stocks/' . $cleanFilename),
        public_path('storage/homepage_products/' . $cleanFilename),
        storage_path('app/public/homepage_products/' . $cleanFilename),
        public_path('uploads/' . $cleanFilename),
        public_path('storage/' . $cleanFilename),
        storage_path('app/public/' . $cleanFilename),
        public_path('stocks/' . $cleanFilename),
        public_path($cleanFilename),
        base_path('public/storage/stocks/' . $cleanFilename),
        base_path('public/' . $cleanFilename),
        base_path('storage/app/public/stocks/' . $cleanFilename),
        base_path('storage/stocks/' . $cleanFilename),
        base_path('stocks/' . $cleanFilename),
        base_path($cleanFilename),
    ];
    foreach ($candidates as $filePath) {
        if (file_exists($filePath) && !is_dir($filePath)) {
            \App\Models\Stock::syncUploadedFile($cleanFilename);
            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $mimeTypes = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'svg' => 'image/svg+xml',
            ];
            $mime = $mimeTypes[$ext] ?? 'image/jpeg';
            return response()->file($filePath, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    // Default fallback firework image if requested file is missing from disk
    $defaultCandidates = [
        public_path('images/firework-default.png'),
        base_path('images/firework-default.png'),
        base_path('public/images/firework-default.png'),
    ];
    foreach ($defaultCandidates as $defImg) {
        if (file_exists($defImg)) {
            return response()->file($defImg, [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'no-cache, private',
            ]);
        }
    }

    abort(404);
})->where('filename', '.*?\.(jpg|jpeg|png|gif|webp|svg)$');


