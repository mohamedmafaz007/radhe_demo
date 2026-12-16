@extends('layouts.app')

@section('title', 'My Chit Funds Dashboard - Radhe Crackers')

@section('content')
<div class="bg-gray-50 min-h-screen py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Top Header & Breadcrumb -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
            <div>
                <nav class="text-xs text-gray-500 mb-2">
                    <a href="{{ route('home') }}" class="hover:underline">Home</a> &gt; 
                    <a href="{{ route('chit-funds.index') }}" class="hover:underline">Chit Funds</a> &gt; 
                    <span class="text-gray-900 font-bold">My Dashboard</span>
                </nav>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-[#1E093B]">Chit Funds Savings Dashboard</h1>
                <p class="text-xs sm:text-sm text-gray-600 mt-1">Track your monthly installments, bonuses, and festival cracker benefits</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('chit-funds.index') }}" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow transition">
                    <span>+ Join Another Scheme</span>
                </a>
            </div>
        </div>

        @if($participants->isEmpty())
        <!-- Guest / No Active Scheme State -->
        <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-xl border border-gray-100 text-center max-w-2xl mx-auto">
            <div class="w-20 h-20 bg-amber-100 text-amber-600 rounded-3xl flex items-center justify-center text-4xl mx-auto mb-4">
                🪙
            </div>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Look Up Your Savings Scheme</h3>
            <p class="text-gray-600 text-sm mb-6">Enter your 10-digit registered mobile number below to access your installment tracking & payment history.</p>

            <form action="{{ route('chit-funds.dashboard') }}" method="GET" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto mb-6">
                <input type="tel" name="phone" required maxlength="10" pattern="[0-9]{10}" placeholder="Enter 10-digit mobile number" value="{{ $searchPhone ?? '' }}" class="flex-1 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm">
                <button type="submit" class="px-6 py-3 bg-[#1E093B] hover:bg-[#3B156C] text-white font-bold text-sm rounded-xl shadow transition">
                    View Dashboard
                </button>
            </form>

            <div class="pt-6 border-t border-gray-100 text-xs text-gray-500">
                Haven't joined yet? <a href="{{ route('chit-funds.index') }}#scheme-plans" class="text-amber-600 font-bold hover:underline">Explore our 8-month plans starting at ₹333/month →</a>
            </div>
        </div>
        @else

        <!-- Participant Schemes Loop -->
        <div class="space-y-8 sm:space-y-12">
            @foreach($participants as $part)
            <div class="bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden">
                <!-- Scheme Card Header -->
                <div class="p-5 sm:p-8 bg-gradient-to-r from-[#1E093B] via-[#2B0E4E] to-[#B67121] text-white">
                    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-5 sm:gap-6">
                        <div class="w-full lg:w-auto">
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-2">
                                <span class="bg-amber-400 text-gray-950 font-black text-[11px] sm:text-xs px-2.5 sm:px-3 py-1 rounded-full uppercase tracking-wider">
                                    {{ $part->scheme->name ?? 'Plan' }}
                                </span>
                                <span class="bg-white/10 text-white font-semibold text-[11px] sm:text-xs px-2.5 sm:px-3 py-1 rounded-full border border-white/20">
                                    Member ID: #CF-{{ str_pad($part->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="px-2.5 sm:px-3 py-1 rounded-full text-[11px] sm:text-xs font-bold uppercase {{ $part->status === 'completed' ? 'bg-emerald-500 text-white' : 'bg-blue-500/80 text-white' }}">
                                    {{ $part->status === 'completed' ? '🎉 Scheme Completed' : '⚡ ' . ucfirst($part->status) }}
                                </span>
                            </div>
                            <h2 class="text-xl sm:text-3xl font-extrabold text-white">
                                {{ $part->customer_name }}
                            </h2>
                            <p class="text-xs sm:text-sm text-amber-200 mt-1 break-words">
                                📞 {{ $part->customer_phone }} • Joined on {{ $part->joining_date->format('d M, Y') }} • Collection by End of September
                            </p>
                        </div>

                        <!-- Highlights Box (Mobile 2-Column + Full Button / Desktop Inline) -->
                        <div class="w-full lg:w-auto bg-white/10 backdrop-blur-md p-3.5 sm:p-4 rounded-2xl border border-white/15">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
                                <div class="grid grid-cols-2 gap-3 divide-x divide-white/20 sm:flex sm:items-center sm:gap-4 sm:divide-x-0">
                                    <div class="pr-2 sm:pr-0">
                                        <div class="text-[10px] sm:text-[11px] text-amber-200 uppercase font-bold tracking-wide">Total Cracker Benefit</div>
                                        <div class="text-xl sm:text-3xl font-black text-yellow-300">₹{{ number_format($part->total_benefit, 0) }}</div>
                                    </div>
                                    <div class="pl-3 sm:pl-0 sm:border-l sm:border-white/20 sm:pl-4">
                                        <div class="text-[10px] sm:text-[11px] text-emerald-200 uppercase font-bold tracking-wide">Includes Bonus</div>
                                        <div class="text-base sm:text-lg font-bold text-emerald-300">+₹{{ number_format($part->bonus_amount, 0) }}</div>
                                    </div>
                                </div>
                                <div class="hidden sm:block h-10 w-px bg-white/20"></div>
                                <div class="w-full sm:w-auto pt-1 sm:pt-0">
                                    <a href="{{ route('chit-funds.payment', $part->id) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-yellow-400 hover:bg-yellow-300 text-gray-950 font-extrabold text-xs px-4 py-2.5 rounded-xl shadow-lg transition">
                                        <span>📱 Open Payment & QR</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar Component -->
                    <div class="mt-6 sm:mt-8 pt-5 sm:pt-6 border-t border-white/15">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-1.5 text-xs sm:text-sm mb-2 font-semibold">
                            <span>Installments Completed: <strong class="text-yellow-300 text-sm sm:text-base">{{ $part->installments_completed }} / 8</strong></span>
                            <span class="text-white/90">Paid: <strong>₹{{ number_format($part->total_paid, 0) }}</strong> of ₹{{ number_format($part->total_scheme_amount, 0) }} ({{ $part->progress_percent }}%)</span>
                        </div>
                        <div class="w-full h-3 sm:h-3.5 bg-black/40 rounded-full overflow-hidden p-0.5 border border-white/20">
                            <div class="h-full bg-gradient-to-r from-amber-400 to-yellow-300 rounded-full transition-all duration-700 shadow" style="width: {{ $part->progress_percent }}%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Special Offers Claim Badges -->
                <div class="p-3.5 sm:px-8 bg-amber-50/70 border-b border-amber-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2.5 sm:gap-4">
                    <div class="flex items-start sm:items-center gap-2.5">
                        <span class="text-lg sm:text-xl flex-shrink-0">📅</span>
                        <div class="text-xs">
                            <span class="font-bold text-gray-900">Free 2028 Calendar:</span>
                            <span class="font-semibold text-emerald-700 block sm:inline sm:ml-1">
                                {{ $part->calendar_offer_delivered ? '✅ Delivered / Collected' : '🎁 Guaranteed (Ready with your Cracker parcel)' }}
                            </span>
                        </div>
                    </div>

                    @if($part->is_first_ten_offer)
                    <div class="flex items-start sm:items-center gap-2.5">
                        <span class="text-lg sm:text-xl flex-shrink-0">🎆</span>
                        <div class="text-xs">
                            <span class="font-bold text-gray-900">First 10 Booking Offer:</span>
                            <span class="font-semibold text-purple-700 block sm:inline sm:ml-1">
                                {{ $part->first_ten_offer_delivered ? '✅ 1 Free 30-Shot Delivered' : '⭐ 1 Free 30-Shot Aerial Box Reserved!' }}
                            </span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- 8 Months Schedule Grid -->
                <div class="p-4 sm:p-8">
                    <h3 class="text-base sm:text-lg font-extrabold text-gray-900 mb-4 flex items-center gap-2">
                        <span>🗓️</span>
                        <span>8-Month Installment Schedule</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-8">
                        @foreach($part->installments as $inst)
                        @php
                            $isPaid = ($inst->status === 'paid' || (float)$inst->amount_paid >= (float)$inst->amount);
                            $pendingApproval = (!$isPaid)
                                ? $part->payments->where('installment_number', $inst->installment_number)->firstWhere('status', 'pending')
                                : null;
                            $isUnlocked = $inst->isUnlocked();
                            $isOverdue = (!$isPaid && !$pendingApproval && $inst->due_date && \Carbon\Carbon::today()->gt($inst->due_date));
                        @endphp
                        <div class="rounded-2xl p-4 border transition-all {{ $isPaid ? 'bg-emerald-50/60 border-emerald-300 shadow-sm' : ($pendingApproval ? 'bg-amber-50/70 border-2 border-amber-300 shadow-sm' : ($isUnlocked ? ($isOverdue ? 'bg-rose-50/50 border-2 border-rose-400 shadow-md ring-2 ring-rose-300/20' : 'bg-white border-2 border-amber-400 shadow-md ring-2 ring-amber-300/20') : 'bg-gray-50/80 border-gray-200 opacity-70')) }}">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-black {{ $isUnlocked && !$isPaid ? ($isOverdue ? 'text-rose-900' : 'text-amber-900') : 'text-gray-700' }}">MONTH {{ $inst->installment_number }}</span>
                                @if($isPaid)
                                    <span class="text-[10px] uppercase font-black px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                                        ✓ Paid
                                    </span>
                                @elseif($pendingApproval)
                                    <span class="text-[10px] uppercase font-black px-2 py-0.5 rounded-full bg-amber-100 text-amber-900">
                                        ⏳ Pending Verification
                                    </span>
                                @elseif($isUnlocked && $isOverdue)
                                    <span class="text-[10px] uppercase font-black px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 animate-pulse">
                                        ⚠️ Overdue
                                    </span>
                                @elseif($isUnlocked)
                                    <span class="text-[10px] uppercase font-black px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 animate-pulse">
                                        ⚡ Active / Due
                                    </span>
                                @else
                                    <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">
                                        🔒 Locked
                                    </span>
                                @endif
                            </div>

                            <div class="text-xl font-black {{ $isPaid ? 'text-emerald-900' : ($isUnlocked ? ($isOverdue ? 'text-rose-950' : 'text-[#1E093B]') : 'text-gray-400') }} mb-1">
                                ₹{{ number_format($inst->amount, 0) }}
                            </div>

                            <div class="text-[11px] text-gray-500 mb-3">
                                Due by: <strong>{{ $inst->due_date ? $inst->due_date->format('M 10, Y') : 'Date' }}</strong>
                                @if(!$isPaid && !$isUnlocked)
                                    <div class="text-[10px] text-gray-500 font-semibold mt-0.5">🔒 Unlocks on {{ $inst->unlock_date ? $inst->unlock_date->format('d M, Y') : 'Schedule' }}</div>
                                @elseif($pendingApproval)
                                    <div class="text-[10px] text-amber-800 font-semibold mt-0.5">UTR: {{ $pendingApproval->transaction_id }} • Awaiting verification</div>
                                @elseif($isOverdue)
                                    <div class="text-[10px] text-rose-600 font-bold mt-0.5">⚠️ Overdue by {{ $inst->days_overdue }} days</div>
                                @endif
                            </div>

                            @if($isPaid)
                                <div class="text-[11px] text-emerald-700 font-semibold flex items-center justify-center gap-1 py-1.5 bg-emerald-100/70 rounded-lg">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    <span>Paid on {{ $inst->paid_at ? $inst->paid_at->format('d M, Y') : 'Record' }}</span>
                                </div>
                            @elseif($pendingApproval)
                                <a href="{{ route('chit-funds.payment', ['id' => $part->id, 'installment' => $inst->installment_number]) }}"
                                    class="w-full py-2 bg-amber-100 hover:bg-amber-200 text-amber-950 rounded-xl text-xs font-extrabold transition flex items-center justify-center gap-1 border border-amber-300">
                                    <span>⏳ View Submitted Details</span>
                                </a>
                            @elseif($isUnlocked)
                                <a href="{{ route('chit-funds.payment', ['id' => $part->id, 'installment' => $inst->installment_number]) }}"
                                    class="w-full py-2 bg-gradient-to-r {{ $isOverdue ? 'from-rose-500 to-amber-500 hover:from-rose-600 hover:to-amber-600' : 'from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600' }} text-gray-950 rounded-xl text-xs font-black shadow-md transition flex items-center justify-center gap-1">
                                    <span>Pay Month {{ $inst->installment_number }} →</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            @else
                                <div class="w-full py-2 bg-gray-200 text-gray-400 rounded-xl text-xs font-bold flex items-center justify-center gap-1 cursor-not-allowed select-none">
                                    <span>🔒 Month {{ $inst->installment_number }} Locked</span>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <!-- Payment Records History Table -->
                    <h3 class="text-base sm:text-lg font-extrabold text-gray-900 mb-3 flex items-center gap-2">
                        <span>💳</span>
                        <span>Transaction & Payment History</span>
                    </h3>

                    @if($part->payments->isEmpty())
                        <div class="text-center py-6 text-gray-500 text-xs bg-gray-50 rounded-2xl border border-gray-100">
                            No payment transactions recorded yet.
                        </div>
                    @else
                        <div class="overflow-x-auto rounded-2xl border border-gray-200 shadow-sm -mx-1 sm:mx-0">
                            <table class="w-full text-left text-xs border-collapse min-w-[560px]">
                                <thead>
                                    <tr class="bg-gray-100 text-gray-700 uppercase font-bold border-b border-gray-200">
                                        <th class="py-3 px-3 sm:px-4">Date</th>
                                        <th class="py-3 px-3 sm:px-4">Installment</th>
                                        <th class="py-3 px-3 sm:px-4">Amount</th>
                                        <th class="py-3 px-3 sm:px-4">UTR / Transaction ID</th>
                                        <th class="py-3 px-3 sm:px-4">UPI ID</th>
                                        <th class="py-3 px-3 sm:px-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 font-medium">
                                    @foreach($part->payments as $pay)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-3 sm:px-4 text-gray-600 whitespace-nowrap">{{ $pay->created_at->format('d M Y, h:i A') }}</td>
                                        <td class="py-3 px-3 sm:px-4 font-bold text-gray-900 whitespace-nowrap">Month {{ $pay->installment_number }}</td>
                                        <td class="py-3 px-3 sm:px-4 font-extrabold text-[#1E093B] whitespace-nowrap">₹{{ number_format($pay->amount, 2) }}</td>
                                        <td class="py-3 px-3 sm:px-4 font-mono text-gray-700 whitespace-nowrap">{{ $pay->transaction_id }}</td>
                                        <td class="py-3 px-3 sm:px-4 text-gray-500 whitespace-nowrap">{{ $pay->upi_id ?: '-' }}</td>
                                        <td class="py-3 px-3 sm:px-4 whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pay->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($pay->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($pay->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<!-- ========================================== -->
<!-- DASHBOARD PAY INSTALLMENT MODAL            -->
<!-- ========================================== -->
<div id="dashPayModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-8 shadow-2xl border border-gray-100 my-auto max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-gray-100">
            <div>
                <span class="text-[11px] bg-amber-100 text-amber-800 font-bold px-2 py-0.5 rounded-full">Secure Payment</span>
                <h3 class="text-lg sm:text-xl font-extrabold text-gray-900 mt-1">Pay Monthly Installment</h3>
            </div>
            <button onclick="closeDashPayModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-lg">&times;</button>
        </div>

        <div class="mt-4 p-4 bg-purple-50 border border-purple-100 rounded-2xl flex items-center justify-between">
            <div>
                <div class="text-xs text-purple-900 font-bold">Month <span id="dash_pay_inst_num">1</span> Installment</div>
                <div class="text-2xl font-black text-[#1E093B]" id="dash_pay_amount_display">₹0.00</div>
            </div>
            <span class="text-xs text-gray-500 font-medium">8-Month Scheme</span>
        </div>

        <!-- UPI Details Reused from Payment Options -->
        <div class="mt-4 bg-gray-50 rounded-2xl p-4 border border-gray-200 text-xs space-y-2">
            <div class="flex justify-between items-center py-1 border-b border-gray-200">
                <span class="text-gray-500">UPI ID:</span>
                <span class="font-mono font-bold text-amber-700 text-sm">crackershop@upi</span>
            </div>
            <div class="flex justify-between items-center py-1 border-b border-gray-200">
                <span class="text-gray-500">Account Name:</span>
                <span class="font-bold text-gray-800">Radhe Crackers</span>
            </div>
            <div class="flex justify-between items-center py-1">
                <span class="text-gray-500">Bank:</span>
                <span class="font-bold text-gray-800">State Bank of India</span>
            </div>
        </div>

        <form id="dashPaymentForm" onsubmit="submitDashPayment(event)" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" id="dash_pay_participant_id" name="participant_id" value="">
            <input type="hidden" id="dash_pay_installment_number" name="installment_number" value="">
            <input type="hidden" id="dash_pay_amount" name="amount" value="">

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Your UPI ID (Optional)</label>
                <input type="text" name="upi_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm" placeholder="yourname@okaxis">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">UPI Transaction ID / UTR Number <span class="text-red-500">*</span></label>
                <input type="text" name="transaction_id" required minlength="4" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm font-mono" placeholder="12-digit UTR number">
            </div>

            <div id="dashPayError" class="hidden p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl"></div>

            <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 sm:gap-3">
                <button type="button" onclick="closeDashPayModal()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-xs sm:text-sm font-semibold hover:bg-gray-50 text-center">Cancel</button>
                <button type="submit" id="dashPaySubmitBtn" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-lg transition text-center">Submit Payment Record</button>
            </div>
        </form>
    </div>
</div>

<script>
function openPayModal(participantId, instNumber, amount) {
    document.getElementById('dash_pay_participant_id').value = participantId;
    document.getElementById('dash_pay_installment_number').value = instNumber;
    document.getElementById('dash_pay_inst_num').innerText = instNumber;
    document.getElementById('dash_pay_amount').value = amount;
    document.getElementById('dash_pay_amount_display').innerText = '₹' + Number(amount).toFixed(2);
    document.getElementById('dashPayModal').classList.remove('hidden');
}

function closeDashPayModal() {
    document.getElementById('dashPayModal').classList.add('hidden');
    document.getElementById('dashPayError').classList.add('hidden');
}

async function submitDashPayment(e) {
    e.preventDefault();
    const btn = document.getElementById('dashPaySubmitBtn');
    const errBox = document.getElementById('dashPayError');
    errBox.classList.add('hidden');
    btn.disabled = true;
    btn.innerText = 'Submitting...';

    const formData = new FormData(document.getElementById('dashPaymentForm'));

    try {
        const response = await fetch("{{ route('chit-funds.pay') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            errBox.innerText = data.message || 'Payment submission failed.';
            errBox.classList.remove('hidden');
        }
    } catch (err) {
        errBox.innerText = 'Connection error. Please try again.';
        errBox.classList.remove('hidden');
    } finally {
        btn.disabled = false;
        btn.innerText = 'Submit Payment Record';
    }
}
</script>
@endsection

