@extends('layouts.app')

@section('title', 'Chit Funds - 8 Months Diwali Savings Scheme | Radhe Crackers')

@section('content')
<div class="bg-gray-50 min-h-screen">

    <!-- 1. HERO SECTION -->
    <div class="relative bg-gradient-to-r from-[#1E093B] via-[#3B156C] to-[#B67121] text-white py-14 sm:py-20 overflow-hidden shadow-2xl">
        <div class="absolute inset-0 bg-black/25"></div>
        <!-- Decorative Fireworks Orbs -->
        <div class="absolute -top-12 -left-12 w-64 h-64 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -right-16 w-80 h-80 bg-orange-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <!-- Booking Status Pill -->
            <div class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-500/30 to-yellow-500/20 border border-amber-400/40 px-4 py-1.5 rounded-full text-amber-300 text-xs sm:text-sm font-bold uppercase tracking-wider mb-6 backdrop-blur-md shadow-lg animate-pulse">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                <span>🔥 Booking Starts: December 1st • Booking Status: Open!</span>
            </div>

            <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold tracking-tight mb-4">
                Diwali Fireworks <span class="bg-gradient-to-r from-amber-300 via-yellow-200 to-amber-400 bg-clip-text text-transparent">Chit Funds Scheme</span>
            </h1>
            <p class="text-base sm:text-xl text-amber-100/90 max-w-3xl mx-auto mb-8 font-light leading-relaxed">
                Plan ahead for Diwali! Join our 8-month monthly installment savings scheme, earn guaranteed bonus value, and celebrate festival of lights with Sivakasi’s finest crackers at direct factory prices!
            </p>

            <!-- Limited Offer Strip (First 10 Bookings) -->
            <div class="max-w-2xl mx-auto bg-gradient-to-r from-red-600 via-rose-600 to-amber-600 p-1 rounded-2xl shadow-xl mb-8">
                <div class="bg-gray-950/90 rounded-[14px] p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-left">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-amber-500/20 border border-amber-400/30 flex items-center justify-center text-2xl flex-shrink-0">
                            🎆
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-black uppercase tracking-wider bg-red-600 text-white px-2 py-0.5 rounded">Special Offer</span>
                                <span class="text-xs text-amber-300 font-semibold">Limited Slots</span>
                            </div>
                            <h4 class="text-white font-bold text-sm sm:text-base mt-0.5">Free 30-Shot Aerial Firework for First 10 Bookings!</h4>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="text-xs sm:text-sm bg-white/10 px-3 py-1.5 rounded-lg border border-white/20 text-yellow-300 font-bold whitespace-nowrap">
                            Slots Left: {{ $remainingFirstTen }} / 10
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="#scheme-plans" class="bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-black font-extrabold text-sm sm:text-base px-8 py-3.5 rounded-full shadow-2xl hover:scale-105 transition-all flex items-center gap-2">
                    <span>🪙 Select a Scheme & Join Now</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>
                <a href="{{ route('chit-funds.dashboard') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/25 font-bold text-sm sm:text-base px-6 py-3.5 rounded-full backdrop-blur-sm transition-all flex items-center gap-2">
                    <span>👤 Customer Chit Dashboard</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. HOW IT WORKS (8-MONTH SAVINGS EXPLAINED) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-bold text-amber-700 uppercase tracking-widest bg-amber-100 px-3 py-1 rounded-full">Simple & Rewarding</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900 mt-3">How The 8-Month Scheme Works</h2>
            <p class="text-gray-600 mt-2 text-sm sm:text-base">No financial stress during Diwali! Pay easy installments and receive a bonus benefit.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 hover:border-amber-400 transition-all text-center">
                <div class="w-14 h-14 bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4 font-black">
                    1
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">Choose Your Plan</h3>
                <p class="text-gray-600 text-xs sm:text-sm">Select from 6 convenient monthly schemes starting from ₹333 up to ₹1,888.</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 hover:border-amber-400 transition-all text-center">
                <div class="w-14 h-14 bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4 font-black">
                    2
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">Pay on or before 10th</h3>
                <p class="text-gray-600 text-xs sm:text-sm">Pay your monthly installment securely via UPI on or before the 10th of every month.</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 hover:border-amber-400 transition-all text-center">
                <div class="w-14 h-14 bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4 font-black">
                    3
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">Earn Extra Bonus</h3>
                <p class="text-gray-600 text-xs sm:text-sm">Radhe Crackers adds a generous bonus on top of your paid amount upon scheme completion!</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 hover:border-amber-400 transition-all text-center">
                <div class="w-14 h-14 bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4 font-black">
                    4
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">Select Crackers in Sep</h3>
                <p class="text-gray-600 text-xs sm:text-sm">Pick your favorite fireworks before Diwali rush and collect your order with your total benefit!</p>
            </div>
        </div>
    </div>

    <!-- 3. SCHEME PLANS & BENEFIT CARDS (EXACT TABLE & INTERACTIVE SELECTOR) -->
    <div id="scheme-plans" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-xs font-bold text-amber-700 uppercase tracking-widest bg-amber-100 px-3 py-1 rounded-full">Transparent Pricing</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900 mt-3">Choose Your Savings Scheme</h2>
            <p class="text-gray-600 mt-2 text-sm sm:text-base">Select any of the 6 schemes below to see full details and participate immediately.</p>
        </div>

        <!-- Scheme Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @foreach($schemes as $index => $sch)
            <div class="scheme-card relative bg-white rounded-3xl p-6 shadow-lg border-2 border-transparent hover:border-amber-500 hover:shadow-2xl transition-all flex flex-col justify-between cursor-pointer group"
                 onclick="selectScheme({{ $sch->id }}, '{{ addslashes($sch->name) }}', {{ $sch->monthly_amount }}, {{ $sch->total_amount }}, {{ $sch->bonus_amount }}, {{ $sch->total_benefit }})">
                
                @if($index === 2 || $index === 5)
                <div class="absolute -top-3.5 right-6 bg-gradient-to-r from-amber-500 to-yellow-500 text-black text-xs font-black uppercase px-3 py-1 rounded-full shadow-md">
                    {{ $index === 2 ? '🔥 Most Popular' : '👑 Maximum Value' }}
                </div>
                @endif

                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-black text-amber-700 bg-amber-50 px-3 py-1 rounded-lg border border-amber-200">
                            PLAN {{ $index + 1 }}
                        </span>
                        <span class="text-xs text-gray-500 font-semibold">8 Months Scheme</span>
                    </div>

                    <div class="mb-4">
                        <div class="text-xs text-gray-500 uppercase font-bold tracking-wider">Monthly Installment</div>
                        <div class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-1 flex items-baseline gap-1">
                            ₹{{ number_format($sch->monthly_amount, 0) }}
                            <span class="text-xs font-normal text-gray-500">/ month</span>
                        </div>
                    </div>

                    <div class="space-y-2.5 pt-3 border-t border-gray-100 text-xs sm:text-sm">
                        <div class="flex items-center justify-between text-gray-600">
                            <span>8 Months Total Paid:</span>
                            <span class="font-bold text-gray-900">₹{{ number_format($sch->total_amount, 0) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-emerald-600">
                            <span>Bonus Added:</span>
                            <span class="font-bold bg-emerald-50 px-2 py-0.5 rounded text-emerald-700">+ ₹{{ number_format($sch->bonus_amount, 0) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-base font-extrabold text-[#1E093B] pt-2 border-t border-dashed border-gray-200">
                            <span>Total Cracker Benefit:</span>
                            <span class="text-amber-700 text-xl font-black">₹{{ number_format($sch->total_benefit, 0) }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="button" class="w-full py-3 bg-gradient-to-r from-[#1E093B] to-[#3B156C] group-hover:from-amber-600 group-hover:to-amber-500 text-white font-bold rounded-xl shadow transition-all flex items-center justify-center gap-2">
                        <span>Join This Scheme</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Exact Scheme Plans Table View -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="p-6 bg-gradient-to-r from-[#1E093B] to-[#3B156C] text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold">Scheme Plans & Benefits Comparison</h3>
                    <p class="text-xs text-amber-200 mt-1">Full breakdown of all 6 savings options</p>
                </div>
                <span class="bg-white/10 px-3 py-1 rounded-full text-xs text-amber-300 font-semibold border border-white/20">
                    Duration: 8 Months
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 text-xs uppercase font-extrabold tracking-wider border-b border-gray-200">
                            <th class="py-4 px-6">S.No.</th>
                            <th class="py-4 px-6">Monthly Installment (₹)</th>
                            <th class="py-4 px-6">8 Months Total (₹)</th>
                            <th class="py-4 px-6">Bonus Amount</th>
                            <th class="py-4 px-6">Total Benefit</th>
                            <th class="py-4 px-6 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm font-medium">
                        @foreach($schemes as $idx => $sch)
                        <tr class="hover:bg-amber-50/50 transition-colors">
                            <td class="py-4 px-6 font-bold text-gray-900">{{ $idx + 1 }}</td>
                            <td class="py-4 px-6 text-gray-900 font-extrabold text-base">₹{{ number_format($sch->monthly_amount, 0) }}</td>
                            <td class="py-4 px-6 text-gray-700">₹{{ number_format($sch->total_amount, 0) }}</td>
                            <td class="py-4 px-6 text-emerald-600 font-bold">+ ₹{{ number_format($sch->bonus_amount, 0) }}</td>
                            <td class="py-4 px-6 text-amber-700 font-black text-lg">₹{{ number_format($sch->total_benefit, 0) }}</td>
                            <td class="py-4 px-6 text-center">
                                <button type="button" 
                                    onclick="selectScheme({{ $sch->id }}, '{{ addslashes($sch->name) }}', {{ $sch->monthly_amount }}, {{ $sch->total_amount }}, {{ $sch->bonus_amount }}, {{ $sch->total_benefit }})"
                                    class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg text-xs transition shadow">
                                    Join Now
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 4. SPECIAL OFFER SECTION (FREE 2028 CALENDAR) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-gradient-to-r from-amber-500 via-yellow-500 to-orange-500 rounded-3xl p-1 shadow-2xl">
            <div class="bg-gradient-to-r from-[#1E093B] to-[#2B0E4E] rounded-[22px] p-6 sm:p-10 text-white flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="flex-1">
                    <div class="inline-flex items-center gap-2 bg-yellow-400 text-gray-950 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider mb-4 shadow">
                        <span>🎁 Exclusive Free Gift</span>
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-yellow-300 tracking-tight leading-tight mb-3">
                        FREE 2028 CALENDAR!
                    </h2>
                    <p class="text-base sm:text-xl text-gray-200 leading-relaxed mb-4">
                        A <strong class="text-white underline decoration-yellow-400">2028 Calendar</strong> will be provided <span class="text-yellow-300 font-bold">free of charge</span> to everyone who joins our Chit Funds savings scheme!
                    </p>
                    <div class="text-xs sm:text-sm text-amber-200/80 bg-white/5 p-4 rounded-xl border border-white/10 flex items-center gap-2">
                        <span class="text-xl">📅</span>
                        <span>சேமிப்பில் இணையும் அனைவருக்கும் 2028 Calendar இலவசமாக வழங்கப்படும்!</span>
                    </div>
                </div>

                @if(file_exists(public_path('images/chit_funds/chit_funds_banner.png')))
                <div class="lg:w-1/2 flex justify-center">
                    <img src="{{ asset('images/chit_funds/chit_funds_banner.png') }}" alt="Radhe Crackers 2028 Calendar Free Offer" class="rounded-2xl shadow-2xl border border-amber-400/30 max-h-56 sm:max-h-64 object-contain hover:scale-105 transition-transform duration-300">
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 5. SCHEME RULES AND CONDITIONS (9 EXACT RULES) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-xs font-bold text-amber-700 uppercase tracking-widest bg-amber-100 px-3 py-1 rounded-full">Terms & Guidelines</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900 mt-3">Scheme Rules and Conditions</h2>
            <p class="text-gray-600 mt-2 text-sm sm:text-base">Please read our transparent terms to ensure a smooth savings and collection experience.</p>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-lg border border-gray-200 divide-y divide-gray-100">
            @php
                $rules = [
                    "The scheme duration is 8 months.",
                    "The monthly installment must be paid within the specified date every month.",
                    "Money must be paid on or before the 10th of every month.",
                    "The bonus amount will be added and provided when purchasing crackers after completing the scheme.",
                    "The scheme amount can only be used to purchase cracker products.",
                    "Customers can choose their own crackers based on the installment amount they have paid.",
                    "If customers place an additional order apart from the chit amount, the parcel will be dispatched once payment for the additional order is completed.",
                    "Crackers can be collected by the end of September.",
                    "If installments are discontinued midway, the amount already paid cannot be refunded."
                ];
            @endphp

            @foreach($rules as $num => $rule)
            <div class="py-4 flex items-start gap-4">
                <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-black flex items-center justify-center flex-shrink-0 text-sm">
                    {{ $num + 1 }}
                </div>
                <p class="text-gray-800 text-sm sm:text-base font-medium pt-1">
                    {{ $rule }}
                </p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- 6. BOTTOM CTA BAR -->
    <div class="bg-gradient-to-r from-[#1E093B] to-[#3B156C] text-white py-12 border-t border-amber-500/30">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-2xl sm:text-3xl font-extrabold mb-3">Ready to Start Saving for Diwali?</h3>
            <p class="text-amber-200 text-sm sm:text-base mb-6 max-w-2xl mx-auto">Lock in your cracker savings today, secure a free 2028 calendar, and take advantage of our limited free 30-shot offer!</p>
            <button onclick="document.getElementById('scheme-plans').scrollIntoView({behavior: 'smooth'})" class="bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-black font-extrabold text-sm sm:text-base px-10 py-3.5 rounded-full shadow-2xl transition hover:scale-105">
                Join Now / Participate Now
            </button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 1: JOIN / REGISTRATION MODAL        -->
<!-- ========================================== -->
<div id="joinModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-gray-100 my-8 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-xl font-extrabold text-gray-900">Join Chit Funds Scheme</h3>
                <p class="text-xs text-gray-500 mt-0.5">Fill in your information to enroll</p>
            </div>
            <button onclick="closeJoinModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-lg">&times;</button>
        </div>

        <form id="joinForm" onsubmit="submitJoinForm(event)" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" id="join_scheme_id" name="scheme_id" value="">

            <!-- Scheme Selected Banner -->
            <div id="selectedSchemeBox" class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-amber-800 uppercase" id="modal_scheme_name">Plan 1 - ₹333</div>
                    <div class="text-xl font-extrabold text-[#1E093B]" id="modal_monthly_amt">₹333 / month</div>
                </div>
                <div class="text-right text-xs">
                    <span class="text-gray-500">Total Benefit:</span>
                    <div class="text-base font-black text-amber-700" id="modal_total_benefit">₹3,000</div>
                </div>
            </div>

            <!-- Customer Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_name" required value="" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm" placeholder="Enter full name" autocomplete="off">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Mobile Number (10 Digits) <span class="text-red-500">*</span></label>
                    <input type="tel" name="customer_phone" required maxlength="10" pattern="[0-9]{10}" value="" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm" placeholder="10-digit mobile number" autocomplete="off">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email Address</label>
                    <input type="email" name="customer_email" value="" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm" placeholder="Email address" autocomplete="off">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Delivery Address</label>
                    <textarea name="customer_address" rows="2" class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm" placeholder="Street, landmark"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">City / Town <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_city" required value="" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm" placeholder="City or Town">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">State <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_state" required value="Tamil Nadu" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pincode <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_pincode" required maxlength="6" pattern="[0-9]{6}" value="" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm" placeholder="6-digit Pincode">
                </div>
            </div>

            <div id="joinErrorMessage" class="hidden p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl"></div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <button type="button" onclick="closeJoinModal()" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50">Cancel</button>
                <button type="submit" id="joinSubmitBtn" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold shadow-lg transition">Proceed to Payment →</button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 2: UPI PAYMENT CHECKOUT MODAL        -->
<!-- ========================================== -->
<div id="paymentModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-gray-100 my-8 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-2.5 py-0.5 rounded-full">Step 2: Pay Installment</span>
                <h3 class="text-xl font-extrabold text-gray-900 mt-1">UPI Installment Payment</h3>
            </div>
            <button onclick="closePaymentModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-lg">&times;</button>
        </div>

        <div class="mt-4 p-4 bg-purple-50 border border-purple-100 rounded-2xl">
            <div class="flex items-center justify-between text-xs text-purple-900 mb-1">
                <span>Paying Installment #<span id="pay_inst_num">1</span></span>
                <span class="font-bold">8 Months Scheme</span>
            </div>
            <div class="text-2xl font-black text-[#1E093B]" id="pay_amount_display">₹333.00</div>
        </div>

        <!-- Existing UPI Payment Details Structure Reused -->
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

        <form id="paymentForm" onsubmit="submitPaymentForm(event)" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" id="pay_participant_id" name="participant_id" value="">
            <input type="hidden" id="pay_installment_number" name="installment_number" value="1">
            <input type="hidden" id="pay_amount" name="amount" value="">

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Your UPI ID (Optional)</label>
                <input type="text" name="upi_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm" placeholder="yourname@okaxis">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">UPI Transaction ID / UTR Number <span class="text-red-500">*</span></label>
                <input type="text" name="transaction_id" required minlength="4" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm font-mono" placeholder="e.g. 423456789012">
                <p class="text-[11px] text-gray-500 mt-1">Please enter the 12-digit UTR/Ref number from your GPay / PhonePe / Paytm receipt.</p>
            </div>

            <div id="paymentErrorMessage" class="hidden p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl"></div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <button type="button" onclick="closePaymentModal()" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50">Cancel</button>
                <button type="submit" id="paymentSubmitBtn" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-lg transition">Submit Payment Record</button>
            </div>
        </form>
    </div>
</div>

<script>
let currentScheme = null;

function selectScheme(id, name, monthly, total, bonus, benefit) {
    currentScheme = { id, name, monthly, total, bonus, benefit };
    document.getElementById('join_scheme_id').value = id;
    document.getElementById('modal_scheme_name').innerText = name;
    document.getElementById('modal_monthly_amt').innerText = '₹' + Number(monthly).toLocaleString() + ' / month';
    document.getElementById('modal_total_benefit').innerText = '₹' + Number(benefit).toLocaleString();
    
    // Ensure all customer input fields start completely fresh and empty
    const form = document.getElementById('joinForm');
    if (form) {
        form.reset();
        document.getElementById('join_scheme_id').value = id;
    }
    const nameInput = document.querySelector('#joinForm input[name="customer_name"]');
    if (nameInput) nameInput.value = '';
    const phoneInput = document.querySelector('#joinForm input[name="customer_phone"]');
    if (phoneInput) phoneInput.value = '';
    const emailInput = document.querySelector('#joinForm input[name="customer_email"]');
    if (emailInput) emailInput.value = '';
    const addrInput = document.querySelector('#joinForm textarea[name="customer_address"]');
    if (addrInput) addrInput.value = '';
    const cityInput = document.querySelector('#joinForm input[name="customer_city"]');
    if (cityInput) cityInput.value = '';
    const stateInput = document.querySelector('#joinForm input[name="customer_state"]');
    if (stateInput) stateInput.value = 'Tamil Nadu';
    const pinInput = document.querySelector('#joinForm input[name="customer_pincode"]');
    if (pinInput) pinInput.value = '';

    document.getElementById('joinErrorMessage').classList.add('hidden');
    document.getElementById('joinModal').classList.remove('hidden');
}

function closeJoinModal() {
    document.getElementById('joinModal').classList.add('hidden');
    document.getElementById('joinErrorMessage').classList.add('hidden');
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
    document.getElementById('paymentErrorMessage').classList.add('hidden');
}

async function submitJoinForm(e) {
    e.preventDefault();
    const btn = document.getElementById('joinSubmitBtn');
    const errBox = document.getElementById('joinErrorMessage');
    errBox.classList.add('hidden');
    btn.disabled = true;
    btn.innerText = 'Registering Scheme...';

    const formData = new FormData(document.getElementById('joinForm'));

    try {
        const response = await fetch("{{ route('chit-funds.join') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success) {
            btn.innerText = 'Opening Your Dashboard...';
            // Automatically open dashboard directly as requested
            window.location.href = data.dashboard_url || data.redirect_url;
            return;
        } else {
            errBox.innerText = data.message || 'Error joining scheme.';
            errBox.classList.remove('hidden');
        }
    } catch (err) {
        errBox.innerText = 'Connection error. Please try again.';
        errBox.classList.remove('hidden');
    } finally {
        btn.disabled = false;
        btn.innerText = 'Proceed to Payment →';
    }
}

async function submitPaymentForm(e) {
    e.preventDefault();
    const btn = document.getElementById('paymentSubmitBtn');
    const errBox = document.getElementById('paymentErrorMessage');
    errBox.classList.add('hidden');
    btn.disabled = true;
    btn.innerText = 'Recording Payment...';

    const formData = new FormData(document.getElementById('paymentForm'));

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
            window.location.href = data.dashboard_url;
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

