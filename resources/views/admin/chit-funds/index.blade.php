@extends($layout ?? 'layouts.admin')

@section('title', 'Chit Funds Management')
@section('page-title', 'Chit Funds Management')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-4" style="background: linear-gradient(135deg, #1E093B 0%, #3B156C 50%, #B67121 100%);">
        <div>
            <div class="inline-flex items-center gap-2 bg-amber-400 text-gray-950 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider mb-2">
                <span>🪙 Savings Scheme Administration</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Chit Funds Management System</h2>
            <p class="text-xs sm:text-sm text-purple-200 mt-1">Real-time tracking of participants, 8-month installments, UPI payments, and festive offers.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button onclick="openManualPayModal()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow transition flex items-center gap-1.5">
                <i class="fas fa-plus-circle"></i>
                <span>Record Manual Payment</span>
            </button>
            <a href="{{ route('chitfunds.export', ['type' => 'participants', 'format' => 'csv']) }}" class="px-3.5 py-2 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-xl text-xs font-bold shadow transition flex items-center gap-1.5">
                <i class="fas fa-file-csv"></i>
                <span>Export CSV</span>
            </a>
            <a href="{{ route('chitfunds.export', ['type' => 'participants', 'format' => 'pdf']) }}" class="px-3.5 py-2 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-xl text-xs font-bold shadow transition flex items-center gap-1.5">
                <i class="fas fa-file-pdf text-red-300"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- SUBSECTION TABS NAVIGATION -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-2 overflow-x-auto">
        <div class="flex items-center gap-1 min-w-max text-xs font-bold">
            <button onclick="switchTab('overview')" id="tab-btn-overview" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? 'overview') === 'overview' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-chart-pie"></i>
                <span>1. Overview</span>
            </button>
            <button onclick="switchTab('schemes')" id="tab-btn-schemes" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? '') === 'schemes' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-layer-group"></i>
                <span>2. Scheme-wise</span>
            </button>
            <button onclick="switchTab('participants')" id="tab-btn-participants" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? '') === 'participants' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-users"></i>
                <span>3. All Participants ({{ $stats['total_participants'] }})</span>
            </button>
            <button onclick="switchTab('tracking')" id="tab-btn-tracking" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? '') === 'tracking' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-calendar-check"></i>
                <span>4. 8-Month Tracking</span>
            </button>
            <button onclick="switchTab('pending')" id="tab-btn-pending" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? '') === 'pending' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-exclamation-triangle text-amber-500"></i>
                <span>5. Pending Payments ({{ $installmentsPendingThisMonthCount ?? ($stats['pending_this_month_count'] ?? 0) }})</span>
            </button>
            <button onclick="switchTab('payment-details')" id="tab-btn-payment-details" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? '') === 'payment-details' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-receipt text-emerald-500"></i>
                <span>6. Payment Details</span>
                @if(($pendingVerificationCount ?? 0) > 0)
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black bg-amber-400 text-gray-950">{{ $pendingVerificationCount }}</span>
                @endif
            </button>
            <button onclick="switchTab('completed')" id="tab-btn-completed" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? '') === 'completed' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span>7. Completed ({{ $stats['completed_participants'] }})</span>
            </button>
            <button onclick="switchTab('offers')" id="tab-btn-offers" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? '') === 'offers' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-gift text-purple-500"></i>
                <span>8. Special Offers</span>
            </button>
            <button onclick="switchTab('reports')" id="tab-btn-reports" class="tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ ($tab ?? '') === 'reports' ? 'bg-[#1E093B] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-file-invoice"></i>
                <span>9. Reports & Analytics</span>
            </button>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 1: OVERVIEW DASHBOARD                               -->
    <!-- ======================================================== -->
    <div id="tab-content-overview" class="tab-content space-y-6 {{ ($tab ?? 'overview') === 'overview' ? '' : 'hidden' }}">
        <!-- 9 Real-Time KPI Cards Requested -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <!-- 1. Total Participants -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-purple-100">
                <div class="flex items-center justify-between text-xs text-gray-500 font-semibold mb-1">
                    <span>Total Participants</span>
                    <i class="fas fa-users text-purple-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-gray-900">{{ number_format($stats['total_participants']) }}</div>
                <div class="text-[11px] text-gray-500 mt-1">All enrolled accounts</div>
            </div>

            <!-- 2. Active Participants -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-emerald-100">
                <div class="flex items-center justify-between text-xs text-emerald-700 font-semibold mb-1">
                    <span>Active Participants</span>
                    <i class="fas fa-user-check text-emerald-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-emerald-700">{{ number_format($stats['active_participants']) }}</div>
                <div class="text-[11px] text-gray-500 mt-1">Currently saving</div>
            </div>

            <!-- 3. Completed Participants -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-blue-100">
                <div class="flex items-center justify-between text-xs text-blue-700 font-semibold mb-1">
                    <span>Completed Schemes</span>
                    <i class="fas fa-trophy text-blue-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-blue-700">{{ number_format($stats['completed_participants']) }}</div>
                <div class="text-[11px] text-gray-500 mt-1">8/8 installments finished</div>
            </div>

            <!-- 4. Total Amount Collected -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-emerald-200 bg-emerald-50/20">
                <div class="flex items-center justify-between text-xs text-emerald-800 font-semibold mb-1">
                    <span>Total Collected</span>
                    <i class="fas fa-wallet text-emerald-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-emerald-700">₹{{ number_format($stats['total_collected'], 2) }}</div>
                <div class="text-[11px] text-emerald-600 mt-1 font-semibold">Verified collections</div>
            </div>

            <!-- 5. Total Pending Amount -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-amber-200 bg-amber-50/20">
                <div class="flex items-center justify-between text-xs text-amber-800 font-semibold mb-1">
                    <span>Total Pending Amount</span>
                    <i class="fas fa-hourglass-half text-amber-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-amber-700">₹{{ number_format($stats['total_pending'], 2) }}</div>
                <div class="text-[11px] text-gray-500 mt-1">Future expected collection</div>
            </div>

            <!-- 6. Installments Received This Month -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-indigo-100">
                <div class="flex items-center justify-between text-xs text-indigo-700 font-semibold mb-1">
                    <span>Received This Month</span>
                    <i class="fas fa-calendar-day text-indigo-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-indigo-900">₹{{ number_format($stats['payments_this_month'], 2) }}</div>
                <div class="text-[11px] text-indigo-600 font-bold mt-1">{{ $stats['payments_this_month_count'] }} payment(s)</div>
            </div>

            <!-- 7. Installments Pending This Month -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-rose-100 bg-rose-50/20">
                <div class="flex items-center justify-between text-xs text-rose-700 font-semibold mb-1">
                    <span>Pending This Month</span>
                    <i class="fas fa-clock text-rose-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-rose-700">₹{{ number_format($stats['pending_this_month'], 2) }}</div>
                <div class="text-[11px] text-rose-600 font-bold mt-1">{{ $stats['pending_this_month_count'] }} participant(s) due</div>
            </div>

            <!-- 8. Total Bonus Liability -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-yellow-200">
                <div class="flex items-center justify-between text-xs text-amber-900 font-semibold mb-1">
                    <span>Total Bonus Commitment</span>
                    <i class="fas fa-coins text-yellow-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-amber-800">₹{{ number_format($stats['total_bonus_liability'], 2) }}</div>
                <div class="text-[11px] text-gray-500 mt-1">Bonus cracker rewards</div>
            </div>

            <!-- 9. Special Offers Claimed -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-purple-200 col-span-2 md:col-span-1">
                <div class="flex items-center justify-between text-xs text-purple-900 font-semibold mb-1">
                    <span>Free 30-Shot Offer</span>
                    <i class="fas fa-star text-purple-600 text-base"></i>
                </div>
                <div class="text-2xl font-black text-purple-800">{{ $stats['first_ten_claimed'] }} / 10</div>
                <div class="text-[11px] text-gray-500 mt-1">Remaining slots: <strong>{{ $stats['first_ten_remaining'] }}</strong></div>
            </div>
        </div>

        <!-- Recent Payments Activity Timeline -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-bolt text-amber-500"></i>
                    <span>Recent Installment Transactions</span>
                </h3>
                @if($recentPayments->isNotEmpty())
                    <button type="button" id="clearAllRecentBtn" onclick="askClearAllPayments()"
                        class="px-3.5 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5 shadow-sm">
                        <i class="fas fa-trash-alt"></i>
                        <span>Clear All</span>
                    </button>
                @endif
            </div>

            <div id="recentTransactionsBody">
                @if($recentPayments->isEmpty())
                    <p class="text-xs text-gray-500 text-center py-6">No recent transactions recorded.</p>
                @else
                    <div class="divide-y divide-gray-100 text-xs">
                        @foreach($recentPayments as $rp)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">₹</div>
                                <div>
                                    <span class="font-bold text-gray-900">{{ $rp->participant->customer_name ?? 'N/A' }}</span>
                                    <span class="text-gray-500">({{ $rp->participant->customer_phone ?? 'N/A' }})</span>
                                    <div class="text-[11px] text-gray-500">Month {{ $rp->installment_number }} • UTR: {{ $rp->transaction_id }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-black text-gray-900 text-sm">₹{{ number_format($rp->amount, 2) }}</span>
                                <div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $rp->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $rp->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 2: SCHEME-WISE MANAGEMENT                           -->
    <!-- ======================================================== -->
    <div id="tab-content-schemes" class="tab-content space-y-6 {{ ($tab ?? '') === 'schemes' ? '' : 'hidden' }}">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($schemes as $idx => $s)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <div>
                        <span class="text-[10px] bg-amber-100 text-amber-800 font-extrabold px-2 py-0.5 rounded">PLAN {{ $idx + 1 }}</span>
                        <h4 class="text-lg font-black text-gray-900 mt-1">{{ $s->name }}</h4>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-gray-500">Total Benefit</span>
                        <div class="text-xl font-black text-amber-700">₹{{ number_format($s->total_benefit, 0) }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 py-4 text-xs border-b border-gray-100">
                    <div>
                        <span class="text-gray-500">Total Enrolled:</span>
                        <div class="font-bold text-gray-900 text-sm">{{ $s->participants_count }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Active Saving:</span>
                        <div class="font-bold text-emerald-600 text-sm">{{ $s->active_count }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Total Collected:</span>
                        <div class="font-black text-emerald-700 text-sm">₹{{ number_format($s->total_collected, 0) }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Pending Collection:</span>
                        <div class="font-bold text-amber-700 text-sm">₹{{ number_format($s->total_pending, 0) }}</div>
                    </div>
                </div>

                <div class="pt-3 flex justify-between items-center text-xs">
                    <div>
                        <span class="text-emerald-700 font-bold">Paid This Month: {{ $s->paid_this_month_count }}</span> • 
                        <span class="text-rose-600 font-bold">Pending: {{ $s->pending_this_month_count }}</span>
                    </div>
                    <button onclick="filterByScheme({{ $s->id }})" class="px-3 py-1 bg-gray-100 hover:bg-amber-100 text-gray-800 font-bold rounded-lg text-xs">
                        View List →
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 3: ALL PARTICIPANTS                                 -->
    <!-- ======================================================== -->
    <div id="tab-content-participants" class="tab-content space-y-6 {{ ($tab ?? '') === 'participants' ? '' : 'hidden' }}">
        <!-- Search & Filters -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4">
            <form action="{{ route($baseRoute ?? 'chitfunds.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                <input type="hidden" name="tab" value="participants">
                <div>
                    <label class="block text-gray-500 font-bold mb-1">Search Participant</label>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Name, Phone, City, ID" class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 text-xs">
                </div>
                <div>
                    <label class="block text-gray-500 font-bold mb-1">Filter by Scheme</label>
                    <select name="scheme_id" class="w-full px-3 py-2 border rounded-xl text-xs">
                        <option value="">All Schemes</option>
                        @foreach($schemes as $schOption)
                            <option value="{{ $schOption->id }}" {{ ($schemeFilter ?? '') == $schOption->id ? 'selected' : '' }}>{{ $schOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-500 font-bold mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border rounded-xl text-xs">
                        <option value="">All Statuses</option>
                        <option value="active" {{ ($statusFilter ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ ($statusFilter ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="inactive" {{ ($statusFilter ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs shadow">Filter</button>
                    <a href="{{ route($baseRoute ?? 'chitfunds.index', ['tab' => 'participants']) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Reset</a>
                </div>
            </form>
        </div>

        <!-- Participants Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 font-extrabold uppercase border-b border-gray-200">
                            <th class="py-3.5 px-4"># ID</th>
                            <th class="py-3.5 px-4">Customer</th>
                            <th class="py-3.5 px-4">Scheme</th>
                            <th class="py-3.5 px-4">Monthly</th>
                            <th class="py-3.5 px-4">Paid / Total</th>
                            <th class="py-3.5 px-4">Progress</th>
                            <th class="py-3.5 px-4">Offers</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @forelse($participants as $p)
                        <tr id="part-row-{{ $p->id }}" class="hover:bg-amber-50/40 transition">
                            <td class="py-3 px-4 font-bold text-gray-900">#CF-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-gray-900">{{ $p->customer_name }}</div>
                                <div class="text-gray-500">{{ $p->customer_phone }} • {{ $p->customer_city ?: 'Tamil Nadu' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="bg-purple-100 text-purple-900 px-2 py-0.5 rounded font-bold">{{ $p->scheme->name ?? 'Plan' }}</span>
                            </td>
                            <td class="py-3 px-4 font-extrabold text-gray-900">₹{{ number_format($p->monthly_installment, 0) }}</td>
                            <td class="py-3 px-4">
                                <div class="text-emerald-700 font-black">₹{{ number_format($p->total_paid, 0) }}</div>
                                <div class="text-[10px] text-gray-500">of ₹{{ number_format($p->total_scheme_amount, 0) }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-gray-800">{{ $p->installments_completed }}/8</span>
                                <div class="w-16 h-1.5 bg-gray-200 rounded-full mt-1 overflow-hidden">
                                    <div class="h-full bg-amber-500 rounded-full" style="width: {{ $p->progress_percent }}%;"></div>
                                </div>
                            </td>
                            <td class="py-3 px-4 space-x-1">
                                <span class="inline-block px-1.5 py-0.5 text-[9px] rounded font-bold {{ $p->calendar_offer_delivered ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}" title="Calendar">
                                    📅 {{ $p->calendar_offer_delivered ? 'Done' : 'Cal' }}
                                </span>
                                @if($p->is_first_ten_offer)
                                <span class="inline-block px-1.5 py-0.5 text-[9px] rounded font-bold {{ $p->first_ten_offer_delivered ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}" title="30-Shot Free">
                                    🎆 30-Shot
                                </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $p->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($p->status === 'inactive' ? 'bg-gray-100 text-gray-600' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center space-x-1 whitespace-nowrap">
                                <button onclick="viewParticipant({{ $p->id }})" class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold rounded text-xs" title="View Progress">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button type="button"
                                    data-participant="{{ json_encode([
                                        'id' => $p->id,
                                        'name' => $p->customer_name,
                                        'phone' => $p->customer_phone,
                                        'email' => $p->customer_email,
                                        'address' => $p->customer_address,
                                        'city' => $p->customer_city,
                                        'state' => $p->customer_state,
                                        'pincode' => $p->customer_pincode,
                                        'status' => $p->status,
                                        'notes' => $p->admin_notes,
                                    ]) }}"
                                    onclick="editParticipantFromElement(this)"
                                    class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold rounded text-xs"
                                    title="Edit">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button onclick="askDeleteParticipant({{ $p->id }}, '{{ addslashes($p->customer_name) }}', '{{ $p->customer_phone }}', '{{ addslashes($p->scheme->name ?? 'Plan') }}', '{{ number_format($p->total_paid, 0) }}', '{{ $p->installments_completed }}/8')" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded text-xs transition" title="Delete Customer">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-8 text-gray-500">No participants found matching the criteria.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-100">
                {{ $participants->links() }}
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 4: 8-MONTH INSTALLMENT TRACKING MATRIX              -->
    <!-- ======================================================== -->
    <div id="tab-content-tracking" class="tab-content space-y-6 {{ ($tab ?? '') === 'tracking' ? '' : 'hidden' }}">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 overflow-hidden">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-gray-900">8-Month Installment Tracking Matrix</h3>
                <div class="flex items-center gap-3 text-xs">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Paid</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-yellow-400 inline-block"></span> Pending</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span> Overdue</span>
                </div>
            </div>

            <!-- Interactive Search & Live Suggestions Dropdown for Tracking Matrix -->
            <div class="bg-gray-50/80 p-4 rounded-2xl border border-gray-200 mb-5">
                <form action="{{ route($baseRoute ?? 'chitfunds.index') }}" method="GET" id="trackingSearchForm" class="flex flex-col md:flex-row md:items-end justify-between gap-3 text-xs">
                    <input type="hidden" name="tab" value="tracking">

                    <!-- Search Combobox Container with Dropdown Suggestions -->
                    <div class="relative flex-1" id="tracking_combobox_container">
                        <label class="block text-gray-700 font-bold mb-1">Search Customer in 8-Month Matrix</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-search text-xs"></i>
                            </div>
                            <input type="text" 
                                   name="tracking_search"
                                   id="tracking_search_input" 
                                   value="{{ $trackingSearch ?? '' }}"
                                   placeholder="Type customer name, phone, member #ID, or scheme..." 
                                   autocomplete="off"
                                   onfocus="showTrackingDropdown()"
                                   oninput="onTrackingSearchInput(this.value)"
                                   class="w-full pl-8 pr-16 py-2.5 border border-gray-300 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-[#1E093B] focus:border-[#1E093B] outline-none shadow-sm transition bg-white">
                            
                            <div class="absolute inset-y-0 right-0 pr-2 flex items-center gap-1">
                                <button type="button" 
                                        id="tracking_clear_btn" 
                                        onclick="clearTrackingSearch(false)" 
                                        class="{{ !empty($trackingSearch) ? '' : 'hidden' }} p-1 text-gray-400 hover:text-gray-600 rounded-full" 
                                        title="Clear Search">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                                <button type="button" 
                                        onclick="toggleTrackingDropdown()" 
                                        class="p-1 text-gray-400 hover:text-gray-600 rounded" 
                                        title="Toggle Customer List">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Floating Suggestions Dropdown List -->
                        <div id="tracking_dropdown_list" class="hidden absolute left-0 right-0 top-full mt-1 bg-white border border-gray-200 rounded-2xl shadow-2xl max-h-60 overflow-y-auto z-50 divide-y divide-gray-100">
                            @foreach($allTrackingParticipants ?? $allActiveParticipants ?? [] as $cust)
                                <div class="tracking-dropdown-item px-3.5 py-2.5 hover:bg-purple-50 cursor-pointer transition flex items-center justify-between"
                                     data-search="{{ strtolower($cust->customer_name . ' ' . $cust->customer_phone . ' ' . ($cust->scheme->name ?? '') . ' ' . $cust->id) }}"
                                     data-id="{{ $cust->id }}"
                                     data-name="{{ $cust->customer_name }}"
                                     onclick="selectTrackingCustomer({{ $cust->id }}, '{{ addslashes($cust->customer_name) }}')">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-700 font-black flex items-center justify-center text-xs shrink-0">
                                            {{ strtoupper(substr($cust->customer_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900 text-xs">{{ $cust->customer_name }} <span class="text-gray-500 font-normal">({{ $cust->customer_phone }})</span></div>
                                            <div class="text-[11px] text-purple-700 font-semibold">{{ $cust->scheme->name ?? 'Plan' }} • ₹{{ number_format($cust->total_paid, 0) }} paid</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] bg-purple-100 text-purple-800 font-bold px-2 py-0.5 rounded font-mono inline-block">#CF-{{ str_pad($cust->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        <span class="text-[9px] text-gray-400 font-medium block mt-0.5">{{ $cust->installments_completed }}/8 paid</span>
                                    </div>
                                </div>
                            @endforeach
                            <div id="no_tracking_customer_found" class="hidden px-4 py-6 text-center text-xs text-gray-400">
                                <i class="fas fa-user-slash text-base mb-1 block text-gray-300"></i>
                                No matching customers found
                            </div>
                        </div>
                    </div>

                    <!-- Filter by Scheme -->
                    <div class="w-full md:w-52">
                        <label class="block text-gray-700 font-bold mb-1">Filter Scheme</label>
                        <select name="tracking_scheme_id" onchange="this.form.submit()" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-xs font-semibold bg-white">
                            <option value="">All Schemes</option>
                            @foreach($schemes as $schOption)
                                <option value="{{ $schOption->id }}" {{ ($trackingSchemeFilter ?? '') == $schOption->id ? 'selected' : '' }}>{{ $schOption->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="px-5 py-2.5 bg-[#1E093B] hover:bg-[#341460] text-white font-bold rounded-xl text-xs shadow transition flex items-center gap-1.5">
                            <i class="fas fa-filter"></i>
                            <span>Filter</span>
                        </button>
                        <button type="button" onclick="clearTrackingSearch(true)" class="px-4 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-xl text-xs transition">
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 font-extrabold uppercase border-b border-gray-200">
                            <th class="py-3 px-3">Customer</th>
                            <th class="py-3 px-2">Scheme</th>
                            <th class="py-3 px-2 text-center">M1</th>
                            <th class="py-3 px-2 text-center">M2</th>
                            <th class="py-3 px-2 text-center">M3</th>
                            <th class="py-3 px-2 text-center">M4</th>
                            <th class="py-3 px-2 text-center">M5</th>
                            <th class="py-3 px-2 text-center">M6</th>
                            <th class="py-3 px-2 text-center">M7</th>
                            <th class="py-3 px-2 text-center">M8</th>
                            <th class="py-3 px-3">Total Paid</th>
                            <th class="py-3 px-3">Remaining</th>
                            <th class="py-3 px-2 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="tracking-matrix-tbody">
                        @forelse($trackingParticipants as $tp)
                        <tr id="tracking-row-{{ $tp->id }}" class="hover:bg-gray-50 tracking-participant-row transition-all duration-300"
                            data-customer="{{ strtolower($tp->customer_name) }}"
                            data-phone="{{ $tp->customer_phone }}"
                            data-scheme="{{ strtolower($tp->scheme->name ?? '') }}"
                            data-id="{{ $tp->id }}">
                            <td class="py-3 px-3">
                                <div class="font-bold text-gray-900">{{ $tp->customer_name }}</div>
                                <div class="text-[11px] text-gray-500">{{ $tp->customer_phone }}</div>
                            </td>
                            <td class="py-3 px-2 font-semibold text-gray-700">{{ $tp->scheme->name ?? 'Plan' }}</td>

                            @for($m = 1; $m <= 8; $m++)
                                @php
                                    $instM = $tp->installments->firstWhere('installment_number', $m);
                                    $st = $instM ? $instM->status : 'pending';
                                @endphp
                                <td class="py-3 px-2 text-center" id="cell-{{ $tp->id }}-{{ $m }}">
                                    @if($st === 'paid')
                                        <div class="inline-flex flex-col items-center">
                                            <button onclick="askToggleStatus({{ $tp->id }}, {{ $m }}, '{{ addslashes($tp->customer_name) }}', '{{ addslashes($tp->scheme->name ?? 'Plan') }}', '{{ number_format($tp->monthly_installment, 0) }}', 'pending')" class="inline-block px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 hover:bg-rose-100 hover:text-rose-800 transition shadow-sm" title="Click to reset to Pending">
                                                ✓ Paid
                                            </button>
                                            <span class="text-[9px] text-gray-500 font-semibold mt-0.5 whitespace-nowrap">
                                                {{ $instM && $instM->paid_at ? $instM->paid_at->format('d M, Y') : date('d M, Y') }}
                                            </span>
                                        </div>
                                    @elseif($st === 'overdue')
                                        <button onclick="askToggleStatus({{ $tp->id }}, {{ $m }}, '{{ addslashes($tp->customer_name) }}', '{{ addslashes($tp->scheme->name ?? 'Plan') }}', '{{ number_format($tp->monthly_installment, 0) }}', 'paid')" class="inline-block px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 hover:bg-emerald-600 hover:text-white transition shadow-sm" title="Click to mark as PAID">
                                            + Due
                                        </button>
                                    @else
                                        <button onclick="askToggleStatus({{ $tp->id }}, {{ $m }}, '{{ addslashes($tp->customer_name) }}', '{{ addslashes($tp->scheme->name ?? 'Plan') }}', '{{ number_format($tp->monthly_installment, 0) }}', 'paid')" class="inline-block px-2 py-0.5 rounded-full text-[10px] font-black bg-yellow-100 text-yellow-800 hover:bg-emerald-600 hover:text-white transition shadow-sm" title="Click to mark as PAID">
                                            + Pay
                                        </button>
                                    @endif
                                </td>
                            @endfor

                            <td class="py-3 px-3 font-extrabold text-emerald-700" id="tp-paid-{{ $tp->id }}">₹{{ number_format($tp->total_paid, 0) }}</td>
                            <td class="py-3 px-3 font-bold text-amber-800" id="tp-remaining-{{ $tp->id }}">₹{{ number_format($tp->pending_amount, 0) }}</td>
                            <td class="py-3 px-2 text-center whitespace-nowrap space-x-1">
                                <button onclick="viewParticipant({{ $tp->id }})" class="p-1 text-indigo-600 hover:text-indigo-800 font-bold" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="askDeleteParticipant({{ $tp->id }}, '{{ addslashes($tp->customer_name) }}', '{{ $tp->customer_phone }}', '{{ addslashes($tp->scheme->name ?? 'Plan') }}', '{{ number_format($tp->total_paid, 0) }}', '{{ $tp->installments_completed }}/8')" class="p-1 text-rose-500 hover:text-rose-700 font-bold" title="Delete Customer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr id="tracking-empty-db-row">
                            <td colspan="13" class="text-center py-8 text-gray-500 font-medium">No participants found matching the criteria.</td>
                        </tr>
                        @endforelse
                        <tr id="tracking-no-match-row" class="hidden">
                            <td colspan="13" class="text-center py-8 text-gray-500 font-medium">
                                <i class="fas fa-search text-gray-300 text-lg mb-1 block"></i>
                                No participants matching your search in the tracking matrix.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $trackingParticipants->links() }}
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 5: PENDING PAYMENTS (WITH WHATSAPP REMINDER)         -->
    <!-- ======================================================== -->
    <div id="tab-content-pending" class="tab-content space-y-6 {{ ($tab ?? '') === 'pending' ? '' : 'hidden' }}">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 overflow-hidden">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Pending & Overdue Installments</h3>
                    <p class="text-xs text-gray-500">Send instant personalized payment reminders via WhatsApp</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 font-bold uppercase border-b border-gray-200">
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Scheme</th>
                            <th class="py-3 px-4">Month Due</th>
                            <th class="py-3 px-4">Monthly Amount</th>
                            <th class="py-3 px-4">Due Date</th>
                            <th class="py-3 px-4">Days Overdue</th>
                            <th class="py-3 px-4 text-center">Action / Remind</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @forelse($pendingInstallments as $pi)
                        @php
                            $waText = "Hello {$pi->participant->customer_name}! This is a reminder regarding your Chit Funds installment for {$pi->participant->scheme->name}. Your monthly installment of ₹" . number_format($pi->amount, 0) . " is currently pending. Kindly complete your payment on or before the 10th of this month. Thank you! - Radhe Crackers";
                            $waLink = "https://wa.me/91" . $pi->participant->customer_phone . "?text=" . urlencode($waText);
                        @endphp
                        <tr id="pending-row-{{ $pi->participant_id }}-{{ $pi->installment_number }}" class="hover:bg-rose-50/30">
                            <td class="py-3 px-4">
                                <div class="font-bold text-gray-900">{{ $pi->participant->customer_name }}</div>
                                <div class="text-[11px] text-gray-500">📞 {{ $pi->participant->customer_phone }}</div>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800">{{ $pi->participant->scheme->name ?? 'Plan' }}</td>
                            <td class="py-3 px-4 font-bold text-purple-900">Month {{ $pi->installment_number }}</td>
                            <td class="py-3 px-4 font-black text-rose-700 text-sm">₹{{ number_format($pi->amount, 0) }}</td>
                            <td class="py-3 px-4 font-semibold text-gray-700">{{ $pi->due_date->format('d M, Y') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded font-bold {{ $pi->days_overdue > 0 ? 'bg-rose-100 text-rose-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $pi->days_overdue > 0 ? $pi->days_overdue . ' days overdue' : 'Due Soon' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center space-x-2 whitespace-nowrap">
                                <button onclick="askToggleStatus({{ $pi->participant_id }}, {{ $pi->installment_number }}, '{{ addslashes($pi->participant->customer_name) }}', '{{ addslashes($pi->participant->scheme->name ?? 'Plan') }}', '{{ number_format($pi->amount, 0) }}', 'paid')" class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs shadow transition" title="Mark as Paid">
                                    <i class="fas fa-check"></i>
                                    <span>✓ Mark Paid</span>
                                </button>
                                <a href="{{ $waLink }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-50 hover:bg-green-100 text-green-700 font-bold rounded-lg text-xs border border-green-300 transition">
                                    <i class="fab fa-whatsapp text-sm"></i>
                                    <span>WhatsApp</span>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-emerald-600 font-bold">🎉 No overdue or pending installments right now!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $pendingInstallments->links() }}
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 6: PAYMENT DETAILS (UTR, SCREENSHOTS & VERIFICATION) -->
    <!-- ======================================================== -->
    <div id="tab-content-payment-details" class="tab-content space-y-6 {{ ($tab ?? '') === 'payment-details' ? '' : 'hidden' }}">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-black text-gray-900 flex items-center gap-2">
                        <span>Customer Payment Details &amp; Receipt Screenshots</span>
                        @if(($pendingVerificationCount ?? 0) > 0)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black bg-amber-100 text-amber-900">
                                {{ $pendingVerificationCount }} Awaiting Verification
                            </span>
                        @endif
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Inspect submitted UPI IDs, UTR numbers, and receipt screenshots. Clicking Verify &amp; Mark Paid updates the customer dashboard and sends their WhatsApp receipt.</p>
                </div>
                @if($payments->total() > 0)
                    <button type="button" id="clearAllPaymentsBtn" onclick="askClearAllPayments()"
                        class="px-3.5 py-2 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5 shadow-sm shrink-0">
                        <i class="fas fa-trash-alt"></i>
                        <span>Clear All</span>
                    </button>
                @endif
            </div>

            <form method="GET" action="{{ route($baseRoute ?? 'chitfunds.index') }}" class="flex flex-wrap items-center gap-3">
                <input type="hidden" name="tab" value="payment-details">
                <div class="flex-1 min-w-[220px]">
                    <input type="text" name="payment_search" value="{{ $paymentSearch ?? '' }}" placeholder="Search customer name, phone, UTR or UPI ID..."
                        class="w-full px-4 py-2 text-xs rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:outline-none">
                </div>
                <select name="payment_status" class="px-3 py-2 text-xs rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ ($paymentStatusFilter ?? '') === 'pending' ? 'selected' : '' }}>Pending Verification</option>
                    <option value="verified" {{ ($paymentStatusFilter ?? '') === 'verified' ? 'selected' : '' }}>Verified / Paid</option>
                    <option value="rejected" {{ ($paymentStatusFilter ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <select name="payment_scheme_id" class="px-3 py-2 text-xs rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500">
                    <option value="">All Schemes</option>
                    @foreach($schemes as $s)
                        <option value="{{ $s->id }}" {{ ($paymentSchemeFilter ?? '') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-[#1E093B] hover:bg-[#3B156C] text-white font-bold rounded-xl text-xs shadow">
                    <i class="fas fa-search mr-1"></i> Filter
                </button>
                @if(!empty($paymentSearch) || !empty($paymentStatusFilter) || !empty($paymentSchemeFilter))
                    <a href="{{ route($baseRoute ?? 'chitfunds.index', ['tab' => 'payment-details']) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Reset</a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 font-bold uppercase border-b border-gray-200">
                            <th class="py-3 px-4">Submitted / ID</th>
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Month &amp; Amount</th>
                            <th class="py-3 px-4">UPI / UTR Details</th>
                            <th class="py-3 px-4 text-center">Screenshot</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @forelse($payments as $pmt)
                        @php
                            $pCustomer = $pmt->participant;
                            $screenshotModalData = [
                                'id' => $pmt->id,
                                'customer_name' => $pCustomer->customer_name ?? 'Customer',
                                'customer_phone' => $pCustomer->customer_phone ?? '',
                                'member_id' => $pCustomer ? ('#CF-' . str_pad($pCustomer->id, 4, '0', STR_PAD_LEFT)) : '',
                                'scheme' => $pCustomer->scheme->name ?? 'Savings Plan',
                                'month' => $pmt->installment_number,
                                'amount' => number_format((float)$pmt->amount, 2),
                                'upi_id' => $pmt->upi_id ?: 'N/A',
                                'transaction_id' => $pmt->transaction_id ?: 'N/A',
                                'notes' => $pmt->notes ?: '',
                                'status' => $pmt->status,
                                'screenshot_url' => $pmt->screenshot_url,
                                'created_at' => $pmt->created_at ? $pmt->created_at->format('d M Y, h:i A') : '',
                            ];
                        @endphp
                        <tr id="payment-detail-row-{{ $pmt->id }}" class="{{ $pmt->status === 'pending' ? 'bg-amber-50/40 hover:bg-amber-50/70' : 'hover:bg-gray-50' }}">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-bold text-gray-900">#PAY-{{ $pmt->id }}</div>
                                <div class="text-[11px] text-gray-500">{{ $pmt->created_at ? $pmt->created_at->format('d M Y, h:i A') : '' }}</div>
                                @if($pCustomer)
                                    <span class="inline-block mt-0.5 text-[10px] font-mono font-bold text-purple-800 bg-purple-50 px-1.5 py-0.2 rounded">#CF-{{ str_pad($pCustomer->id, 4, '0', STR_PAD_LEFT) }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-gray-900">{{ $pCustomer->customer_name ?? 'Unknown' }}</div>
                                <div class="text-[11px] text-gray-500">📞 {{ $pCustomer->customer_phone ?? '—' }}</div>
                                <div class="text-[11px] text-purple-800 font-semibold">{{ $pCustomer->scheme->name ?? 'Plan' }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-bold text-gray-900">Month {{ $pmt->installment_number }} / 8</div>
                                <div class="text-sm font-black text-emerald-700">₹{{ number_format((float)$pmt->amount, 2) }}</div>
                                <div class="text-[10px] text-gray-500">{{ $pmt->payment_method }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div><span class="text-gray-500">UTR:</span> <strong class="font-mono text-gray-900 select-all">{{ $pmt->transaction_id }}</strong></div>
                                @if(!empty($pmt->upi_id))
                                    <div class="text-[11px] text-gray-700"><span class="text-gray-500">UPI:</span> <span class="font-mono">{{ $pmt->upi_id }}</span></div>
                                @endif
                                @if(!empty($pmt->notes))
                                    <div class="text-[11px] text-gray-500 max-w-[220px] truncate" title="{{ $pmt->notes }}">{{ $pmt->notes }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($pmt->screenshot_url)
                                    <button type="button" data-payment='@json($screenshotModalData)' onclick="openPaymentScreenshotModal(this)"
                                        class="inline-flex flex-col items-center gap-1 group">
                                        <img src="{{ $pmt->screenshot_url }}" alt="Payment Screenshot" class="w-12 h-12 object-cover rounded-lg border-2 border-amber-300 shadow-sm group-hover:scale-105 transition">
                                        <span class="text-[10px] text-purple-700 font-bold group-hover:underline">View Receipt</span>
                                    </button>
                                @else
                                    <span class="text-[11px] text-gray-400 italic">No screenshot</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($pmt->status === 'verified')
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800">
                                        ✓ Paid / Verified
                                    </span>
                                    @if($pmt->verified_at)
                                        <div class="text-[10px] text-gray-500 mt-1">{{ $pmt->verified_at->format('d M Y, h:i A') }}</div>
                                    @endif
                                @elseif($pmt->status === 'pending')
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-100 text-amber-900">
                                        ⏳ Pending Verification
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-100 text-rose-800">
                                        ✕ Rejected
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($pmt->status === 'pending')
                                    <div class="flex flex-col sm:flex-row items-center justify-center gap-1.5">
                                        <button type="button" data-payment='@json($screenshotModalData)' onclick="askVerifyPaymentFromElement(this)" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-[11px] shadow-sm transition inline-flex items-center gap-1">
                                            <i class="fas fa-check"></i>
                                            <span>Verify &amp; Mark Paid</span>
                                        </button>
                                        <button type="button" onclick="rejectPayment({{ $pmt->id }})" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold rounded-lg text-[11px] transition">
                                            Reject
                                        </button>
                                    </div>
                                @elseif($pmt->status === 'verified')
                                    <span class="text-[11px] text-emerald-700 font-bold">✓ Approved</span>
                                @else
                                    <button type="button" data-payment='@json($screenshotModalData)' onclick="askVerifyPaymentFromElement(this)" class="px-2.5 py-1 bg-gray-100 hover:bg-emerald-600 hover:text-white text-gray-700 font-bold rounded-lg text-[11px] transition">
                                        Re-Verify Paid
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-500">No payment submissions found matching your filters.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $payments->appends(array_merge(request()->query(), ['tab' => 'payment-details']))->links() }}
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 7: COMPLETED SCHEMES                                -->
    <!-- ======================================================== -->
    <div id="tab-content-completed" class="tab-content space-y-6 {{ ($tab ?? '') === 'completed' ? '' : 'hidden' }}">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 overflow-hidden">
            <h3 class="text-base font-bold text-gray-900 mb-4">Completed Savings Schemes (Ready for Cracker Purchase)</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 font-bold uppercase border-b border-gray-200">
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Scheme</th>
                            <th class="py-3 px-4">Total Paid (8 Months)</th>
                            <th class="py-3 px-4">Bonus Earned</th>
                            <th class="py-3 px-4">Total Cracker Value</th>
                            <th class="py-3 px-4">Completion Date</th>
                            <th class="py-3 px-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @forelse($completedSchemesList as $cs)
                        <tr class="hover:bg-emerald-50/30">
                            <td class="py-3 px-4">
                                <div class="font-bold text-gray-900">{{ $cs->customer_name }}</div>
                                <div class="text-[11px] text-gray-500">{{ $cs->customer_phone }} • {{ $cs->customer_city }}</div>
                            </td>
                            <td class="py-3 px-4 font-bold text-gray-800">{{ $cs->scheme->name }}</td>
                            <td class="py-3 px-4 font-black text-gray-900">₹{{ number_format($cs->total_paid, 0) }}</td>
                            <td class="py-3 px-4 text-emerald-600 font-bold">+₹{{ number_format($cs->bonus_amount, 0) }}</td>
                            <td class="py-3 px-4 text-amber-700 font-black text-base">₹{{ number_format($cs->total_benefit, 0) }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $cs->completion_date ? $cs->completion_date->format('d M, Y') : 'Completed' }}</td>
                            <td class="py-3 px-4 text-center">
                                <button onclick="viewParticipant({{ $cs->id }})" class="px-3 py-1 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded text-xs">
                                    Details
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500">No completed schemes yet. When participants reach 8/8 payments, they will appear here.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 8: SPECIAL OFFERS                                   -->
    <!-- ======================================================== -->
    <div id="tab-content-offers" class="tab-content space-y-6 {{ ($tab ?? '') === 'offers' ? '' : 'hidden' }}">
        <!-- Offer 2: First 10 Bookings (30-Shot Free) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-[10px] bg-purple-100 text-purple-800 px-2 py-0.5 rounded font-black uppercase">Offer 1</span>
                    <h3 class="text-lg font-black text-gray-900 mt-1">First 10 Bookings - Free 30-Shot Aerial Box</h3>
                    <p class="text-xs text-gray-500">Automatically locked to the first 10 successful bookings</p>
                </div>
                <div class="text-right">
                    <span class="text-xs text-gray-500">Allocated Slots</span>
                    <div class="text-2xl font-black text-purple-800">{{ $stats['first_ten_claimed'] }} / 10</div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 font-bold uppercase border-b border-gray-200">
                            <th class="py-3 px-4"># Slot</th>
                            <th class="py-3 px-4">Customer Name</th>
                            <th class="py-3 px-4">Phone</th>
                            <th class="py-3 px-4">Scheme</th>
                            <th class="py-3 px-4">Joined Date</th>
                            <th class="py-3 px-4 text-center">Gift Delivery Status</th>
                            <th class="py-3 px-4 text-center">Toggle</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @forelse($firstTenParticipants as $i => $ftp)
                        <tr>
                            <td class="py-3 px-4 font-bold text-gray-900">Slot #{{ $i + 1 }}</td>
                            <td class="py-3 px-4 font-bold text-gray-900">{{ $ftp->customer_name }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $ftp->customer_phone }}</td>
                            <td class="py-3 px-4 font-semibold text-gray-800">{{ $ftp->scheme->name }}</td>
                            <td class="py-3 px-4 text-gray-500">{{ $ftp->joining_date->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $ftp->first_ten_offer_delivered ? 'bg-emerald-100 text-emerald-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $ftp->first_ten_offer_delivered ? 'Delivered' : 'Pending Delivery' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button onclick="toggleOffer({{ $ftp->id }}, '30_shot')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold rounded text-xs">
                                    {{ $ftp->first_ten_offer_delivered ? 'Mark Pending' : 'Mark Delivered' }}
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">No participants enrolled yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Offer 1: Free 2028 Calendar for Everyone -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-black text-gray-900 mb-1">Free 2028 Calendar Delivery Tracking</h3>
            <p class="text-xs text-gray-500 mb-4">Every customer who joins a scheme is guaranteed a free 2028 Calendar</p>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 font-bold uppercase border-b border-gray-200">
                            <th class="py-3 px-4">Participant</th>
                            <th class="py-3 px-4">Phone</th>
                            <th class="py-3 px-4">Scheme</th>
                            <th class="py-3 px-4 text-center">Calendar Status</th>
                            <th class="py-3 px-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @foreach($calendarParticipants as $cp)
                        <tr>
                            <td class="py-3 px-4 font-bold text-gray-900">{{ $cp->customer_name }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $cp->customer_phone }}</td>
                            <td class="py-3 px-4 font-semibold text-gray-800">{{ $cp->scheme->name }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $cp->calendar_offer_delivered ? 'bg-emerald-100 text-emerald-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $cp->calendar_offer_delivered ? 'Delivered' : 'Pending with Parcel' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button onclick="toggleOffer({{ $cp->id }}, 'calendar')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold rounded text-xs">
                                    {{ $cp->calendar_offer_delivered ? 'Mark Pending' : 'Mark Delivered' }}
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-100">
                {{ $calendarParticipants->links() }}
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TAB 9: REPORTS & ANALYTICS                              -->
    <!-- ======================================================== -->
    <div id="tab-content-reports" class="tab-content space-y-6 {{ ($tab ?? '') === 'reports' ? '' : 'hidden' }}">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-base font-bold text-gray-900 mb-2">Export Data & Financial Summary</h3>
            <p class="text-xs text-gray-500 mb-6">Download real-time database records in your preferred format</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Participants Export Card -->
                <div class="p-5 bg-purple-50/50 rounded-2xl border border-purple-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">Chit Participants Full Report</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Contains member profiles, schemes, and paid amounts</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('chitfunds.export', ['type' => 'participants', 'format' => 'csv']) }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow">CSV</a>
                        <a href="{{ route('chitfunds.export', ['type' => 'participants', 'format' => 'pdf']) }}" class="px-3 py-1.5 bg-[#1E093B] hover:bg-[#3B156C] text-white rounded-lg text-xs font-bold shadow">PDF</a>
                    </div>
                </div>

                <!-- Payments Export Card -->
                <div class="p-5 bg-amber-50/50 rounded-2xl border border-amber-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">Installment Payments Ledger</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Full transactions list with UTRs and verification dates</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('chitfunds.export', ['type' => 'payments', 'format' => 'csv']) }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow">CSV</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: PARTICIPANT PROGRESS DETAILS                     -->
<!-- ======================================================== -->
<div id="participantModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-gray-100 my-8 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-xl font-black text-gray-900" id="det_customer_name">Participant Details</h3>
                <p class="text-xs text-gray-500 mt-0.5" id="det_phone">Phone</p>
            </div>
            <button onclick="closeParticipantModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-lg">&times;</button>
        </div>

        <div id="det_content" class="mt-4 space-y-6 text-xs">
            <!-- Loaded via AJAX -->
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: EDIT PARTICIPANT                                 -->
<!-- ======================================================== -->
<div id="editParticipantModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-gray-100 my-8 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-black text-gray-900">Edit Participant Information</h3>
            <button onclick="closeEditModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-lg">&times;</button>
        </div>

        <form id="editPartForm" onsubmit="submitEditParticipant(event)" class="mt-4 space-y-3 text-xs">
            @csrf
            <input type="hidden" id="edit_part_id" value="">

            <div>
                <label class="block font-bold text-gray-700 mb-1">Customer Name</label>
                <input type="text" id="edit_name" name="customer_name" required class="w-full px-3 py-2 border rounded-xl">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" id="edit_phone" name="customer_phone" required maxlength="10" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Email</label>
                    <input type="email" id="edit_email" name="customer_email" class="w-full px-3 py-2 border rounded-xl">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Delivery Address</label>
                <textarea id="edit_address" name="customer_address" rows="2" class="w-full px-3 py-2 border rounded-xl" placeholder="Street, landmark, delivery address..."></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">City</label>
                    <input type="text" id="edit_city" name="customer_city" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">State</label>
                    <input type="text" id="edit_state" name="customer_state" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Pincode</label>
                    <input type="text" id="edit_pincode" name="customer_pincode" maxlength="6" pattern="[0-9]{6}" class="w-full px-3 py-2 border rounded-xl">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Status</label>
                <select id="edit_status" name="status" class="w-full px-3 py-2 border rounded-xl font-bold">
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Administrative Notes</label>
                <textarea id="edit_notes" name="admin_notes" rows="2" class="w-full px-3 py-2 border rounded-xl" placeholder="Internal notes..."></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl shadow">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: MANUAL / OFFLINE PAYMENT ENTRY                   -->
<!-- ======================================================== -->
<div id="manualPayModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-gray-100 my-8">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <span class="text-[10px] bg-emerald-100 text-emerald-800 font-extrabold px-2 py-0.5 rounded uppercase">Admin Action</span>
                <h3 class="text-lg font-black text-gray-900 mt-1">Record Manual / Offline Payment</h3>
            </div>
            <button onclick="closeManualPayModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-lg">&times;</button>
        </div>

        <form id="manualPayForm" onsubmit="submitManualPayment(event)" class="mt-4 space-y-3 text-xs">
            @csrf
            <!-- Type-to-Search Participant Dropdown -->
            <div class="relative" id="participant_combobox_container">
                <label class="block font-bold text-gray-700 mb-1">Select Participant <span class="text-red-500">*</span></label>
                
                <!-- Hidden Real Input submitted with form -->
                <input type="hidden" name="participant_id" id="manual_participant_id" required>

                <!-- Search Input Field -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                    <input type="text" 
                           id="participant_search_input" 
                           placeholder="Type customer name, phone, or plan to search..." 
                           autocomplete="off"
                           onfocus="showParticipantDropdown()"
                           oninput="filterParticipantDropdown(this.value)"
                           class="w-full pl-8 pr-16 py-2.5 border border-gray-300 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-[#1E093B] focus:border-[#1E093B] outline-none shadow-sm transition">
                    
                    <div class="absolute inset-y-0 right-0 pr-2 flex items-center gap-1">
                        <button type="button" 
                                id="participant_clear_btn" 
                                onclick="clearSelectedParticipant()" 
                                class="hidden p-1 text-gray-400 hover:text-gray-600 rounded-full" 
                                title="Clear Selection">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                        <button type="button" 
                                onclick="toggleParticipantDropdown()" 
                                class="p-1 text-gray-400 hover:text-gray-600 rounded" 
                                title="Toggle List">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Floating Dropdown Suggestions List -->
                <div id="participant_dropdown_list" class="hidden absolute left-0 right-0 top-full mt-1 bg-white border border-gray-200 rounded-2xl shadow-2xl max-h-56 overflow-y-auto z-50 divide-y divide-gray-100">
                    @foreach(($allTrackingParticipants ?? $participants) as $cust)
                        @php
                            $paidMonthsArr = $cust->installments->where('status', 'paid')->pluck('installment_number')->values()->all();
                        @endphp
                        <div class="participant-option px-3.5 py-2.5 hover:bg-purple-50 cursor-pointer transition flex items-center justify-between"
                             data-id="{{ $cust->id }}"
                             data-name="{{ $cust->customer_name }}"
                             data-phone="{{ $cust->customer_phone }}"
                             data-scheme="{{ $cust->scheme->name ?? 'Plan' }}"
                             data-monthly="{{ $cust->monthly_installment }}"
                             data-paid-months="{{ json_encode($paidMonthsArr) }}"
                             data-search="{{ strtolower($cust->customer_name . ' ' . $cust->customer_phone . ' ' . ($cust->scheme->name ?? '') . ' ' . $cust->id) }}"
                             onclick="selectParticipantFromElement(this)">
                            <div>
                                <div class="font-bold text-gray-900 text-xs">{{ $cust->customer_name }} <span class="text-gray-500 font-normal">({{ $cust->customer_phone }})</span></div>
                                <div class="text-[11px] text-purple-700 font-semibold">{{ $cust->scheme->name ?? 'Plan' }} • ₹{{ number_format($cust->monthly_installment, 0) }}/mo</div>
                            </div>
                            <span class="text-[10px] bg-purple-100 text-purple-800 font-bold px-2 py-0.5 rounded">#CF-{{ str_pad($cust->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    @endforeach
                    <div id="no_participant_found" class="hidden px-4 py-5 text-center text-xs text-gray-400">
                        <i class="fas fa-user-slash text-base mb-1 block text-gray-300"></i>
                        No matching participants found
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Month Installment # <span class="text-red-500">*</span></label>
                    <select name="installment_number" id="manual_installment_number" onchange="checkManualMonthPaidStatus()" required class="w-full px-3 py-2 border rounded-xl font-bold">
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}">Month {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Amount Paid (₹) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="amount" id="manual_amount" required placeholder="555" class="w-full px-3 py-2 border rounded-xl font-black">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Payment Method</label>
                    <select name="payment_method" class="w-full px-3 py-2 border rounded-xl font-semibold">
                        <option value="Cash">Cash (In-person)</option>
                        <option value="UPI">UPI (Direct)</option>
                        <option value="Bank Transfer">Bank Transfer / NEFT</option>
                        <option value="Cheque">Cheque</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Reference / Receipt # <span class="text-red-500">*</span></label>
                    <input type="text" name="transaction_id" id="manual_txn_id" required placeholder="CASH-REC-001 or UTR" class="w-full px-3 py-2 border rounded-xl font-mono">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Notes</label>
                <input type="text" name="notes" placeholder="Collected at store counter" class="w-full px-3 py-2 border rounded-xl">
            </div>

            <div id="manualPayError" class="hidden p-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl font-semibold"></div>

            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeManualPayModal()" class="px-4 py-2 border rounded-xl">Cancel</button>
                <button type="submit" id="manualSubmitBtn" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition">Record & Verify Payment</button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: PAYMENT RECEIPT SCREENSHOT VIEWER & VERIFY        -->
<!-- ======================================================== -->
<div id="paymentScreenshotModal" class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-5 sm:p-6 shadow-2xl border border-gray-100 my-6 max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-black text-gray-900">Payment Receipt Verification</h3>
                <p class="text-xs text-gray-500 mt-0.5" id="psm_subtitle">—</p>
            </div>
            <button type="button" onclick="closePaymentScreenshotModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-lg">&times;</button>
        </div>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 items-start text-xs">
            <div class="bg-gray-50 rounded-2xl p-3 border border-gray-200 flex flex-col items-center justify-center">
                <a id="psm_img_link" href="#" target="_blank" class="block w-full text-center">
                    <img id="psm_img" src="" alt="Payment Screenshot" class="max-h-[420px] w-auto mx-auto rounded-xl border border-gray-200 shadow-sm object-contain">
                </a>
                <a id="psm_open_full" href="#" target="_blank" class="mt-2 text-[11px] font-bold text-purple-700 hover:underline">Open full image in new tab ↗</a>
            </div>

            <div class="space-y-2.5 bg-purple-50/40 rounded-2xl p-4 border border-purple-100">
                <div><span class="text-gray-500">Customer:</span> <strong id="psm_customer" class="text-gray-900">—</strong></div>
                <div><span class="text-gray-500">Phone:</span> <strong id="psm_phone" class="text-gray-900">—</strong></div>
                <div><span class="text-gray-500">Scheme:</span> <strong id="psm_scheme" class="text-purple-900">—</strong></div>
                <div><span class="text-gray-500">Installment:</span> <strong id="psm_month" class="text-gray-900">—</strong></div>
                <div><span class="text-gray-500">Amount:</span> <strong id="psm_amount" class="text-emerald-700 text-sm">—</strong></div>
                <div><span class="text-gray-500">UPI ID:</span> <strong id="psm_upi" class="font-mono text-gray-900">—</strong></div>
                <div><span class="text-gray-500">UTR / Txn ID:</span> <strong id="psm_utr" class="font-mono text-gray-900 select-all">—</strong></div>
                <div><span class="text-gray-500">Submitted:</span> <span id="psm_date" class="text-gray-700">—</span></div>
                <div id="psm_notes_wrap" class="hidden"><span class="text-gray-500">Notes:</span> <span id="psm_notes" class="text-gray-700"></span></div>
                <div class="pt-2 border-t border-purple-100">
                    <span class="text-gray-500">Status:</span> <span id="psm_status_badge" class="font-black uppercase">—</span>
                </div>
            </div>
        </div>

        <div id="psm_actions" class="mt-5 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-end gap-2">
            <button type="button" onclick="closePaymentScreenshotModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Close</button>
            <button type="button" id="psm_reject_btn" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold rounded-xl text-xs hidden">✕ Reject</button>
            <button type="button" id="psm_verify_btn" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-lg hidden">✓ Verify &amp; Mark Paid (Send WhatsApp)</button>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: CONFIRM PAYMENT STATUS CHANGE                     -->
<!-- ======================================================== -->
<div id="confirmStatusModal" class="fixed inset-0 z-[60] bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-gray-100 transform transition-all text-center">
        <div id="confirmModalIconContainer" class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 mx-auto flex items-center justify-center text-2xl mb-4 shadow-sm">
            <i id="confirmModalIcon" class="fas fa-check-circle"></i>
        </div>

        <h3 id="confirmModalTitle" class="text-lg font-black text-gray-900 mb-1">Confirm Installment Payment</h3>
        <p id="confirmModalSubtitle" class="text-xs text-gray-500 mb-5">Are you sure you want to mark this installment as PAID?</p>

        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 text-left text-xs space-y-2 mb-5">
            <div class="flex items-center justify-between pb-1.5 border-b border-gray-200/60">
                <span class="text-gray-500 font-medium">Customer:</span>
                <span id="confirmModalCustomer" class="font-bold text-gray-900">—</span>
            </div>
            <div class="flex items-center justify-between pb-1.5 border-b border-gray-200/60">
                <span class="text-gray-500 font-medium">Scheme Plan:</span>
                <span id="confirmModalScheme" class="font-bold text-purple-900">—</span>
            </div>
            <div class="flex items-center justify-between pb-1.5 border-b border-gray-200/60">
                <span class="text-gray-500 font-medium">Installment:</span>
                <span id="confirmModalMonth" class="font-bold text-gray-900">Month —</span>
            </div>
            <div class="flex items-center justify-between pb-1.5 border-b border-gray-200/60">
                <span class="text-gray-500 font-medium">Amount:</span>
                <span id="confirmModalAmount" class="font-black text-emerald-700 text-sm">₹—</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500 font-medium">Payment Date:</span>
                <span id="confirmModalDate" class="font-semibold text-gray-700">{{ date('d M, Y') }}</span>
            </div>
        </div>

        <div id="confirmModalNotice" class="text-[11px] text-emerald-800 bg-emerald-50 rounded-xl p-3 border border-emerald-200 font-medium mb-5 flex items-start gap-2 text-left">
            <i class="fab fa-whatsapp text-emerald-600 text-base mt-0.5"></i>
            <span>Marking as <strong>PAID</strong> will immediately update the live customer dashboard and send an official WhatsApp payment receipt to the customer.</span>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" onclick="closeConfirmStatusModal()" class="w-1/2 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs transition">
                Cancel
            </button>
            <button type="button" id="confirmStatusModalBtn" onclick="executeStatusChange()" class="w-1/2 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-lg shadow-emerald-600/30 transition flex items-center justify-center gap-1.5">
                <span>Confirm & Mark Paid</span>
            </button>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: CONFIRM PARTICIPANT DELETION                      -->
<!-- ======================================================== -->
<div id="confirmDeleteModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-gray-100 transform transition-all text-center">
        <div class="w-16 h-16 rounded-2xl bg-rose-100 text-rose-600 mx-auto flex items-center justify-center text-2xl mb-4 shadow-sm">
            <i class="fas fa-exclamation-triangle"></i>
        </div>

        <h3 class="text-lg font-black text-gray-900 mb-1">Delete Chit Customer?</h3>
        <p class="text-xs text-gray-500 mb-4">Are you sure you want to remove this participant from the Chit Funds scheme?</p>

        <!-- Customer Summary Card -->
        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 text-left text-xs space-y-2 mb-4">
            <div class="flex items-center justify-between pb-1.5 border-b border-gray-200/60">
                <span class="text-gray-500 font-medium">Customer:</span>
                <span id="deleteModalCustomer" class="font-bold text-gray-900">—</span>
            </div>
            <div class="flex items-center justify-between pb-1.5 border-b border-gray-200/60">
                <span class="text-gray-500 font-medium">Member ID:</span>
                <span id="deleteModalId" class="font-bold text-purple-900 font-mono">#CF-0000</span>
            </div>
            <div class="flex items-center justify-between pb-1.5 border-b border-gray-200/60">
                <span class="text-gray-500 font-medium">Phone:</span>
                <span id="deleteModalPhone" class="font-medium text-gray-700">—</span>
            </div>
            <div class="flex items-center justify-between pb-1.5 border-b border-gray-200/60">
                <span class="text-gray-500 font-medium">Scheme Plan:</span>
                <span id="deleteModalScheme" class="font-bold text-purple-900">—</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500 font-medium">Total Paid:</span>
                <span id="deleteModalPaid" class="font-black text-emerald-700">₹0 (0/8 Paid)</span>
            </div>
        </div>

        <!-- Safety Clarification Box -->
        <div class="text-[11px] text-blue-900 bg-blue-50/90 rounded-2xl p-3 border border-blue-200/80 font-medium mb-5 flex items-start gap-2.5 text-left leading-relaxed">
            <i class="fas fa-shield-alt text-blue-600 text-base mt-0.5 shrink-0"></i>
            <div>
                <strong class="font-bold text-blue-950">Chit Funds Scope Only:</strong>
                <p class="text-[11px] text-blue-800 mt-0.5">This will only remove their Chit Funds enrollment, payments, and installment records. Their <strong>main user account</strong> and cracker store <strong>orders</strong> remain completely safe and untouched.</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-3">
            <button type="button" onclick="closeConfirmDeleteModal()" class="w-1/2 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs transition">
                Cancel
            </button>
            <button type="button" id="confirmDeleteModalBtn" onclick="executeDeleteParticipant()" class="w-1/2 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs shadow-lg shadow-rose-600/30 transition flex items-center justify-center gap-1.5">
                <i class="fas fa-trash-alt"></i>
                <span>Confirm & Delete</span>
            </button>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: CONFIRM CLEAR ALL INSTALLMENT TRANSACTIONS        -->
<!-- ======================================================== -->
<div id="confirmClearAllModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-gray-100 transform transition-all text-center">
        <div class="w-16 h-16 rounded-2xl bg-rose-100 text-rose-600 mx-auto flex items-center justify-center text-2xl mb-4 shadow-sm">
            <i class="fas fa-broom"></i>
        </div>

        <h3 class="text-lg font-black text-gray-900 mb-1">Clear All Installment Transactions?</h3>
        <p class="text-xs text-gray-500 mb-4">This will clear all records from Recent Installment Transactions and Payment Details, and reset installment payment counts accordingly. Customer enrollments remain intact.</p>

        <div class="flex items-center gap-3">
            <button type="button" onclick="closeConfirmClearAllModal()" class="w-1/2 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs transition">
                Cancel
            </button>
            <button type="button" id="confirmClearAllBtn" onclick="executeClearAllPayments()" class="w-1/2 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs shadow-lg shadow-rose-600/30 transition flex items-center justify-center gap-1.5">
                <i class="fas fa-trash-alt"></i>
                <span>Confirm & Clear All</span>
            </button>
        </div>
    </div>
</div>

<script>
// Tab Switching with URL query & localStorage persistence
function switchTab(tabId) {
    if (!tabId) tabId = 'overview';
    try {
        localStorage.setItem('admin_chit_active_tab', tabId);
        const url = new URL(window.location.href);
        url.searchParams.set('tab', tabId);
        window.history.replaceState({ tab: tabId }, '', url.toString());
    } catch(e) {}

    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(el => {
        el.classList.remove('bg-[#1E093B]', 'text-white', 'shadow');
        el.classList.add('text-gray-600', 'hover:bg-gray-100');
    });

    const activeEl = document.getElementById('tab-content-' + tabId);
    if (activeEl) {
        activeEl.classList.remove('hidden');
    }
    const btn = document.getElementById('tab-btn-' + tabId);
    if (btn) {
        btn.classList.add('bg-[#1E093B]', 'text-white', 'shadow');
        btn.classList.remove('text-gray-600', 'hover:bg-gray-100');
    }
}

// Initialize active tab from URL parameter (defaulting to Overview on fresh load/login)
const urlParams = new URLSearchParams(window.location.search);
const currentTab = urlParams.get('tab') || "{{ $tab ?? 'overview' }}";
switchTab(currentTab);

function filterByScheme(schemeId) {
    window.location.href = "{{ route($baseRoute ?? 'chitfunds.index') }}?tab=participants&scheme_id=" + schemeId;
}

// Modal Helpers
function closeParticipantModal() { document.getElementById('participantModal').classList.add('hidden'); }
function closeEditModal() { document.getElementById('editParticipantModal').classList.add('hidden'); }

// Searchable Combobox for Manual Payment
function showParticipantDropdown() {
    const list = document.getElementById('participant_dropdown_list');
    if (list) list.classList.remove('hidden');
}

function hideParticipantDropdown() {
    const list = document.getElementById('participant_dropdown_list');
    if (list) list.classList.add('hidden');
}

function toggleParticipantDropdown() {
    const list = document.getElementById('participant_dropdown_list');
    if (list) list.classList.toggle('hidden');
}

function filterParticipantDropdown(query) {
    showParticipantDropdown();
    const q = (query || '').toLowerCase().trim();
    const options = document.querySelectorAll('.participant-option');
    let visibleCount = 0;

    options.forEach(opt => {
        const text = opt.dataset.search || '';
        if (text.includes(q)) {
            opt.classList.remove('hidden');
            visibleCount++;
        } else {
            opt.classList.add('hidden');
        }
    });

    const noResult = document.getElementById('no_participant_found');
    if (noResult) {
        if (visibleCount === 0) {
            noResult.classList.remove('hidden');
        } else {
            noResult.classList.add('hidden');
        }
    }

    const clearBtn = document.getElementById('participant_clear_btn');
    if (clearBtn) {
        if (q.length > 0) {
            clearBtn.classList.remove('hidden');
        } else {
            clearBtn.classList.add('hidden');
        }
    }
}

let selectedParticipantPaidMonths = [];

function updateManualMonthOptions(autoPickNextUnpaid = true) {
    const sel = document.getElementById('manual_installment_number');
    if (!sel) return;

    let firstUnpaid = null;
    Array.from(sel.options).forEach(opt => {
        const mNum = Number(opt.value);
        const isPaid = selectedParticipantPaidMonths.includes(mNum);
        opt.text = isPaid ? `Month ${mNum} (✓ Already Paid)` : `Month ${mNum}`;
        if (!isPaid && firstUnpaid === null) {
            firstUnpaid = mNum;
        }
    });

    if (autoPickNextUnpaid && firstUnpaid !== null) {
        sel.value = String(firstUnpaid);
    }

    checkManualMonthPaidStatus();
}

function checkManualMonthPaidStatus() {
    const sel = document.getElementById('manual_installment_number');
    const errBox = document.getElementById('manualPayError');
    if (!sel || !errBox) return false;

    const mNum = Number(sel.value);
    if (selectedParticipantPaidMonths.includes(mNum)) {
        errBox.innerText = `The user has already paid the amount for Month ${mNum}! Please select an unpaid month.`;
        errBox.classList.remove('hidden');
        return true;
    }

    errBox.classList.add('hidden');
    return false;
}

function selectParticipantFromElement(opt) {
    if (!opt) return;
    let paidMonths = [];
    try {
        paidMonths = JSON.parse(opt.getAttribute('data-paid-months') || '[]').map(Number);
    } catch (e) {
        paidMonths = [];
    }
    selectParticipantFromList(
        opt.dataset.id,
        opt.dataset.name,
        opt.dataset.phone,
        opt.dataset.scheme,
        opt.dataset.monthly,
        paidMonths,
        true
    );
}

function selectParticipantFromList(id, name, phone, scheme, monthly, paidMonths = null, autoPickNextUnpaid = true) {
    document.getElementById('manual_participant_id').value = id;
    document.getElementById('participant_search_input').value = `${name} (${phone}) - ${scheme} (₹${Number(monthly).toLocaleString()}/mo)`;
    document.getElementById('manual_amount').value = monthly;

    if (Array.isArray(paidMonths)) {
        selectedParticipantPaidMonths = paidMonths.map(Number);
    } else {
        const opt = document.querySelector(`.participant-option[data-id="${id}"]`);
        try {
            selectedParticipantPaidMonths = opt ? JSON.parse(opt.getAttribute('data-paid-months') || '[]').map(Number) : [];
        } catch (e) {
            selectedParticipantPaidMonths = [];
        }
    }

    const clearBtn = document.getElementById('participant_clear_btn');
    if (clearBtn) clearBtn.classList.remove('hidden');

    hideParticipantDropdown();
    updateManualMonthOptions(autoPickNextUnpaid);
}

function clearSelectedParticipant() {
    document.getElementById('manual_participant_id').value = '';
    selectedParticipantPaidMonths = [];
    updateManualMonthOptions(false);

    const input = document.getElementById('participant_search_input');
    if (input) {
        input.value = '';
    }
    const amt = document.getElementById('manual_amount');
    if (amt) amt.value = '';
    
    const clearBtn = document.getElementById('participant_clear_btn');
    if (clearBtn) clearBtn.classList.add('hidden');

    filterParticipantDropdown('');
    hideParticipantDropdown();
}

// Close combobox when clicking outside
document.addEventListener('click', function(e) {
    const container = document.getElementById('participant_combobox_container');
    if (container && !container.contains(e.target)) {
        hideParticipantDropdown();
    }
    const trackingContainer = document.getElementById('tracking_combobox_container');
    if (trackingContainer && !trackingContainer.contains(e.target)) {
        hideTrackingDropdown();
    }
});

// ========================================================
// TRACKING MATRIX: CUSTOMER SEARCH & DROPDOWN SELECTION
// ========================================================
function showTrackingDropdown() {
    const list = document.getElementById('tracking_dropdown_list');
    if (list) list.classList.remove('hidden');
}

function hideTrackingDropdown() {
    const list = document.getElementById('tracking_dropdown_list');
    if (list) list.classList.add('hidden');
}

function toggleTrackingDropdown() {
    const list = document.getElementById('tracking_dropdown_list');
    if (list) {
        if (list.classList.contains('hidden')) {
            showTrackingDropdown();
            const input = document.getElementById('tracking_search_input');
            if (input) input.focus();
        } else {
            hideTrackingDropdown();
        }
    }
}

function onTrackingSearchInput(val) {
    const clearBtn = document.getElementById('tracking_clear_btn');
    if (clearBtn) {
        if (val && val.trim().length > 0) {
            clearBtn.classList.remove('hidden');
        } else {
            clearBtn.classList.add('hidden');
        }
    }

    showTrackingDropdown();
    filterTrackingDropdown(val);
    filterTrackingTableRows(val);
}

function filterTrackingDropdown(query) {
    const q = (query || '').toLowerCase().trim();
    const items = document.querySelectorAll('.tracking-dropdown-item');
    let visibleCount = 0;

    items.forEach(item => {
        const searchText = (item.getAttribute('data-search') || '').toLowerCase();
        if (!q || searchText.includes(q)) {
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.classList.add('hidden');
        }
    });

    const noMatch = document.getElementById('no_tracking_customer_found');
    if (noMatch) {
        if (visibleCount === 0) {
            noMatch.classList.remove('hidden');
        } else {
            noMatch.classList.add('hidden');
        }
    }
}

function filterTrackingTableRows(query) {
    const q = (query || '').toLowerCase().trim();
    const rows = document.querySelectorAll('.tracking-participant-row');
    let matchedCount = 0;

    rows.forEach(row => {
        const custName = (row.getAttribute('data-customer') || '').toLowerCase();
        const phone = (row.getAttribute('data-phone') || '').toLowerCase();
        const scheme = (row.getAttribute('data-scheme') || '').toLowerCase();
        const id = (row.getAttribute('data-id') || '').toLowerCase();
        const fullRowText = `${custName} ${phone} ${scheme} ${id}`;

        if (!q || fullRowText.includes(q)) {
            row.classList.remove('hidden');
            matchedCount++;
        } else {
            row.classList.add('hidden');
        }
    });

    const noRowMatch = document.getElementById('tracking-no-match-row');
    if (noRowMatch) {
        if (matchedCount === 0 && rows.length > 0) {
            noRowMatch.classList.remove('hidden');
        } else {
            noRowMatch.classList.add('hidden');
        }
    }
}

function selectTrackingCustomer(id, name) {
    const input = document.getElementById('tracking_search_input');
    if (input) input.value = name;

    const clearBtn = document.getElementById('tracking_clear_btn');
    if (clearBtn) clearBtn.classList.remove('hidden');

    hideTrackingDropdown();

    // Filter table rows specifically for this participant
    const rows = document.querySelectorAll('.tracking-participant-row');
    let foundRow = null;

    rows.forEach(row => {
        const rowId = row.getAttribute('data-id');
        if (String(rowId) === String(id)) {
            row.classList.remove('hidden');
            foundRow = row;
        } else {
            row.classList.add('hidden');
        }
    });

    const noRowMatch = document.getElementById('tracking-no-match-row');
    if (foundRow) {
        if (noRowMatch) noRowMatch.classList.add('hidden');
        foundRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        foundRow.classList.add('bg-amber-100/80');
        setTimeout(() => {
            foundRow.classList.remove('bg-amber-100/80');
        }, 1800);
    } else {
        // Participant exists in DB but on another pagination page: submit form to load directly
        const form = document.getElementById('trackingSearchForm');
        if (form) form.submit();
    }
}

function clearTrackingSearch(redirect = false) {
    const input = document.getElementById('tracking_search_input');
    if (input) input.value = '';

    const clearBtn = document.getElementById('tracking_clear_btn');
    if (clearBtn) clearBtn.classList.add('hidden');

    hideTrackingDropdown();
    filterTrackingDropdown('');
    filterTrackingTableRows('');

    const schemeFilter = document.querySelector('select[name="tracking_scheme_id"]');
    if (schemeFilter) schemeFilter.value = '';

    if (redirect || window.location.search.includes('tracking_search') || window.location.search.includes('tracking_scheme_id')) {
        window.location.href = "{{ route($baseRoute ?? 'chitfunds.index') }}?tab=tracking";
    }
}

function openManualPayModal(participantId, installmentNum) {
    document.getElementById('manualPayModal').classList.remove('hidden');
    const errBox = document.getElementById('manualPayError');
    if (errBox) errBox.classList.add('hidden');
    const btn = document.getElementById('manualSubmitBtn');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = 'Record & Verify Payment';
    }
    if (participantId) {
        const opt = document.querySelector(`.participant-option[data-id="${participantId}"]`);
        if (opt) {
            let paidMonths = [];
            try {
                paidMonths = JSON.parse(opt.getAttribute('data-paid-months') || '[]').map(Number);
            } catch (e) {}
            selectParticipantFromList(participantId, opt.dataset.name, opt.dataset.phone, opt.dataset.scheme, opt.dataset.monthly, paidMonths, !installmentNum);
        } else {
            document.getElementById('manual_participant_id').value = participantId;
        }
    } else {
        clearSelectedParticipant();
    }
    if (installmentNum) {
        const instSel = document.getElementById('manual_installment_number');
        if (instSel) instSel.value = installmentNum;
        checkManualMonthPaidStatus();
    }
    const txnInput = document.getElementById('manual_txn_id');
    if (txnInput) {
        txnInput.value = 'REC-' + Math.floor(100000 + Math.random() * 900000);
    }
}
function closeManualPayModal() { document.getElementById('manualPayModal').classList.add('hidden'); }

// View Details Modal
async function viewParticipant(id) {
    document.getElementById('participantModal').classList.remove('hidden');
    const content = document.getElementById('det_content');
    content.innerHTML = '<div class="text-center py-6 text-gray-500">Loading details...</div>';

    try {
        const res = await fetch("/chitfunds/participant/" + id);
        const data = await res.json();
        if (data.success) {
            const p = data.participant;
            document.getElementById('det_customer_name').innerText = p.customer_name;
            document.getElementById('det_phone').innerText = '📞 ' + p.customer_phone + ' • Member #CF-' + String(p.id).padStart(4, '0');

            let instHtml = '';
            data.installments.forEach(ins => {
                const color = ins.status === 'paid' ? 'bg-emerald-100 text-emerald-800' : (ins.status === 'overdue' ? 'bg-rose-100 text-rose-800' : 'bg-yellow-100 text-yellow-800');
                const actionBtn = ins.status === 'paid'
                    ? `<button type="button" onclick="toggleMonthStatus(${p.id}, ${ins.installment_number}, 'pending')" class="mt-1 text-[10px] text-amber-700 hover:text-rose-700 font-bold block hover:underline">↺ Set Pending</button>`
                    : `<button type="button" onclick="toggleMonthStatus(${p.id}, ${ins.installment_number}, 'paid')" class="mt-1 text-[10px] bg-emerald-600 hover:bg-emerald-700 text-white px-2 py-0.5 rounded font-black block shadow-sm">✓ Mark Paid</button>`;

                instHtml += `
                    <div class="p-2.5 rounded-xl border border-gray-200 bg-gray-50 flex items-center justify-between">
                        <div>
                            <span class="font-bold text-gray-900">Month ${ins.installment_number}</span>
                            <span class="text-[10px] text-gray-500 block">Due: ${ins.due_date ? ins.due_date.substring(0,10) : ''}</span>
                            ${actionBtn}
                        </div>
                        <div class="text-right">
                            <span class="font-black text-gray-900">₹${Number(ins.amount).toLocaleString()}</span>
                            <span class="block px-2 py-0.2 rounded text-[9px] font-black uppercase ${color}">${ins.status}</span>
                        </div>
                    </div>
                `;
            });

            content.innerHTML = `
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 bg-purple-50 rounded-2xl border border-purple-100">
                    <div><span class="text-gray-500">Scheme</span><div class="font-bold text-gray-900">${p.scheme ? p.scheme.name : 'N/A'}</div></div>
                    <div><span class="text-gray-500">Monthly</span><div class="font-bold text-gray-900">₹${Number(p.monthly_installment).toLocaleString()}</div></div>
                    <div><span class="text-gray-500">Total Paid</span><div class="font-black text-emerald-700">₹${Number(p.total_paid).toLocaleString()}</div></div>
                    <div><span class="text-gray-500">Bonus</span><div class="font-bold text-amber-700">+₹${Number(p.bonus_amount).toLocaleString()}</div></div>
                </div>

                <div class="p-3 rounded-xl bg-gray-50 border border-gray-200 text-xs text-gray-700">
                    <span class="font-bold text-gray-900">📍 Delivery Address:</span>
                    <span>${[p.customer_address, p.customer_city, p.customer_state, p.customer_pincode].filter(Boolean).join(', ') || 'Not provided'}</span>
                </div>

                <div>
                    <h4 class="font-bold text-gray-900 mb-2">Installment Statuses (${p.installments_completed}/8 Paid)</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">${instHtml}</div>
                </div>

                ${(data.payments && data.payments.length > 0) ? `
                <div>
                    <h4 class="font-bold text-gray-900 mb-2">Submitted Payments &amp; Screenshots (${data.payments.length})</h4>
                    <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                        ${data.payments.map(pmt => `
                            <div class="p-2.5 rounded-xl border border-gray-200 bg-white flex items-center justify-between gap-2">
                                <div>
                                    <div class="font-bold text-gray-900">Month ${pmt.installment_number} • ₹${Number(pmt.amount).toLocaleString()}</div>
                                    <div class="text-[11px] text-gray-600">UTR: <span class="font-mono font-bold">${pmt.transaction_id}</span> ${pmt.upi_id ? '• UPI: ' + pmt.upi_id : ''}</div>
                                    <span class="inline-block mt-0.5 px-2 py-0.2 rounded text-[9px] font-black uppercase ${pmt.status === 'verified' ? 'bg-emerald-100 text-emerald-800' : (pmt.status === 'pending' ? 'bg-amber-100 text-amber-900' : 'bg-rose-100 text-rose-800')}">${pmt.status}</span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    ${pmt.screenshot_url ? `<a href="${pmt.screenshot_url}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 bg-purple-50 text-purple-800 border border-purple-200 rounded-lg font-bold text-[10px]">🖼️ Screenshot</a>` : ''}
                                    ${pmt.status === 'pending' ? `<button type="button" onclick="askVerifyPayment({id:${pmt.id},customer_name:${JSON.stringify(p.customer_name || 'Customer')},scheme:${JSON.stringify(p.scheme ? p.scheme.name : 'Savings Plan')},month:${pmt.installment_number},amount:${JSON.stringify(Number(pmt.amount).toFixed(2))}})" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-[10px]">✓ Verify & Mark Paid</button>` : ''}
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>` : ''}

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <button type="button" onclick="askDeleteParticipant(${p.id}, '${p.customer_name.replace(/'/g, "\\'")}', '${p.customer_phone}', '${(p.scheme ? p.scheme.name : 'Plan').replace(/'/g, "\\'")}', '${Number(p.total_paid).toLocaleString()}', '${p.installments_completed}/8')" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-xl text-xs transition flex items-center gap-1.5 shadow-sm">
                        <i class="fas fa-trash"></i> Delete This Customer
                    </button>
                    <button type="button" onclick="closeParticipantModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">
                        Close
                    </button>
                </div>
            `;
        }
    } catch (err) {
        content.innerHTML = '<div class="text-red-500 py-4 text-center">Failed to load details.</div>';
    }
}

// Edit Participant
function editParticipantFromElement(button) {
    try {
        const data = JSON.parse(button.getAttribute('data-participant') || '{}');
        editParticipant(
            data.id,
            data.name || '',
            data.phone || '',
            data.email || '',
            data.city || '',
            data.state || '',
            data.pincode || '',
            data.status || 'active',
            data.address || '',
            data.notes || ''
        );
    } catch (e) {
        console.error('Failed to parse participant data:', e);
    }
}

function editParticipant(id, name, phone, email, city, state, pincode, status, address = '', notes = '') {
    document.getElementById('edit_part_id').value = id;
    document.getElementById('edit_name').value = name || '';
    document.getElementById('edit_phone').value = phone || '';
    document.getElementById('edit_email').value = email || '';
    document.getElementById('edit_address').value = address || '';
    document.getElementById('edit_city').value = city || '';
    document.getElementById('edit_state').value = state || '';
    document.getElementById('edit_pincode').value = pincode || '';
    document.getElementById('edit_status').value = status || 'active';
    document.getElementById('edit_notes').value = notes || '';
    document.getElementById('editParticipantModal').classList.remove('hidden');
}

async function submitEditParticipant(e) {
    e.preventDefault();
    const id = document.getElementById('edit_part_id').value;
    const form = document.getElementById('editPartForm');
    const formData = new FormData(form);

    try {
        const res = await fetch("/chitfunds/participant/" + id + "/update", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        const data = await res.json();
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert(data.message || 'Update failed');
        }
    } catch (err) {
        alert('Server error while saving.');
    }
}

// Screenshot Preview Modal Helpers
function openPaymentScreenshotModal(el) {
    try {
        const d = JSON.parse(el.getAttribute('data-payment') || '{}');
        document.getElementById('psm_subtitle').innerText = `${d.member_id || ''} • #PAY-${d.id || ''}`;
        document.getElementById('psm_img').src = d.screenshot_url || '';
        document.getElementById('psm_img_link').href = d.screenshot_url || '#';
        document.getElementById('psm_open_full').href = d.screenshot_url || '#';
        document.getElementById('psm_customer').innerText = d.customer_name || 'Customer';
        document.getElementById('psm_phone').innerText = d.customer_phone || '—';
        document.getElementById('psm_scheme').innerText = d.scheme || 'Savings Plan';
        document.getElementById('psm_month').innerText = `Month ${d.month || ''} of 8`;
        document.getElementById('psm_amount').innerText = `₹${d.amount || '0.00'}`;
        document.getElementById('psm_upi').innerText = d.upi_id || 'N/A';
        document.getElementById('psm_utr').innerText = d.transaction_id || 'N/A';
        document.getElementById('psm_date').innerText = d.created_at || '—';

        const notesWrap = document.getElementById('psm_notes_wrap');
        const notesEl = document.getElementById('psm_notes');
        if (d.notes) {
            notesEl.innerText = d.notes;
            notesWrap.classList.remove('hidden');
        } else {
            notesWrap.classList.add('hidden');
        }

        const badge = document.getElementById('psm_status_badge');
        badge.innerText = d.status === 'verified' ? '✓ Paid / Verified' : (d.status === 'pending' ? '⏳ Pending Verification' : '✕ Rejected');
        badge.className = 'font-black uppercase ' + (d.status === 'verified' ? 'text-emerald-700' : (d.status === 'pending' ? 'text-amber-700' : 'text-rose-700'));

        const vBtn = document.getElementById('psm_verify_btn');
        const rBtn = document.getElementById('psm_reject_btn');
        if (d.status === 'pending') {
            vBtn.classList.remove('hidden');
            rBtn.classList.remove('hidden');
            vBtn.onclick = () => askVerifyPayment(d);
            rBtn.onclick = () => rejectPayment(d.id);
        } else {
            vBtn.classList.add('hidden');
            rBtn.classList.add('hidden');
        }

        document.getElementById('paymentScreenshotModal').classList.remove('hidden');
    } catch (e) {
        console.error('Failed to open screenshot modal', e);
    }
}

function closePaymentScreenshotModal() {
    document.getElementById('paymentScreenshotModal').classList.add('hidden');
}

// Verify / Reject Payments
function askVerifyPaymentFromElement(el) {
    try {
        const d = JSON.parse(el.getAttribute('data-payment') || '{}');
        askVerifyPayment(d);
    } catch (e) {
        console.error('Failed to parse payment data', e);
    }
}

function askVerifyPayment(d) {
    pendingStatusChange = {
        mode: 'verify_payment',
        paymentId: d.id,
        installmentNum: d.month,
        customerName: d.customer_name || 'Customer',
        schemeName: d.scheme || 'Savings Plan',
        amount: d.amount || '0.00',
        targetStatus: 'paid',
    };

    populateConfirmStatusModal(
        pendingStatusChange.customerName,
        pendingStatusChange.schemeName,
        pendingStatusChange.installmentNum,
        pendingStatusChange.amount,
        'paid',
        'Verify & Mark Payment as Paid',
        `Confirm Month ${pendingStatusChange.installmentNum} payment receipt and mark as PAID?`
    );
    document.getElementById('confirmStatusModal').classList.remove('hidden');
}

async function verifyPayment(id) {
    try {
        const res = await fetch("/chitfunds/payment/" + id + "/verify", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        const data = await res.json();
        if (data.success) {
            showToast(data.message || 'Payment verified & marked as PAID!');
            try { localStorage.setItem('admin_chit_active_tab', 'payment-details'); } catch(ex) {}
            window.location.href = "{{ route($baseRoute ?? 'chitfunds.index') }}?tab=payment-details";
        } else {
            alert(data.message || 'Verification failed.');
        }
    } catch (e) {
        alert('Verification failed.');
    }
}

async function rejectPayment(id) {
    const reason = prompt('Enter rejection reason:');
    if (reason === null) return;
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('notes', reason);

    try {
        const res = await fetch("/chitfunds/payment/" + id + "/reject", {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const data = await res.json();
        alert(data.message);
        if (data.success) {
            try { localStorage.setItem('admin_chit_active_tab', 'payment-details'); } catch(ex) {}
            window.location.href = "{{ route($baseRoute ?? 'chitfunds.index') }}?tab=payment-details";
        }
    } catch (e) {
        alert('Action failed.');
    }
}

// Submit Manual Payment
async function submitManualPayment(e) {
    e.preventDefault();
    const btn = document.getElementById('manualSubmitBtn');
    const errBox = document.getElementById('manualPayError');
    if (errBox) errBox.classList.add('hidden');

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Recording & Verifying...';

    const form = document.getElementById('manualPayForm');
    const participantId = document.getElementById('manual_participant_id').value;
    if (!participantId) {
        if (errBox) {
            errBox.innerText = 'Please search and select a customer from the dropdown list.';
            errBox.classList.remove('hidden');
        } else {
            alert('Please select a customer.');
        }
        btn.disabled = false;
        btn.innerHTML = 'Record & Verify Payment';
        document.getElementById('participant_search_input').focus();
        showParticipantDropdown();
        return;
    }

    if (checkManualMonthPaidStatus()) {
        btn.disabled = false;
        btn.innerHTML = 'Record & Verify Payment';
        const instSel = document.getElementById('manual_installment_number');
        if (instSel) instSel.focus();
        return;
    }

    const formData = new FormData(form);

    try {
        const res = await fetch("{{ route('chitfunds.payment.manual') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        const data = await res.json();
        if (data.success) {
            btn.innerHTML = '✓ Success! Redirecting...';
            closeManualPayModal();
            showToast(data.message || 'Payment recorded successfully!');

            try {
                localStorage.setItem('admin_chit_active_tab', 'tracking');
            } catch(ex) {}

            // Cleanly redirect to Tab 4 (8-Month Tracking Matrix)
            window.location.href = "{{ route($baseRoute ?? 'chitfunds.index') }}?tab=tracking";
            return;
        } else {
            const errMsg = data.message || 'Payment submission failed. Please verify inputs.';
            if (errBox) {
                errBox.innerText = errMsg;
                errBox.classList.remove('hidden');
            } else {
                alert(errMsg);
            }
        }
    } catch (err) {
        if (errBox) {
            errBox.innerText = 'Server error recording payment. Please try again.';
            errBox.classList.remove('hidden');
        } else {
            alert('Server error.');
        }
    } finally {
        btn.disabled = false;
        btn.innerHTML = 'Record & Verify Payment';
    }
}

// Toggle Offer Delivery
async function toggleOffer(id, offerType) {
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('offer_type', offerType);

    try {
        const res = await fetch("/chitfunds/offers/" + id + "/toggle", {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message);
        }
    } catch (e) {
        alert('Error updating offer status.');
    }
}

// Confirmation Modal State & Handlers
let pendingStatusChange = null;

function populateConfirmStatusModal(customerName, schemeName, installmentNum, amount, targetStatus, customTitle = null, customSubtitle = null) {
    document.getElementById('confirmModalCustomer').innerText = customerName || 'Customer';
    document.getElementById('confirmModalScheme').innerText = schemeName || 'Savings Plan';
    document.getElementById('confirmModalMonth').innerText = 'Month ' + installmentNum + ' of 8';
    document.getElementById('confirmModalAmount').innerText = '₹' + amount;
    document.getElementById('confirmModalDate').innerText = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });

    const btn = document.getElementById('confirmStatusModalBtn');
    const title = document.getElementById('confirmModalTitle');
    const subtitle = document.getElementById('confirmModalSubtitle');
    const iconContainer = document.getElementById('confirmModalIconContainer');
    const icon = document.getElementById('confirmModalIcon');
    const notice = document.getElementById('confirmModalNotice');

    if (targetStatus === 'paid') {
        title.innerText = customTitle || 'Confirm Installment Payment';
        subtitle.innerText = customSubtitle || `Are you sure you want to mark Month ${installmentNum} as PAID?`;
        iconContainer.className = 'w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 mx-auto flex items-center justify-center text-2xl mb-4 shadow-sm';
        icon.className = 'fas fa-check-circle';
        btn.className = 'w-1/2 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-lg shadow-emerald-600/30 transition flex items-center justify-center gap-1.5';
        btn.innerHTML = '<span>✓ Confirm & Mark Paid</span>';
        notice.classList.remove('hidden');
    } else {
        title.innerText = 'Reset to Pending';
        subtitle.innerText = `Are you sure you want to reset Month ${installmentNum} back to PENDING?`;
        iconContainer.className = 'w-16 h-16 rounded-2xl bg-amber-100 text-amber-600 mx-auto flex items-center justify-center text-2xl mb-4 shadow-sm';
        icon.className = 'fas fa-undo';
        btn.className = 'w-1/2 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl text-xs shadow-lg shadow-amber-600/30 transition flex items-center justify-center gap-1.5';
        btn.innerHTML = '<span>Reset to Pending</span>';
        notice.classList.add('hidden');
    }
}

function askToggleStatus(participantId, installmentNum, customerName, schemeName, amount, targetStatus) {
    pendingStatusChange = {
        mode: 'toggle_status',
        participantId: participantId,
        installmentNum: installmentNum,
        customerName: customerName,
        schemeName: schemeName,
        amount: amount,
        targetStatus: targetStatus
    };

    populateConfirmStatusModal(customerName, schemeName, installmentNum, amount, targetStatus);
    document.getElementById('confirmStatusModal').classList.remove('hidden');
}

function closeConfirmStatusModal() {
    document.getElementById('confirmStatusModal').classList.add('hidden');
    pendingStatusChange = null;
}

async function executeStatusChange() {
    if (!pendingStatusChange) return;
    const { mode, paymentId, participantId, installmentNum, targetStatus, customerName, schemeName, amount } = pendingStatusChange;
    const btn = document.getElementById('confirmStatusModalBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating & Sending WhatsApp...';

    if (mode === 'verify_payment' && paymentId) {
        await verifyPayment(paymentId);
    } else {
        await toggleMonthStatus(participantId, installmentNum, targetStatus, customerName, schemeName, amount);
    }
    closeConfirmStatusModal();
    btn.disabled = false;
}

// Quick toggle installment paid / pending status directly from admin panel
async function toggleMonthStatus(participantId, installmentNum, targetStatus, customerName = '', schemeName = '', amount = '') {
    try {
        const res = await fetch("{{ route('chitfunds.installment.toggle') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                participant_id: participantId,
                installment_number: installmentNum,
                target_status: targetStatus
            })
        });

        const data = await res.json();
        if (data.success) {
            // Update cell in Tab 4 in-place with payment date
            const cell = document.getElementById(`cell-${participantId}-${installmentNum}`);
            if (cell) {
                const safeCust = (customerName || '').replace(/'/g, "\\'");
                const safeScheme = (schemeName || '').replace(/'/g, "\\'");
                if (targetStatus === 'paid') {
                    const paidDate = data.paid_at || new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                    cell.innerHTML = `
                        <div class="inline-flex flex-col items-center">
                            <button onclick="askToggleStatus(${participantId}, ${installmentNum}, '${safeCust}', '${safeScheme}', '${amount}', 'pending')" class="inline-block px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 hover:bg-rose-100 hover:text-rose-800 transition shadow-sm" title="Click to reset to Pending">
                                ✓ Paid
                            </button>
                            <span class="text-[9px] text-gray-500 font-semibold mt-0.5 whitespace-nowrap">${paidDate}</span>
                        </div>
                    `;
                } else {
                    cell.innerHTML = `
                        <button onclick="askToggleStatus(${participantId}, ${installmentNum}, '${safeCust}', '${safeScheme}', '${amount}', 'paid')" class="inline-block px-2 py-0.5 rounded-full text-[10px] font-black bg-yellow-100 text-yellow-800 hover:bg-emerald-600 hover:text-white transition shadow-sm" title="Click to mark as PAID">
                            + Pay
                        </button>
                    `;
                }
            }

            // Remove from pending table if visible
            const pendingRow = document.getElementById(`pending-row-${participantId}-${installmentNum}`);
            if (pendingRow) pendingRow.remove();

            // Update Total Paid and Remaining in Tab 4
            const paidEl = document.getElementById(`tp-paid-${participantId}`);
            if (paidEl && data.total_paid !== undefined) {
                paidEl.innerText = '₹' + Number(data.total_paid).toLocaleString();
            }
            const remEl = document.getElementById(`tp-remaining-${participantId}`);
            if (remEl && data.pending_amount !== undefined) {
                remEl.innerText = '₹' + Number(data.pending_amount).toLocaleString();
            }

            // Keep tab state as tracking in localStorage and URL
            try {
                localStorage.setItem('admin_chit_active_tab', 'tracking');
                const url = new URL(window.location.href);
                url.searchParams.set('tab', 'tracking');
                window.history.replaceState({ tab: 'tracking' }, '', url.toString());
            } catch(e) {}

            // If participant modal is open, refresh it in-place
            const modal = document.getElementById('participantModal');
            if (modal && !modal.classList.contains('hidden')) {
                viewParticipant(participantId);
            }

            showToast(data.message || 'Status updated successfully!');
        } else {
            alert(data.message || 'Action failed.');
        }
    } catch (err) {
        alert('Server error updating installment status.');
    }
}

// ========================================================
// DELETE PARTICIPANT: MODAL & CASADING LOGIC
// ========================================================
let pendingDeleteParticipant = null;

function askDeleteParticipant(id, name, phone, scheme, paid, progress) {
    pendingDeleteParticipant = {
        id: id,
        name: name || 'Customer',
        phone: phone || '',
        scheme: scheme || 'Scheme Plan',
        paid: paid || '0',
        progress: progress || '0/8'
    };

    const formattedId = '#CF-' + String(id).padStart(4, '0');
    const custEl = document.getElementById('deleteModalCustomer');
    const idEl = document.getElementById('deleteModalId');
    const phoneEl = document.getElementById('deleteModalPhone');
    const schemeEl = document.getElementById('deleteModalScheme');
    const paidEl = document.getElementById('deleteModalPaid');

    if (custEl) custEl.innerText = pendingDeleteParticipant.name;
    if (idEl) idEl.innerText = formattedId;
    if (phoneEl) phoneEl.innerText = pendingDeleteParticipant.phone ? '📞 ' + pendingDeleteParticipant.phone : '—';
    if (schemeEl) schemeEl.innerText = pendingDeleteParticipant.scheme;
    if (paidEl) paidEl.innerText = '₹' + pendingDeleteParticipant.paid + ' (' + pendingDeleteParticipant.progress + ' Paid)';

    const btn = document.getElementById('confirmDeleteModalBtn');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-trash-alt"></i> <span>Confirm & Delete</span>';
    }

    const modal = document.getElementById('confirmDeleteModal');
    if (modal) modal.classList.remove('hidden');
}

function closeConfirmDeleteModal() {
    const modal = document.getElementById('confirmDeleteModal');
    if (modal) modal.classList.add('hidden');
    pendingDeleteParticipant = null;
}

// Fallback compatibility for any direct deleteParticipant calls
function deleteParticipant(id, name) {
    askDeleteParticipant(id, name);
}

// Execute Participant Deletion via AJAX
async function executeDeleteParticipant() {
    if (!pendingDeleteParticipant) return;
    const { id } = pendingDeleteParticipant;
    const formattedId = '#CF-' + String(id).padStart(4, '0');
    const btn = document.getElementById('confirmDeleteModalBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Deleting...</span>';
    }

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');

    try {
        const res = await fetch("/chitfunds/participant/" + id + "/delete", {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await res.json();
        if (data.success) {
            // Remove table rows from DOM immediately
            const pRow = document.getElementById('part-row-' + id);
            if (pRow) pRow.remove();
            const tRow = document.getElementById('tracking-row-' + id);
            if (tRow) tRow.remove();

            closeConfirmDeleteModal();
            closeParticipantModal();
            showToast(data.message || `Customer ${formattedId} deleted from Chit Funds.`);

            // Reload active tab smoothly to update participant counters & stats
            setTimeout(() => {
                const activeTab = localStorage.getItem('admin_chit_active_tab') || 'participants';
                window.location.href = "{{ route($baseRoute ?? 'chitfunds.index') }}?tab=" + encodeURIComponent(activeTab);
            }, 600);
        } else {
            alert(data.message || 'Failed to delete customer.');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-trash-alt"></i> <span>Confirm & Delete</span>';
            }
        }
    } catch (err) {
        console.error('Delete error:', err);
        alert('Server error while deleting customer. Please verify connection and try again.');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-trash-alt"></i> <span>Confirm & Delete</span>';
        }
    }
}

// Lightweight Toast notification helper
function showToast(msg) {
    let toast = document.getElementById('admin-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'admin-toast';
        toast.className = 'fixed bottom-6 right-6 z-50 bg-[#1E093B] text-white px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-3 text-xs font-bold border border-white/20 transition-all duration-300 transform translate-y-10 opacity-0 pointer-events-none';
        document.body.appendChild(toast);
    }
    toast.innerHTML = `<span class="text-emerald-400 text-base">✓</span> <span>${msg}</span>`;
    toast.classList.remove('translate-y-10', 'opacity-0', 'pointer-events-none');
    setTimeout(() => {
        toast.classList.add('translate-y-10', 'opacity-0', 'pointer-events-none');
    }, 4500);
}

// ========================================================
// CLEAR ALL INSTALLMENT TRANSACTIONS
// ========================================================
function askClearAllPayments() {
    const btn = document.getElementById('confirmClearAllBtn');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-trash-alt"></i> <span>Confirm & Clear All</span>';
    }
    const modal = document.getElementById('confirmClearAllModal');
    if (modal) modal.classList.remove('hidden');
}

function closeConfirmClearAllModal() {
    const modal = document.getElementById('confirmClearAllModal');
    if (modal) modal.classList.add('hidden');
}

async function executeClearAllPayments() {
    const btn = document.getElementById('confirmClearAllBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Clearing...</span>';
    }

    try {
        const res = await fetch("{{ route('chitfunds.payments.clear-all') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await res.json();
        if (data.success) {
            const recentBody = document.getElementById('recentTransactionsBody');
            if (recentBody) {
                recentBody.innerHTML = '<p class="text-xs text-gray-500 text-center py-6">No recent transactions recorded.</p>';
            }
            const clearRecentBtn = document.getElementById('clearAllRecentBtn');
            if (clearRecentBtn) clearRecentBtn.remove();
            const clearPaymentsBtn = document.getElementById('clearAllPaymentsBtn');
            if (clearPaymentsBtn) clearPaymentsBtn.remove();

            closeConfirmClearAllModal();
            showToast(data.message || 'All installment transactions cleared.');

            setTimeout(() => {
                const activeTab = localStorage.getItem('admin_chit_active_tab') || 'overview';
                window.location.href = "{{ route($baseRoute ?? 'chitfunds.index') }}?tab=" + encodeURIComponent(activeTab);
            }, 600);
        } else {
            alert(data.message || 'Failed to clear installment transactions.');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-trash-alt"></i> <span>Confirm & Clear All</span>';
            }
        }
    } catch (err) {
        console.error('Clear all error:', err);
        alert('Server error while clearing installment transactions.');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-trash-alt"></i> <span>Confirm & Clear All</span>';
        }
    }
}
</script>
@endsection

