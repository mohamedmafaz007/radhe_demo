<div class="p-6 bg-white rounded-lg shadow-md">
    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif
    
    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif
    
    @if (session()->has('info'))
        <div class="mb-4 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded-lg">
            <i class="fas fa-info-circle mr-2"></i>
            {{ session('info') }}
        </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Order Management</h2>
            <p class="text-gray-600">Manage and track all customer orders</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 mt-4 sm:mt-0">
            <button wire:click="exportOrders" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export CSV
            </button>
            
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div wire:click="$set('status_filter', 'all')" class="cursor-pointer p-4 rounded-lg transition-all duration-200 shadow-sm border {{ ($status_filter === 'all' || (isset($statusFilter) && $statusFilter === 'all') || empty($status_filter)) ? 'bg-blue-100 border-blue-500 ring-2 ring-blue-400' : 'bg-blue-50 border-blue-200 hover:bg-blue-100' }}">
            <div class="text-2xl font-bold text-blue-700">{{ $totalOrders }}</div>
            <div class="text-xs font-semibold text-blue-800 uppercase tracking-wider mt-1">Total Orders</div>
        </div>
        <div wire:click="$set('status_filter', 'pending')" class="cursor-pointer p-4 rounded-lg transition-all duration-200 shadow-sm border {{ ($status_filter === 'pending' || (isset($statusFilter) && $statusFilter === 'pending')) ? 'bg-yellow-100 border-yellow-500 ring-2 ring-yellow-400' : 'bg-yellow-50 border-yellow-200 hover:bg-yellow-100' }}">
            <div class="text-2xl font-bold text-yellow-700">{{ $pendingOrders }}</div>
            <div class="text-xs font-semibold text-yellow-800 uppercase tracking-wider mt-1">Pending</div>
        </div>
        <div wire:click="$set('status_filter', 'confirmed')" class="cursor-pointer p-4 rounded-lg transition-all duration-200 shadow-sm border {{ ($status_filter === 'confirmed' || (isset($statusFilter) && $statusFilter === 'confirmed')) ? 'bg-green-100 border-green-500 ring-2 ring-green-400' : 'bg-green-50 border-green-200 hover:bg-green-100' }}">
            <div class="text-2xl font-bold text-green-700">{{ $confirmedOrders }}</div>
            <div class="text-xs font-semibold text-green-800 uppercase tracking-wider mt-1">Confirmed</div>
        </div>
        <div wire:click="$set('status_filter', 'dispatched')" class="cursor-pointer p-4 rounded-lg transition-all duration-200 shadow-sm border {{ ($status_filter === 'dispatched' || (isset($statusFilter) && $statusFilter === 'dispatched')) ? 'bg-purple-100 border-purple-500 ring-2 ring-purple-400' : 'bg-purple-50 border-purple-200 hover:bg-purple-100' }}">
            <div class="text-2xl font-bold text-purple-700">{{ $dispatchedOrders }}</div>
            <div class="text-xs font-semibold text-purple-800 uppercase tracking-wider mt-1">Dispatched</div>
        </div>
        <div wire:click="$set('status_filter', 'completed')" class="cursor-pointer p-4 rounded-lg transition-all duration-200 shadow-sm border {{ ($status_filter === 'completed' || (isset($statusFilter) && $statusFilter === 'completed')) ? 'bg-emerald-100 border-emerald-500 ring-2 ring-emerald-400' : 'bg-emerald-50 border-emerald-200 hover:bg-emerald-100' }}">
            <div class="text-2xl font-bold text-emerald-700">{{ $completedOrders }}</div>
            <div class="text-xs font-semibold text-emerald-800 uppercase tracking-wider mt-1">Completed</div>
        </div>
    </div>

    <!-- Today's Actions Breakdown Card -->
    @if(isset($todayBreakdown))
    <div class="mb-6 bg-white rounded-2xl shadow-sm border border-purple-100 overflow-hidden">
        <div class="bg-gradient-to-r from-[#1E093B] to-purple-900 px-6 py-4 flex items-center justify-between text-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-purple-700/50 flex items-center justify-center text-xl">
                    ⚡
                </div>
                <div>
                    <h3 class="font-extrabold text-base tracking-wide text-white">Today's Breakdown & Live Actions</h3>
                    <p class="text-xs text-purple-200">Real-time summary of today's customer orders, payments, updates & activity</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-purple-800/80 text-purple-200 text-xs font-bold rounded-full border border-purple-600/50 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                LIVE TODAY ({{ now()->format('d M Y') }})
            </span>
        </div>

        <!-- Today Summary Stat Cards -->
        <div class="p-5 grid grid-cols-2 md:grid-cols-4 gap-4 bg-purple-50/50 border-b border-purple-100">
            <!-- Today Orders -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-emerald-100">
                <div class="flex items-center justify-between text-xs text-gray-500 font-medium mb-1">
                    <span>🛍️ Orders Today</span>
                    <span class="text-emerald-600 font-bold">₹{{ number_format($todayBreakdown['orders_revenue'], 2) }}</span>
                </div>
                <div class="text-2xl font-extrabold text-gray-900">
                    {{ number_format($todayBreakdown['orders_count']) }} <span class="text-xs font-normal text-gray-500">Orders</span>
                </div>
            </div>

            <!-- Today Verified Payments -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-blue-100">
                <div class="flex items-center justify-between text-xs text-gray-500 font-medium mb-1">
                    <span>💳 Paid & Verified</span>
                    <span class="text-blue-600 font-bold">₹{{ number_format($todayBreakdown['payments_amount'], 2) }}</span>
                </div>
                <div class="text-2xl font-extrabold text-gray-900">
                    {{ number_format($todayBreakdown['payments_count']) }} <span class="text-xs font-normal text-gray-500">Verified</span>
                </div>
            </div>

            <!-- Today New Registrations -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-indigo-100">
                <div class="flex items-center justify-between text-xs text-gray-500 font-medium mb-1">
                    <span>👤 New Customers</span>
                    <span class="text-indigo-600 font-bold">Today</span>
                </div>
                <div class="text-2xl font-extrabold text-gray-900">
                    {{ number_format($todayBreakdown['users_count']) }} <span class="text-xs font-normal text-gray-500">Registered</span>
                </div>
            </div>

            <!-- Today GST Bills -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-purple-100">
                <div class="flex items-center justify-between text-xs text-gray-500 font-medium mb-1">
                    <span>🧾 GST Bills</span>
                    <span class="text-purple-600 font-bold">₹{{ number_format($todayBreakdown['gst_bills_amount'], 2) }}</span>
                </div>
                <div class="text-2xl font-extrabold text-gray-900">
                    {{ number_format($todayBreakdown['gst_bills_count']) }} <span class="text-xs font-normal text-gray-500">Generated</span>
                </div>
            </div>
        </div>

        <!-- Today Action Timeline Feed -->
        <div class="p-5" x-data="{ activeTab: 'all' }">
            <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                <h4 class="font-bold text-gray-800 text-sm uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-list-ul text-purple-600"></i> Today's Live Actions Stream
                </h4>
                
                <!-- Quick Filter Tabs -->
                <div class="flex items-center gap-1 bg-gray-100 p-1 rounded-lg text-xs font-medium">
                    <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-white shadow text-purple-700 font-bold' : 'text-gray-600 hover:text-gray-900'" class="px-3 py-1 rounded-md transition-all">
                        All ({{ $todayBreakdown['timeline']->count() }})
                    </button>
                    <button @click="activeTab = 'order_created'" :class="activeTab === 'order_created' ? 'bg-white shadow text-purple-700 font-bold' : 'text-gray-600 hover:text-gray-900'" class="px-3 py-1 rounded-md transition-all">
                        Orders ({{ $todayBreakdown['orders_count'] }})
                    </button>
                    <button @click="activeTab = 'order_log'" :class="activeTab === 'order_log' ? 'bg-white shadow text-purple-700 font-bold' : 'text-gray-600 hover:text-gray-900'" class="px-3 py-1 rounded-md transition-all">
                        Status Updates
                    </button>
                    <button @click="activeTab = 'payment'" :class="activeTab === 'payment' ? 'bg-white shadow text-purple-700 font-bold' : 'text-gray-600 hover:text-gray-900'" class="px-3 py-1 rounded-md transition-all">
                        Payments ({{ $todayBreakdown['payments_count'] }})
                    </button>
                    <button @click="activeTab = 'user_registered'" :class="activeTab === 'user_registered' ? 'bg-white shadow text-purple-700 font-bold' : 'text-gray-600 hover:text-gray-900'" class="px-3 py-1 rounded-md transition-all">
                        Registrations
                    </button>
                </div>
            </div>

            @if($todayBreakdown['timeline']->count() > 0)
                <div class="space-y-3 max-h-[350px] overflow-y-auto pr-1">
                    @foreach($todayBreakdown['timeline'] as $action)
                        <div x-show="activeTab === 'all' || activeTab === '{{ $action['type'] }}'" class="p-3 rounded-xl border border-gray-100 hover:border-purple-200 bg-gray-50/50 hover:bg-white transition-all shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-white shadow-sm border border-gray-200 flex items-center justify-center text-xs flex-shrink-0 mt-0.5">
                                    <i class="{{ $action['icon'] }}"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-md border {{ $action['badge_color'] }}">
                                            {{ $action['badge'] }}
                                        </span>
                                        <span class="text-xs font-semibold text-gray-900">
                                            {{ $action['title'] }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $action['subtitle'] }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between sm:justify-end gap-3 flex-shrink-0 border-t sm:border-t-0 pt-2 sm:pt-0 border-gray-100">
                                <div class="text-right">
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded {{ $action['status_color'] }}">
                                        {{ $action['status_badge'] }}
                                    </span>
                                    <div class="text-[11px] text-gray-400 font-mono mt-0.5">
                                        <i class="far fa-clock text-[10px] mr-0.5"></i> {{ $action['time'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center mx-auto text-lg mb-2">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <p class="text-xs font-semibold text-gray-700">No actions recorded today yet</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">New orders, status changes and payment verifications will stream live here</p>
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Order ID, Customer, Phone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                <select wire:model.live="selected_year" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Years</option>
                    @php $yearsList = $available_years ?? $availableYears ?? []; @endphp
                    @foreach($yearsList as $yr)
                        <option value="{{ $yr }}" wire:key="year-opt-{{ $yr }}">{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select wire:model.live="status_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="dispatched">Dispatched</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment</label>
                <select wire:model.live="payment_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Payments</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input wire:model.live="date_from" type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input wire:model.live="date_to" type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Type</label>
                <select wire:model.live="delivery_type_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Orders</option>
                    <option value="none">None / Unassigned</option>
                    <option value="takeaway">Takeaway</option>
                    <option value="delivery">Delivery (Transport)</option>
                </select>
            </div>
        </div>
        <div class="mt-4 flex items-center justify-between">
            <button type="button" wire:click="clearFilters" class="text-gray-600 hover:text-gray-800 text-sm font-semibold flex items-center gap-1">
                Clear Filters
            </button>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 text-xs sm:text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order ID</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer Info</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Delivery Details</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Receive Amount</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Payment</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Coupon</th>
                    <th class="px-2 py-1.5 text-left text-xs font-semibold text-amber-700 uppercase tracking-wider">🎡 Spin Prize</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50" wire:key="order-row-{{ $order->id }}">
                    <td class="px-2 py-1.5 whitespace-nowrap font-bold text-xs">
                        <button wire:click="openEditModal({{ $order->id }})" class="text-blue-600 hover:text-blue-800 font-bold hover:underline" title="Click to Edit Order details">
                            #{{ $order->id }}
                        </button>
                    </td>
                    <td class="px-2 py-1.5 whitespace-nowrap">
                        <div class="flex space-x-1 items-center">
                            <button wire:click="openEditModal({{ $order->id }})" class="text-blue-600 hover:text-blue-900 bg-blue-50 p-1 rounded border border-blue-200 flex items-center justify-center" title="Edit & View Order details">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <a href="{{ route('admin.orders.details', $order->id) }}" class="text-gray-600 hover:text-gray-900 bg-gray-50 p-1 rounded border border-gray-200 flex items-center justify-center" title="View details">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            <a href="{{ route('admin.orders.download_invoice_pdf', $order->id) }}" class="text-purple-600 hover:text-purple-900 bg-purple-50 p-1 rounded border border-purple-200 flex items-center justify-center" title="Download Invoice PDF">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                </svg>
                            </a>
                            <a href="{{ route('admin.gst-bills.create', ['order_id' => $order->id]) }}" class="text-teal-600 hover:text-teal-900 bg-teal-50 p-1 rounded border border-teal-200 flex items-center justify-center" title="Generate GST Tax Bill for this Order">
                                <i class="fas fa-file-invoice-dollar text-xs"></i>
                            </a>
                            <button type="button" wire:click="confirmDeleteOrder({{ $order->id }})" class="text-red-600 hover:text-red-900 bg-red-50 p-1 rounded border border-red-200 flex items-center justify-center" title="Delete Order">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                    <td class="px-2 py-1.5 whitespace-normal max-w-[150px] leading-tight text-xs">
                        <div class="font-semibold text-gray-900">{{ $order->customer_name }}</div>
                        <div class="text-[11px] text-gray-600">{{ $order->customer_mobile }}</div>
                        @if($order->customer_email)
                            <div class="text-[10px] text-gray-400 truncate max-w-[140px]">{{ $order->customer_email }}</div>
                        @endif
                    </td>
                    <td class="px-2 py-1.5 whitespace-normal max-w-[180px] leading-tight text-xs">
                        <div class="text-gray-900 font-medium">{{ $order->customer_city }}, {{ $order->customer_state }}</div>
                        <div class="text-[10px] text-gray-600">Del: {{ $order->delivery_point }} ({{ $order->pin_code }})</div>
                        @if($order->delivery_type === 'takeaway')
                            <span class="inline-block bg-orange-100 text-orange-800 text-[10px] px-1.5 py-0.5 rounded font-bold mt-1">Takeaway</span>
                        @elseif($order->delivery_type === 'delivery')
                            <span class="inline-block bg-green-100 text-green-800 text-[10px] px-1.5 py-0.5 rounded font-bold mt-1">Delivery</span>
                            @if($order->transport_provider || $order->transport_details)
                                <div class="text-[10px] text-purple-700 font-semibold mt-0.5" title="Transport Details">
                                    Tr: {{ $order->transport_provider ?: '-' }} ({{ $order->transport_details ?: '-' }})
                                </div>
                            @endif
                        @endif
                    </td>
                    <td class="px-2 py-1.5 whitespace-nowrap font-semibold text-gray-900 text-xs">
                        ₹{{ number_format($order->total, 2) }}
                    </td>
                    <td class="px-2 py-1.5 whitespace-nowrap">
                        @if(in_array($order->status, ['pending','confirmed','dispatched','completed']))
                            <div class="flex items-center space-x-1 min-w-[110px]">
                                @if(isset($editingReceiveAmountId) && $editingReceiveAmountId === $order->id)
                                    <form wire:submit.prevent="saveReceiveAmount({{ $order->id }})" class="flex items-center">
                                        <input type="number" step="0.01" wire:model.defer="receiveAmountInput" class="w-14 px-1 py-0.5 border border-gray-300 rounded text-[11px]" />
                                        <button type="submit" class="ml-1 px-1 bg-green-500 text-white text-[9px] rounded font-bold">Save</button>
                                        <button type="button" wire:click="cancelEditReceiveAmount" class="ml-0.5 px-1 bg-gray-400 text-white text-[9px] rounded font-bold">X</button>
                                    </form>
                                @else
                                    <span class="w-12 text-right text-xs">
                                        {{ number_format(($order->receive_amount !== null ? $order->receive_amount : (in_array($order->status, ['confirmed','dispatched','completed']) ? $order->total : 0)), 2) }}
                                    </span>
                                    <button wire:click="editReceiveAmount({{ $order->id }}, {{ $order->receive_amount ?? 0 }})" class="px-1 py-0.5 bg-yellow-500 text-white text-[9px] rounded hover:bg-yellow-600 transition-colors font-semibold">Edit</button>
                                @endif
                            </div>
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td class="px-2 py-1.5 whitespace-nowrap">
                        <select wire:change="updateOrderStatus({{ $order->id }}, $event.target.value)" 
                            wire:key="status-select-{{ $order->id }}-{{ $order->status }}"
                            title="Quick Change Status"
                            class="text-[11px] font-bold rounded-full px-2 py-0.5 border cursor-pointer focus:outline-none focus:ring-2 focus:ring-purple-500 shadow-sm
                            @if($order->status === 'pending') bg-yellow-100 text-yellow-800 border-yellow-300
                            @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800 border-blue-300
                            @elseif($order->status === 'dispatched') bg-purple-100 text-purple-800 border-purple-300
                            @elseif($order->status === 'completed') bg-green-100 text-green-800 border-green-300
                            @else bg-red-100 text-red-800 border-red-300
                            @endif">
                            @if(strtolower($order->status) === 'pending')
                                <option value="pending" selected>Pending</option>
                            @endif
                            <option value="confirmed" @selected(strtolower($order->status) === 'confirmed')>Confirmed</option>
                            <option value="dispatched" @selected(strtolower($order->status) === 'dispatched')>Dispatched</option>
                            <option value="completed" @selected(strtolower($order->status) === 'completed')>Completed</option>
                            <option value="cancelled" @selected(strtolower($order->status) === 'cancelled')>Cancelled</option>
                        </select>
                    </td>

                    <td class="px-2 py-1.5 whitespace-nowrap">
                        <span class="inline-flex px-1.5 py-0.5 text-[10px] font-semibold rounded-full
                            @if($order->payment_status === 'paid') bg-green-100 text-green-800
                            @elseif($order->payment_status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td class="px-2 py-1.5 whitespace-nowrap text-xs text-gray-500">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-2 py-1.5 whitespace-nowrap text-xs text-gray-900">{{ $order->coupon_code ?: '-' }}</td>
                    <td class="px-2 py-1.5 whitespace-nowrap text-xs">
                        @if($order->lucky_spin_prize)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ str_contains(strtolower($order->lucky_spin_prize), 'better luck') ? 'bg-gray-100 text-gray-600 border border-gray-200' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">
                                🎡 {{ $order->lucky_spin_prize }}
                            </span>
                            @if($order->lucky_spin_discount > 0)
                                <div class="text-[10px] text-emerald-600 font-bold mt-0.5">-₹{{ number_format($order->lucky_spin_discount, 2) }}</div>
                            @endif
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="px-2 py-1.5 text-center text-gray-500">No orders found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6 border-t border-gray-200 pt-4">
        {{ $orders->links() }}
    </div>

    <!-- Edit Order Modal (Single Window Split View) -->
    @if($showEditModal && $editingOrder)
    <div class="fixed inset-0 bg-black bg-opacity-60 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4" id="editModal" wire:click.self="closeEditModal">
        <div class="relative bg-white rounded-2xl shadow-2xl border border-gray-100 max-w-5xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <!-- Modal Header -->
            <div class="px-6 py-4 text-white flex items-center justify-between bg-[#1E093B] flex-shrink-0">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">📝</span>
                    <div>
                        <h3 class="text-lg font-bold">Edit Order #{{ $editingOrderId }}</h3>
                        <p class="text-xs text-gray-300">Customer: {{ $editCustomerName }} • Created: {{ $editingOrder->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <button wire:click="closeEditModal" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Content - Split View -->
            <div class="flex-1 overflow-y-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Section (2/3 width) - All Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Customer & Delivery Info Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Customer details (Editable) -->
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 space-y-3">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 pb-1 border-b border-gray-200 flex items-center gap-1.5">
                                👤 Customer Information
                            </h4>
                            <div class="space-y-2 text-xs">
                                <div>
                                    <label class="block text-gray-500 font-medium mb-0.5">Name</label>
                                    <input type="text" wire:model="editCustomerName" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" />
                                    @error('editCustomerName') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-gray-500 font-medium mb-0.5">Mobile</label>
                                    <input type="text" wire:model="editCustomerMobile" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" />
                                    @error('editCustomerMobile') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-gray-500 font-medium mb-0.5">Email</label>
                                    <input type="email" wire:model="editCustomerEmail" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" />
                                    @error('editCustomerEmail') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                                @if($editingOrder->verify_code)
                                    <div class="pt-1"><span class="font-medium text-gray-500">Verification Code:</span> <span class="bg-yellow-100 text-yellow-800 px-1.5 py-0.5 rounded font-mono font-bold">{{ $editingOrder->verify_code }}</span></div>
                                @endif
                            </div>
                        </div>

                        <!-- Delivery Point details (Editable) -->
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 space-y-3">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 pb-1 border-b border-gray-200 flex items-center gap-1.5">
                                📍 Delivery Details
                            </h4>
                            <div class="space-y-2 text-xs">
                                <div>
                                    <label class="block text-gray-500 font-medium mb-0.5">Delivery Point</label>
                                    <input type="text" wire:model="editDeliveryPoint" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" />
                                    @error('editDeliveryPoint') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-gray-500 font-medium mb-0.5">City / Town</label>
                                    <input type="text" wire:model="editCustomerCity" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" />
                                    @error('editCustomerCity') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-gray-500 font-medium mb-0.5">District</label>
                                        <input type="text" wire:model="editCustomerDistrict" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" />
                                        @error('editCustomerDistrict') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-500 font-medium mb-0.5">State</label>
                                        <input type="text" wire:model="editCustomerState" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" />
                                        @error('editCustomerState') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-gray-500 font-medium mb-0.5">Pin Code</label>
                                    <input type="text" wire:model="editPinCode" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" />
                                    @error('editPinCode') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                                <div class="mt-2 pt-2 border-t border-gray-200">
                                    <label class="block text-gray-500 font-medium mb-0.5">Delivery Type</label>
                                    <select wire:model.live="editDeliveryType" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none bg-white">
                                        <option value="none">None</option>
                                        <option value="takeaway">Takeaway</option>
                                        <option value="delivery">Delivery</option>
                                    </select>
                                    @error('editDeliveryType') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                @if($editDeliveryType === 'delivery')
                                <div class="grid grid-cols-2 gap-2 mt-2 pt-2 border-t border-gray-100">
                                    <div>
                                        <label class="block text-gray-500 font-medium mb-0.5">Transport Provider</label>
                                        <input type="text" wire:model="editTransportProvider" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" placeholder="Lorry, Courier, etc." />
                                        @error('editTransportProvider') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-500 font-medium mb-0.5">Transport Details</label>
                                        <input type="text" wire:model="editTransportDetails" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none" placeholder="LR No., Vehicle No., etc." />
                                        @error('editTransportDetails') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Lucky Spin Reward Banner (if applicable) -->
                    @if($editingOrder->lucky_spin_prize)
                    <div class="p-3 bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-300 rounded-xl flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <span class="text-2xl">🎡</span>
                            <div>
                                <div class="text-[10px] uppercase font-bold text-amber-800 tracking-wider">Lucky Wheel Reward (Order &gt; ₹5,000)</div>
                                <div class="text-xs font-extrabold text-gray-900">{{ $editingOrder->lucky_spin_prize }}</div>
                            </div>
                        </div>
                        @if($editingOrder->lucky_spin_discount > 0)
                            <span class="bg-emerald-100 text-emerald-800 border border-emerald-300 font-bold px-2.5 py-1 rounded-lg text-xs">
                                5% Spin Discount (-₹{{ number_format($editingOrder->lucky_spin_discount, 2) }})
                            </span>
                        @elseif(!str_contains(strtolower($editingOrder->lucky_spin_prize), 'better luck'))
                            <span class="bg-amber-200 text-amber-900 border border-amber-400 font-bold px-2.5 py-1 rounded-lg text-xs">
                                🎁 Free Gift Included
                            </span>
                        @else
                            <span class="bg-gray-100 text-gray-600 px-2.5 py-1 rounded-lg text-xs">
                                Better Luck Next Time
                            </span>
                        @endif
                    </div>
                    @endif

                    <!-- Ordered Items List (Editable Quantities) -->
                    <div class="border border-gray-100 rounded-xl overflow-visible">
                        @php 
                            $currentModalItems = $this->editItems ?: ($editItems ?? []); 
                            $currentSnoMap = $catalogSnoMap ?? [];
                        @endphp
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">📦 Order Items (Edit Qty directly)</h4>
                            <span class="text-xs bg-gray-200 text-gray-700 px-2 py-0.5 rounded-full font-semibold">
                                {{ (is_array($currentModalItems) || $currentModalItems instanceof \Countable) ? count($currentModalItems) : 0 }} items
                            </span>
                        </div>
                        
                        <!-- Modal Notifications for Add/Remove Item -->
                        @if (!empty($modalMessage))
                            @if ($modalMessageType === 'success')
                                <div class="px-4 py-2 bg-green-50 border-b border-green-200 text-green-700 text-xs font-semibold flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ $modalMessage }}
                                </div>
                            @else
                                <div class="px-4 py-2 bg-red-50 border-b border-red-200 text-red-700 text-xs font-semibold flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                    {{ $modalMessage }}
                                </div>
                            @endif
                        @endif

                        <div class="overflow-x-auto max-h-56 overflow-y-auto">
                            <table class="min-w-full divide-y divide-gray-100 text-xs">
                                <thead class="bg-gray-50 text-gray-500 font-medium">
                                    <tr>
                                        <th class="px-4 py-2 text-left" style="width: 60px;">S.No.</th>
                                        <th class="px-4 py-2 text-left">Item Name</th>
                                        <th class="px-4 py-2 text-center" style="width: 120px;">Qty</th>
                                        <th class="px-4 py-2 text-right">Price</th>
                                        <th class="px-4 py-2 text-right">Total</th>
                                        <th class="px-4 py-2 text-center" style="width: 50px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100 text-gray-700">
                                    @foreach($currentModalItems as $index => $item)
                                    @php
                                        $productId = $item['product_id'] ?? null;
                                        $pName = (string)($item['product_name'] ?? '');
                                        $isCombo = !empty($item['is_combo']) || ($productId >= 999000 && $productId <= 999999) || str_contains(strtoupper($pName), 'COMBO');
                                        $catalogSno = $isCombo ? 'COMBO' : ($currentSnoMap[$productId] ?? ($productId ?? '-'));
                                        $isGift = !empty($item['is_lucky_spin_gift']);
                                        $itemPrice = $isGift ? 0 : (float)($item['rate'] ?? $item['price'] ?? 0);
                                        if ($isCombo) {
                                            $pNameUpper = strtoupper($pName);
                                            if ($itemPrice <= 0 || ($itemPrice > 10000 && str_contains($pNameUpper, '3K'))) {
                                                if (str_contains($pNameUpper, '3K')) $itemPrice = 3000;
                                                elseif (str_contains($pNameUpper, '5K')) $itemPrice = 5000;
                                                elseif (str_contains($pNameUpper, '8K')) $itemPrice = 8000;
                                                elseif (str_contains($pNameUpper, '10K')) $itemPrice = 10000;
                                            }
                                        }
                                        $itemQty = (int)($item['quantity'] ?? 0);
                                    @endphp
                                    <tr wire:key="edit-order-item-{{ $productId }}-{{ $index }}" class="{{ $isGift ? 'bg-amber-50/40' : ($isCombo ? 'bg-amber-50/20' : '') }}">
                                        <td class="px-4 py-2 text-left font-bold {{ $isCombo ? 'text-amber-800' : 'text-gray-500 font-medium' }}">{{ $catalogSno }}</td>
                                        <td class="px-4 py-2 font-medium text-gray-900">
                                            {!! html_entity_decode($item['product_name'] ?? '-') !!}
                                            @if($isGift)
                                                <span class="ml-1.5 px-1.5 py-0.5 bg-amber-200 text-amber-900 text-[10px] font-bold rounded-full border border-amber-300">
                                                    🎁 Lucky Spin Gift
                                                </span>
                                            @elseif($isCombo)
                                                <span class="ml-1.5 px-1.5 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-full border border-amber-300">
                                                    COMBO
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <div class="inline-flex items-center justify-center border border-gray-300 rounded bg-white shadow-sm overflow-hidden">
                                                <button type="button" wire:click="decreaseQty({{ $index }})" class="w-6 h-6 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs flex items-center justify-center transition-colors">-</button>
                                                <input type="number" min="1" wire:model.live.debounce.300ms="editItems.{{ $index }}.quantity" class="w-12 px-1 py-0.5 border-0 text-center font-bold text-xs focus:ring-0 focus:outline-none" />
                                                <button type="button" wire:click="increaseQty({{ $index }})" class="w-6 h-6 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs flex items-center justify-center transition-colors">+</button>
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 text-right">
                                            @if($isGift)
                                                <span class="text-amber-700 font-bold text-[11px]">FREE (₹0.00)</span>
                                            @else
                                                ₹{{ number_format($itemPrice, 2) }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-right font-semibold text-gray-900">
                                            @if($isGift)
                                                <span class="text-amber-700 font-bold text-[11px]">₹0.00</span>
                                            @else
                                                ₹{{ number_format($itemPrice * $itemQty, 2) }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <button type="button" wire:click="removeItem({{ $index }})" class="text-red-500 hover:text-red-700 p-1 transition-colors" title="Remove Item">
                                                <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Add Item Input UI Form Section -->
                        <div class="bg-purple-50/50 p-4 border-t border-b border-gray-100 overflow-visible relative">
                            <h5 class="text-xs font-bold uppercase tracking-wider text-purple-700 mb-2 flex items-center gap-1">
                                ➕ Add Product to Order
                            </h5>
                            
                            @if (!empty($modalMessage) && $modalMessageType === 'error')
                                <div class="mb-2 px-2 py-1 bg-red-50 border border-red-200 text-red-700 text-[10px] font-semibold rounded">
                                    {{ $modalMessage }}
                                </div>
                            @endif
                            
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-end overflow-visible">
                                <div class="relative sm:col-span-2 overflow-visible" id="productSearchContainer">
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-0.5">Product Search (Name or ID)</label>
                                    <div class="relative">
                                        <input type="text" 
                                            wire:model.live.debounce.250ms="newItemSearch" 
                                            wire:focus="fetchSearchResults" 
                                            wire:keydown.enter.prevent="addNewItem"
                                            wire:keydown.escape="closeSearchDropdown"
                                            placeholder="Type name or code to search..." 
                                            class="w-full px-2.5 py-1.5 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-purple-500 focus:outline-none bg-white pr-6" />
                                        @if(!empty($newItemSearch) || $showSearchDropdown)
                                            <button type="button" wire:click="closeSearchDropdown" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs font-bold" title="Close search">✕</button>
                                        @endif
                                    </div>
                                    
                                    @if($showSearchDropdown && !empty($searchItemsList))
                                        <div class="absolute z-50 left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-xl max-h-52 overflow-y-auto divide-y divide-gray-100">
                                            @foreach($searchItemsList as $stockItem)
                                                @php
                                                    $sno = $currentSnoMap[$stockItem['id']] ?? $stockItem['id'];
                                                @endphp
                                                <button type="button" 
                                                    wire:click="selectNewItem({{ $stockItem['id'] }})" 
                                                    class="w-full text-left px-3 py-2 text-xs hover:bg-purple-100 hover:text-purple-800 transition-colors flex justify-between items-center">
                                                    <div>
                                                        <span class="text-[10px] bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded font-mono font-bold mr-1.5">#{{ $sno }}</span>
                                                        <span class="font-medium text-gray-800">{{ $stockItem['item_name'] }}</span>
                                                    </div>
                                                    <span class="text-purple-600 font-bold ml-2 shrink-0">₹{{ number_format($stockItem['price'], 2) }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="w-full">
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-0.5">Qty</label>
                                    <input type="number" min="1" wire:model="newItemQty" wire:keydown.enter.prevent="addNewItem" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded text-center font-bold focus:ring-1 focus:ring-purple-500 focus:outline-none bg-white" />
                                </div>
                                
                                <div>
                                    <button type="button" wire:click="addNewItem" wire:loading.attr="disabled" wire:target="addNewItem" class="w-full bg-purple-600 hover:bg-purple-700 disabled:opacity-50 text-white font-bold text-xs py-1.5 rounded transition-colors flex items-center justify-center gap-1.5 shadow-sm">
                                        <span wire:loading.remove wire:target="addNewItem">➕ Add</span>
                                        <span wire:loading wire:target="addNewItem">Adding...</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Real-time Order Calculations Breakdown -->
                        @php
                            $calculatedTotals = $this->recalculateTotals();
                        @endphp
                        <div class="bg-gray-50 p-4 border-t border-gray-100 text-xs space-y-1.5">
                            <div class="flex justify-between text-gray-700">
                                <span>Sub Total:</span>
                                <span class="font-medium">₹{{ number_format($calculatedTotals['subtotal'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-red-600">
                                <span>Discount 70%:</span>
                                <span class="font-medium">-₹{{ number_format($calculatedTotals['discount_70_percent'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>After Discount:</span>
                                <span class="font-medium">₹{{ number_format($calculatedTotals['amount_after_70_discount'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-red-600">
                                <span>Spl Discount 15%:</span>
                                <span class="font-medium">-₹{{ number_format($calculatedTotals['special_discount_15_percent'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>After Spl Discount:</span>
                                <span class="font-medium">₹{{ number_format($calculatedTotals['amount_after_15_discount'], 2) }}</span>
                            </div>
                            @if($calculatedTotals['coupon_discount'] > 0 || !empty($editingOrder->coupon_code))
                            <div class="flex justify-between text-green-600">
                                <span>Coupon Discount @if(!empty($editingOrder->coupon_code))({{ $editingOrder->coupon_code }})@endif:</span>
                                <span class="font-medium">-₹{{ number_format($calculatedTotals['coupon_discount'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>After Coupon Discount:</span>
                                <span class="font-medium">₹{{ number_format($calculatedTotals['amount_after_coupon'], 2) }}</span>
                            </div>
                            @endif
                            @if(isset($calculatedTotals['lucky_spin_discount']) && $calculatedTotals['lucky_spin_discount'] > 0)
                            <div class="flex justify-between text-emerald-600 font-medium">
                                <span>🎡 Lucky Spin Disc (5%):</span>
                                <span>-₹{{ number_format($calculatedTotals['lucky_spin_discount'], 2) }}</span>
                            </div>
                            @endif
                            @if($calculatedTotals['combo_subtotal'] > 0)
                            <div class="flex justify-between text-purple-700 font-medium">
                                <span>Net Rate Items:</span>
                                <span>₹{{ number_format($calculatedTotals['combo_subtotal'], 2) }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between text-gray-900 font-bold border-t border-gray-200 pt-1">
                                <span>Total Amount:</span>
                                <span>₹{{ number_format($calculatedTotals['total_amount'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-orange-600 font-medium">
                                <span>Add Package 5%:</span>
                                <span>+₹{{ number_format($calculatedTotals['packing_charge_5_percent'], 2) }}</span>
                            </div>
                            @if($calculatedTotals['gst_amount'] > 0)
                            <div class="flex justify-between text-blue-600 font-medium">
                                <span>GST (18%):</span>
                                <span>+₹{{ number_format($calculatedTotals['gst_amount'], 2) }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between text-sm font-extrabold text-gray-900 border-t border-gray-200 pt-1.5 mt-1">
                                <span>Net Payable Amount:</span>
                                <span class="text-orange-600 text-base">₹{{ number_format($calculatedTotals['total'], 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Section (1/3 width) - Edit Form Controls -->
                <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100 flex flex-col justify-between">
                    <form wire:submit="saveOrder" class="space-y-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 pb-2 border-b border-gray-200 flex items-center gap-1.5">
                            ⚙️ Update Order Info
                        </h4>

                        <div>
                            <label for="editStatus" class="block text-xs font-semibold text-gray-600 mb-1">Order Status</label>
                            <select id="editStatus" wire:model.live="editStatus" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white">
                                @if(strtolower($initialStatus ?? ($editingOrder->status ?? '')) === 'pending')
                                    <option value="pending">Pending</option>
                                @endif
                                <option value="confirmed">Confirmed</option>
                                <option value="dispatched">Dispatched</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            @error('editStatus') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="editPaymentStatus" class="block text-xs font-semibold text-gray-600 mb-1">Payment Status</label>
                            <select id="editPaymentStatus" wire:model.live="editPaymentStatus" 
                                x-on:change="if ($event.target.value === 'paid' && !$wire.editPaidAt) {
                                    const d = new Date();
                                    const pad = n => String(n).padStart(2, '0');
                                    $wire.set('editPaidAt', d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes()));
                                }"
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white">
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="failed">Failed</option>
                            </select>
                            @error('editPaymentStatus') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        @if($editPaymentStatus === 'paid')
                        <div class="bg-purple-50/70 border border-purple-200 rounded-lg p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <label for="editPaidAt" class="block text-xs font-bold text-purple-900 flex items-center gap-1.5">
                                    <span>🕒 Payment Date & Time</span>
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        ⚡ Auto-fetched
                                    </span>
                                </label>
                                <button type="button" wire:click="setPaymentTimeToNow" title="Refresh to current time" class="text-[11px] font-semibold text-purple-700 hover:text-purple-900 flex items-center gap-1 hover:underline">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    Set to Now
                                </button>
                            </div>
                            <input type="datetime-local" id="editPaidAt" wire:model.live="editPaidAt" class="w-full px-3 py-2 text-sm border border-purple-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white shadow-sm font-medium text-gray-800" />
                            @if(!empty($editPaidAt))
                            <div class="text-[11px] text-purple-800 font-semibold flex items-center gap-1.5 pt-0.5">
                                <span class="text-gray-500 font-medium">Recorded Time:</span>
                                <span class="bg-white px-2 py-0.5 rounded border border-purple-200 text-purple-900 shadow-xs font-bold">
                                    📅 {{ \Carbon\Carbon::parse($editPaidAt)->format('d M Y, h:i A') }}
                                </span>
                            </div>
                            @endif
                            @error('editPaidAt') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        @endif

                        <div>
                            <label for="editReceiveAmount" class="block text-xs font-semibold text-gray-600 mb-1">Receive Amount (₹)</label>
                            <input type="number" step="0.01" id="editReceiveAmount" wire:model="editReceiveAmount" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white" placeholder="0.00" />
                            @error('editReceiveAmount') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center pt-1 pb-2">
                            <input type="checkbox" id="editHasGst" wire:model.live="editHasGst" class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded" />
                            <label for="editHasGst" class="ml-2 block text-xs font-bold text-gray-700">Add 18% GST (Admin only)</label>
                        </div>
                        
                        <div>
                            <label for="editNotes" class="block text-xs font-semibold text-gray-600 mb-1">Internal Notes</label>
                            <textarea id="editNotes" wire:model="editNotes" rows="3" placeholder="Add custom comments..." class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white"></textarea>
                            @error('editNotes') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="flex flex-col gap-2 pt-2 border-t border-gray-200">
                            <button type="button" wire:click="saveOrder" wire:loading.attr="disabled" class="w-full bg-green-600 hover:bg-green-700 disabled:opacity-50 text-white px-4 py-2.5 rounded-lg font-bold text-sm transition-colors flex items-center justify-center gap-1.5 shadow-md">
                                <svg wire:loading.remove wire:target="saveOrder" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <svg wire:loading wire:target="saveOrder" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span wire:loading.remove wire:target="saveOrder">Save Changes</span>
                                <span wire:loading wire:target="saveOrder">Saving Changes...</span>
                            </button>
                            <button type="button" wire:click="closeEditModal" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg font-semibold text-sm transition-colors">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Confirm Delete Order Modal -->
    @if($confirmingOrderDeletion)
    <div class="fixed inset-0 bg-black bg-opacity-60 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4" id="deleteModal" wire:click.self="cancelDeleteOrder">
        <div class="relative bg-white rounded-2xl shadow-2xl border border-gray-100 max-w-md w-full p-6 text-center space-y-4">
            <div class="w-14 h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto text-2xl font-bold">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Delete Order #{{ $orderIdToDelete }}?</h3>
            <p class="text-xs text-gray-600">Are you sure you want to permanently delete this order? All associated order items and logs will be removed. This action cannot be undone.</p>
            <div class="flex gap-3 pt-2">
                <button type="button" wire:click="cancelDeleteOrder" class="w-1/2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold text-xs py-2.5 px-4 rounded-xl transition-colors">
                    Cancel
                </button>
                <button type="button" wire:click="deleteOrder" class="w-1/2 bg-red-600 hover:bg-red-700 text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-colors shadow-md">
                    Delete Order
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('livewire:init', () => {
    console.log('Livewire Orders component initialized');
    
    Livewire.on('download-csv', () => {
        // Redirect to the export route to trigger download
        window.location.href = '{{ route("admin.export.orders") }}';
    });
});
</script> 