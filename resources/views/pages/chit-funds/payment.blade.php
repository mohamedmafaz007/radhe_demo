@extends('layouts.app')

@section('title', 'Chit Funds #' . str_pad($participant->id, 4, '0', STR_PAD_LEFT) . ' Payment - Radhe Crackers')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-green-800 font-bold">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6">
        <!-- Top Header & Status -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6 border-b pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs bg-amber-100 text-amber-900 font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Chit Funds Savings</span>
                    <span class="text-xs text-gray-500 font-semibold">8-Month Plan</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-1">Chit Funds #CF-{{ str_pad($participant->id, 4, '0', STR_PAD_LEFT) }}</h1>
                <p class="text-xs sm:text-sm text-gray-600 mt-0.5">Placed on {{ $participant->created_at->format('d/m/Y \a\t H:i') }}</p>
            </div>
            <div class="self-start sm:self-center">
                <span class="inline-flex px-3 py-1 text-xs sm:text-sm font-semibold rounded-full
                    @if($selectedInstallment->status === 'paid') bg-green-100 text-green-800
                    @elseif($pendingPayment) bg-yellow-100 text-yellow-800
                    @else bg-yellow-100 text-yellow-800
                    @endif">
                    {{ $selectedInstallment->status === 'paid' ? 'Paid / Verified' : ($pendingPayment ? 'Pending Verification' : 'Pending') }}
                </span>
            </div>
        </div>

        @if($participant->is_first_ten_offer)
            <div class="mb-6 p-4 bg-gradient-to-r from-purple-100 via-pink-50 to-amber-100 border-2 border-purple-300 text-purple-950 rounded-xl flex items-center gap-3 shadow-sm">
                <span class="text-3xl">🎆</span>
                <div>
                    <div class="font-extrabold text-base text-purple-950">Special First-10 Early Booking Offer Activated!</div>
                    <div class="text-xs text-purple-900 font-medium mt-0.5">
                        Congratulations! You are officially registered within the first 10 participants. You will receive <strong>1 FREE 30-Shot Aerial Firework Box</strong> + <strong>Free 2028 Calendar</strong> with your festival crackers!
                    </div>
                </div>
            </div>
        @endif

        <!-- Order Details Grid: 2x2 (Exact match to checkout confirmation) -->
        <div class="grid grid-cols-1 md:grid-cols-2 md:grid-rows-2 gap-6 mb-8">
            <!-- Left Top: Customer Information -->
            <div class="md:row-start-1 md:col-start-1">
                <h3 class="text-lg font-semibold mb-3">Customer Information:</h3>
                <div class="space-y-2 text-sm">
                    <div><strong>Name:</strong> {{ $participant->customer_name ?: 'N/A' }}</div>
                    <div><strong>Mobile:</strong> {{ $participant->customer_phone ?: 'N/A' }}</div>
                    <div><strong>Email:</strong> {{ $participant->customer_email ?: 'N/A' }}</div>
                    <div><strong>State:</strong> {{ $participant->customer_state ?: 'Tamil Nadu' }}</div>
                    <div><strong>District:</strong> {{ $participant->customer_city ?: 'N/A' }}</div>
                    <div><strong>City:</strong> {{ $participant->customer_city ?: 'N/A' }}</div>
                    <div><strong>Delivery Point:</strong> {{ $participant->customer_address ?: $participant->customer_city }}</div>
                    <div><strong>Pin Code:</strong> {{ $participant->customer_pincode ?: 'N/A' }}</div>
                    <div><strong>Delivery Type:</strong> 
                        <span class="font-bold text-amber-700">
                            🏢 Takeaway (Godown Pickup)
                        </span>
                    </div>
                    <div class="mt-3 p-3.5 bg-gradient-to-br from-amber-50 to-orange-50/70 border-2 border-amber-300 rounded-xl text-amber-950 text-xs space-y-1.5 shadow-sm">
                        <div class="font-black uppercase tracking-wider text-amber-900 flex items-center gap-1.5 text-[11px] border-b border-amber-200 pb-1">
                            <span>🚚 Transport & Logistics Details</span>
                        </div>
                        <div>🚚 <strong>Transport Provider:</strong> <span class="font-extrabold text-purple-950">Assigned Lorry Transport</span></div>
                        <div>🚛 <strong>Vehicle / LR Details:</strong> <span class="font-extrabold text-purple-950">Vehicle En Route / LR Assigned</span></div>
                        <div>📍 <strong>Delivery Point:</strong> <span class="font-bold">{{ $participant->customer_city ?: 'Sivakasi Main Branch' }}</span></div>
                    </div>
                </div>
            </div>

            <!-- Right Top: QR Code (Exact design & image) -->
            <div class="md:row-start-1 md:col-start-2 flex flex-col items-center justify-center">
                <img src="/images/tmp-qr3.jpg" alt="TMB QR Code" class="w-64 h-64 object-contain border rounded mb-2 shadow-sm">
                <div class="text-center text-xs text-gray-700 mb-2">
                    <div>Or pay to UPI ID: <b class="text-purple-950 select-all font-mono text-sm">radhecrakers@tmb</b>
                        <button type="button" onclick="copyUpiId()" class="ml-1 text-xs text-blue-600 hover:underline font-semibold">📋 Copy</button>
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2 mt-1">
                    <a href="upi://pay?pa=radhecrakers@tmb&pn=Radhe%20Crackers&am={{ $selectedInstallment->amount }}&cu=INR" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-1.5 px-3 rounded-lg shadow transition">
                        <span>📱 Pay via UPI App (GPay / PhonePe)</span>
                    </a>
                </div>
            </div>

            <!-- Left Bottom: Order Summary -->
            <div class="md:row-start-2 md:col-start-1">
                <h3 class="text-lg font-semibold mb-3">Order Summary:</h3>
                <div class="space-y-2 text-sm">
                    <div><strong>Scheme Plan:</strong> {{ $participant->scheme->name ?? 'Diwali Chit Savings' }}</div>
                    <div><strong>Monthly Installment:</strong> ₹{{ number_format($participant->monthly_installment, 2) }}</div>
                    <div><strong>Scheme Duration:</strong> 8 Months (Pay on or before 10th of every month)</div>
                    <div><strong>8 Months Total:</strong> ₹{{ number_format($participant->total_scheme_amount, 2) }}</div>
                    <div><strong>Bonus Amount:</strong> <span class="text-emerald-700 font-bold">+₹{{ number_format($participant->bonus_amount, 2) }}</span></div>
                    <div><strong>Total Cracker Benefit:</strong> <span class="text-purple-900 font-extrabold text-base">₹{{ number_format($participant->total_benefit, 2) }}</span></div>
                    <div><strong>Free 2028 Calendar:</strong> <span class="text-amber-800 font-bold">Included Free of Charge</span></div>
                    
                    @php
                        $balanceDue = max(0, $selectedInstallment->amount - $selectedInstallment->amount_paid);
                    @endphp

                    <div class="text-base font-bold text-gray-900 border-t pt-1">
                        <strong>Month {{ $selectedInstallment->installment_number }} Installment Due:</strong> ₹{{ number_format($selectedInstallment->amount, 2) }}
                    </div>
                    <div><strong>Received Amt:</strong> ₹{{ number_format($selectedInstallment->amount_paid, 2) }}</div>
                    @if($balanceDue > 0)
                        <div class="text-red-600 font-bold"><strong>Balance Due:</strong> ₹{{ number_format($balanceDue, 2) }}</div>
                    @else
                        <div class="text-emerald-700 font-bold"><strong>Balance Due:</strong> ₹0.00 (Completed)</div>
                    @endif
                    <div><strong>Payment Status:</strong> 
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                            @if($selectedInstallment->status === 'paid') bg-green-100 text-green-800
                            @elseif($pendingPayment) bg-yellow-100 text-yellow-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ $selectedInstallment->status === 'paid' ? 'Paid' : ($pendingPayment ? 'Pending Verification' : 'Pending') }}
                        </span>
                    </div>
                    <div><strong>Installments Paid:</strong> {{ $participant->installments_completed }} of 8 Months (₹{{ number_format($participant->total_paid, 2) }} paid)</div>
                </div>
            </div>

            <!-- Right Bottom: Bank Details -->
            <div class="md:row-start-2 md:col-start-2 flex flex-col items-center justify-center">
                <div class="bg-gray-50 border rounded p-3 text-xs text-left w-full max-w-xs shadow-sm">
                    <div><b>Account Name:</b> ARUNPANDIAN A</div>
                    <div><b>Account Number:</b> 231100050309953</div>
                    <div><b>Branch:</b> THIRUTHANGAL</div>
                    <div><b>Account Type:</b> Savings Account</div>
                    <div><b>IFSC Code:</b> TMBL0000231</div>
                    <div><b>MICR Code:</b> 626060004</div>
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- PAYMENT SUBMISSION / VERIFICATION FORM (CRITICAL ACTION) -->
        <!-- ======================================================== -->
        <div class="mb-8 p-6 bg-gradient-to-br from-amber-50/60 via-purple-50/40 to-white border-2 border-purple-200 rounded-2xl shadow-sm">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-4 border-b border-purple-100">
                <div>
                    <span class="text-xs bg-amber-400 text-gray-950 font-black px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                        Installment Payment
                    </span>
                    <h3 class="text-xl font-extrabold text-[#1E093B] mt-1">
                        Submit Month {{ $selectedInstallment->installment_number }} Payment Reference
                    </h3>
                </div>
                <div class="text-right">
                    <span class="text-xs text-gray-500 block">Amount to Pay</span>
                    <span class="text-2xl font-black text-amber-700">₹{{ number_format($selectedInstallment->amount, 2) }}</span>
                </div>
            </div>

            @if($selectedInstallment->status === 'paid')
                <div class="mt-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-bold">✓</div>
                        <div>
                            <div class="font-bold text-emerald-900 text-sm">Month {{ $selectedInstallment->installment_number }} Payment Completed & Verified!</div>
                            <div class="text-xs text-emerald-700">Paid on {{ $selectedInstallment->paid_at ? $selectedInstallment->paid_at->format('d M, Y') : 'Record' }}. Thank you!</div>
                        </div>
                    </div>
                    @if($participant->installments_completed < 8)
                        @php
                            $nextInst = $participant->nextPendingInstallment();
                        @endphp
                        @if($nextInst && $nextInst->isUnlocked())
                            <a href="{{ route('chit-funds.payment', ['id' => $participant->id, 'installment' => $nextInst->installment_number]) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition">
                                Pay Month {{ $nextInst->installment_number }} →
                            </a>
                        @elseif($nextInst)
                            <div class="px-4 py-2 bg-gray-100 border border-gray-300 text-gray-600 font-bold text-xs rounded-xl shadow-sm">
                                🔒 Month {{ $nextInst->installment_number }} Unlocks on {{ $nextInst->unlock_date ? $nextInst->unlock_date->format('d M, Y') : 'Schedule' }}
                            </div>
                        @endif
                    @endif
                </div>
            @elseif($pendingPayment && $pendingPayment->status === 'pending')
                <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-xl space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-800 flex items-center justify-center text-xl font-bold shrink-0">⏳</div>
                            <div>
                                <div class="font-bold text-yellow-900 text-sm">Payment Submitted - Awaiting Admin Verification</div>
                                <div class="text-xs text-yellow-800 mt-0.5 space-y-0.5">
                                    <div>
                                        Submitted Transaction ID / UTR: <strong class="font-mono bg-yellow-100 px-2 py-0.5 rounded">{{ $pendingPayment->transaction_id }}</strong>
                                    </div>
                                    @if(!empty($pendingPayment->upi_id))
                                        <div>UPI ID / Mobile: <strong class="font-mono">{{ $pendingPayment->upi_id }}</strong></div>
                                    @endif
                                    <div>Submitted on {{ $pendingPayment->created_at->format('d M, Y h:i A') }}</div>
                                </div>
                            </div>
                        </div>

                        @if($pendingPayment->screenshot_url)
                            <a href="{{ $pendingPayment->screenshot_url }}" target="_blank" class="inline-flex items-center gap-2 p-2 bg-white border border-yellow-300 rounded-xl shadow-sm hover:shadow transition self-start">
                                <img src="{{ $pendingPayment->screenshot_url }}" alt="Payment Receipt Screenshot" class="w-14 h-14 object-cover rounded-lg border">
                                <div class="text-left pr-1">
                                    <div class="text-[11px] font-bold text-gray-900">Payment Screenshot</div>
                                    <div class="text-[10px] text-purple-700 font-semibold">Click to view ↗</div>
                                </div>
                            </a>
                        @endif
                    </div>

                    @php
                        $waSupportMsg = "Hello Radhe Crackers,\nI have made a payment for Chit Funds Scheme #CF-" . str_pad($participant->id, 4, '0', STR_PAD_LEFT) . ".\n\n"
                            . "Customer: " . $participant->customer_name . " (" . $participant->customer_phone . ")\n"
                            . "Plan: " . ($participant->scheme->name ?? '8-Month Chit') . "\n"
                            . "Installment: Month " . $selectedInstallment->installment_number . " (Rs. " . number_format($selectedInstallment->amount, 2) . ")\n"
                            . (!empty($pendingPayment->upi_id) ? "UPI ID: " . $pendingPayment->upi_id . "\n" : "")
                            . "Transaction UTR: " . $pendingPayment->transaction_id . "\n\n"
                            . "Please verify my payment.";
                        $waSupportUrl = "https://wa.me/918807060809?text=" . urlencode($waSupportMsg);
                    @endphp

                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <a href="{{ $waSupportUrl }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                            <span>💬 Send Screenshot on WhatsApp for Instant Approval</span>
                        </a>
                        <button type="button" onclick="document.getElementById('reSubmitBox').classList.toggle('hidden')" class="text-xs text-gray-700 font-semibold hover:underline">
                            Need to update UTR / Screenshot?
                        </button>
                    </div>
                </div>

                <div id="reSubmitBox" class="hidden mt-4 pt-4 border-t border-purple-100">
                    <form action="{{ route('chit-funds.pay') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" name="participant_id" value="{{ $participant->id }}">
                        <input type="hidden" name="installment_number" value="{{ $selectedInstallment->installment_number }}">
                        <input type="hidden" name="amount" value="{{ $selectedInstallment->amount }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">New 12-Digit UTR / Transaction ID <span class="text-red-500">*</span></label>
                                <input type="text" name="transaction_id" required minlength="4" value="{{ $pendingPayment->transaction_id }}" class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm font-mono focus:ring-2 focus:ring-amber-500" placeholder="e.g. 423456789012">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Your UPI ID / Mobile (Optional)</label>
                                <input type="text" name="upi_id" value="{{ $pendingPayment->upi_id }}" class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-amber-500" placeholder="yourname@okaxis">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload New Payment Screenshot (Optional)</label>
                                <input type="file" name="payment_screenshot" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full px-3.5 py-2 rounded-xl border border-gray-300 bg-white text-xs">
                            </div>
                        </div>
                        <button type="submit" class="px-5 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl shadow">Update Payment Details</button>
                    </form>
                </div>
            @elseif(!$selectedInstallment->isUnlocked())
                <div class="mt-4 p-5 bg-amber-50 border border-amber-200 rounded-2xl flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center text-xl font-bold">🔒</div>
                    <div>
                        <div class="font-bold text-amber-950 text-sm">Month {{ $selectedInstallment->installment_number }} is Currently Locked</div>
                        <div class="text-xs text-amber-800 mt-0.5">
                            This installment unlocks on <strong>{{ $selectedInstallment->unlock_date ? $selectedInstallment->unlock_date->format('d M, Y') : 'its scheduled date' }}</strong> (Due by: {{ $selectedInstallment->due_date ? $selectedInstallment->due_date->format('d M, Y') : 'Date' }}).
                        </div>
                    </div>
                </div>
            @else
                @if(!empty($latestRejectedPayment))
                    <div class="mt-4 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800">
                        <strong class="font-bold">Previous Submission Rejected:</strong>
                        UTR <span class="font-mono">{{ $latestRejectedPayment->transaction_id }}</span> was rejected
                        ({{ $latestRejectedPayment->notes ?: 'Please re-check your payment details and screenshot.' }}).
                        Please submit the correct details below.
                    </div>
                @endif

                <!-- Active Payment Form -->
                <form action="{{ route('chit-funds.pay') }}" method="POST" enctype="multipart/form-data" id="mainPaymentForm" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="participant_id" value="{{ $participant->id }}">
                    <input type="hidden" name="installment_number" value="{{ $selectedInstallment->installment_number }}">
                    <input type="hidden" name="amount" value="{{ $selectedInstallment->amount }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-800 uppercase mb-1">
                                12-Digit UPI Transaction ID / UTR Number <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" required minlength="4" maxlength="50" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm font-mono shadow-sm" placeholder="e.g. 423456789012">
                            <p class="text-[11px] text-gray-500 mt-1">Found in your Google Pay, PhonePe, or Paytm payment receipt details.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-800 uppercase mb-1">
                                Your UPI ID / Mobile Number (Optional)
                            </label>
                            <input type="text" name="upi_id" value="{{ old('upi_id') }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm shadow-sm" placeholder="yourname@upi or 9876543210">
                            <p class="text-[11px] text-gray-500 mt-1">Helps our team match your payment instantly.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-800 uppercase mb-1">
                                Payment Receipt Screenshot <span class="text-red-500">*</span>
                            </label>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3 p-3.5 rounded-xl border-2 border-dashed border-amber-300 bg-white">
                                <div class="flex-1">
                                    <input type="file" name="payment_screenshot" id="paymentScreenshotInput" accept="image/jpeg,image/png,image/jpg,image/webp" required onchange="previewPaymentScreenshot(event)" class="w-full text-xs text-gray-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200 cursor-pointer">
                                    <p class="text-[11px] text-gray-500 mt-1.5">Upload a clear screenshot of your UPI payment receipt (JPG, PNG, WEBP up to 5MB). Sent to WhatsApp &amp; Admin Verification.</p>
                                </div>
                                <img id="paymentScreenshotPreview" src="" alt="Preview" class="hidden w-20 h-20 object-cover rounded-xl border border-gray-200 shadow-sm shrink-0">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-800 uppercase mb-1">
                                Notes / Remarks (Optional)
                            </label>
                            <input type="text" name="notes" value="{{ old('notes') }}" class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm shadow-sm" placeholder="e.g. Paid via PhonePe">
                        </div>
                    </div>

                    @php
                        $waNotifyMsg = "Hello Radhe Crackers,\nI am paying for Chit Funds Scheme #CF-" . str_pad($participant->id, 4, '0', STR_PAD_LEFT) . ".\n\n"
                            . "Customer: " . $participant->customer_name . " (" . $participant->customer_phone . ")\n"
                            . "Plan: " . ($participant->scheme->name ?? '8-Month Chit') . "\n"
                            . "Installment: Month " . $selectedInstallment->installment_number . " (Rs. " . number_format($selectedInstallment->amount, 2) . ")\n\n"
                            . "I have uploaded my payment screenshot and UTR on the portal.";
                        $waNotifyUrl = "https://wa.me/918807060809?text=" . urlencode($waNotifyMsg);
                    @endphp

                    <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                        <a href="{{ $waNotifyUrl }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 text-xs text-emerald-700 font-bold hover:underline py-1 text-center">
                            <span>💬 Also Open WhatsApp Chat</span>
                        </a>

                        <button type="submit" class="w-full sm:w-auto px-7 py-3 bg-gradient-to-r from-emerald-600 to-green-700 hover:from-emerald-700 hover:to-green-800 text-white font-extrabold text-sm rounded-xl shadow-lg hover:shadow-xl transition-all text-center">
                            ✓ Submit Payment Details &amp; Screenshot
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <!-- 8-Month Installments Schedule (Like Order Items table in checkout) -->
        <div class="mb-6">
            <h3 class="text-base sm:text-lg font-extrabold text-gray-900 mb-3">8-Month Installments Schedule</h3>
            <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm -mx-1 sm:mx-0">
                <table class="min-w-full bg-white text-xs min-w-[560px]">
                    <thead class="bg-gray-50 text-gray-600 uppercase font-bold border-b">
                        <tr>
                            <th class="px-4 py-3 text-left">Installment</th>
                            <th class="px-4 py-3 text-left">Due Date</th>
                            <th class="px-4 py-3 text-left">Amount</th>
                            <th class="px-4 py-3 text-left">Paid</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($participant->installments as $inst)
                        @php
                            $isPaid = ($inst->status === 'paid' || (float)$inst->amount_paid >= (float)$inst->amount);
                            $isUnlocked = $inst->isUnlocked();
                        @endphp
                        <tr class="{{ $inst->installment_number == $selectedInstallment->installment_number ? 'bg-amber-50/70 font-semibold' : (!$isPaid && !$isUnlocked ? 'opacity-60 bg-gray-50/50' : '') }}">
                            <td class="px-4 py-3 text-gray-900">
                                <strong>Month {{ $inst->installment_number }}</strong>
                                @if($inst->installment_number == $selectedInstallment->installment_number)
                                    <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900">
                                        Current
                                    </span>
                                @elseif(!$isPaid && !$isUnlocked)
                                    <span class="ml-1.5 inline-flex items-center px-1.5 py-0.2 rounded-full text-[9px] font-bold bg-gray-200 text-gray-600">
                                        🔒 Locked
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                On or before <strong>{{ $inst->due_date ? $inst->due_date->format('d M, Y') : 'Date' }}</strong>
                            </td>
                            <td class="px-4 py-3 font-extrabold text-gray-900">
                                ₹{{ number_format($inst->amount, 2) }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                ₹{{ number_format($inst->amount_paid, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                @if($isPaid)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-green-100 text-green-800">
                                        ✓ Paid
                                    </span>
                                @elseif($isUnlocked)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-yellow-100 text-yellow-800">
                                        Pending / Due
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-gray-100 text-gray-500">
                                        🔒 Locked
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($isPaid)
                                    <span class="text-emerald-600 font-bold">✓ Paid</span>
                                @elseif($inst->installment_number == $selectedInstallment->installment_number)
                                    <span class="text-amber-700 font-bold bg-amber-100 px-2 py-0.5 rounded">Active Selection</span>
                                @elseif($isUnlocked)
                                    <a href="{{ route('chit-funds.payment', ['id' => $participant->id, 'installment' => $inst->installment_number]) }}" class="px-3 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded text-[11px] font-bold shadow-sm transition">
                                        Pay Month {{ $inst->installment_number }}
                                    </a>
                                @else
                                    <span class="text-gray-400 text-[11px] font-semibold cursor-not-allowed">🔒 Locked ({{ $inst->unlock_date ? $inst->unlock_date->format('d M') : 'Schedule' }})</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Action Buttons (Identical to user.orders.show) -->
        <div class="flex flex-wrap gap-4 pt-4 border-t border-gray-100">
            <a href="{{ route('chit-funds.dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors font-medium text-sm">
                ← Go to My Chit Dashboard
            </a>
            <a href="{{ route('chit-funds.receipt', $participant->id) }}" target="_blank" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors font-medium text-sm">
                📄 Download Registration Slip (PDF)
            </a>
            <a href="{{ route('chit-funds.index') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg transition-colors font-medium text-sm">
                🪙 Explore Other Schemes
            </a>
        </div>
    </div>
</div>

<script>
function copyUpiId() {
    navigator.clipboard.writeText('radhecrakers@tmb');
    alert('UPI ID copied: radhecrakers@tmb');
}

function previewPaymentScreenshot(event) {
    const input = event.target;
    const preview = document.getElementById('paymentScreenshotPreview');
    if (!preview) return;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = '';
        preview.classList.add('hidden');
    }
}
</script>
@endsection

