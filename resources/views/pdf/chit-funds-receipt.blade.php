<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Chit Funds Receipt - CF-{{ str_pad($participant->id, 4, '0', STR_PAD_LEFT) }}</title>
    @php
        $tamilFontPath = public_path('fonts/NotoSansTamil-Regular.ttf');
        $tamilFontBase64 = file_exists($tamilFontPath) ? base64_encode(file_get_contents($tamilFontPath)) : '';
    @endphp
    <style>
        @if($tamilFontBase64)
        @font-face {
            font-family: 'Noto Sans Tamil';
            font-style: normal;
            font-weight: normal;
            src: url('data:font/truetype;charset=utf-8;base64,{{ $tamilFontBase64 }}') format('truetype');
        }
        @font-face {
            font-family: 'Noto Sans Tamil';
            font-style: normal;
            font-weight: bold;
            src: url('data:font/truetype;charset=utf-8;base64,{{ $tamilFontBase64 }}') format('truetype');
        }
        @endif
        body, th, td, div, span, p, h1, h2, h3, li {
            font-family: 'DejaVu Sans', 'Noto Sans Tamil', Arial, sans-serif;
        }
        body {
            font-size: 11px;
            color: #333;
            margin: 20px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #b37a2c;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1e093b;
            font-size: 24px;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            color: #666;
            font-size: 11px;
        }
        .info-box {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-col {
            width: 48%;
            vertical-align: top;
            display: inline-block;
        }
        .box {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 6px;
            background: #fafafa;
        }
        .box h3 {
            margin: 0 0 8px 0;
            font-size: 12px;
            color: #1e093b;
            border-bottom: 1px solid #eee;
            padding-bottom: 4px;
        }
        .item-row {
            margin-bottom: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #1e093b;
            color: #ffffff;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-paid { background: #dcfce7; color: #15803d; }
        .badge-pending { background: #fef3c7; color: #b45309; }
        .footer {
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 10px;
            text-align: center;
            font-size: 9px;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>RADHE CRACKERS</h1>
        <p>Premium Sivakasi Crackers Direct to Your Doorstep • Sivakasi, Tamil Nadu</p>
        <p>Helpline: +91 8807860809 / +91 8807060809 • UPI: radhecrakers@tmb</p>
        <h3 style="margin-top: 10px; color: #b37a2c;">CHIT FUNDS SAVINGS SCHEME RECEIPT</h3>
    </div>

    <table style="border: none; margin-bottom: 15px;">
        <tr style="background: none; border: none;">
            <td style="border: none; width: 50%; vertical-align: top; padding: 0;">
                <div class="box">
                    <h3>Customer Details</h3>
                    <div class="item-row"><strong>Member ID:</strong> #CF-{{ str_pad($participant->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <div class="item-row"><strong>Name:</strong> {{ $participant->customer_name }}</div>
                    <div class="item-row"><strong>Mobile:</strong> {{ $participant->customer_phone }}</div>
                    <div class="item-row"><strong>Email:</strong> {{ $participant->customer_email ?: 'N/A' }}</div>
                    <div class="item-row"><strong>Address:</strong> {{ $participant->customer_address ?: 'N/A' }}</div>
                    <div class="item-row"><strong>City / State:</strong> {{ $participant->customer_city }}, {{ $participant->customer_state }}</div>
                    <div class="item-row"><strong>Pincode:</strong> {{ $participant->customer_pincode }}</div>
                </div>
            </td>
            <td style="border: none; width: 4%;"></td>
            <td style="border: none; width: 46%; vertical-align: top; padding: 0;">
                <div class="box">
                    <h3>Scheme Summary</h3>
                    <div class="item-row"><strong>Plan:</strong> {{ $participant->scheme->name ?? 'Diwali Savings Scheme' }}</div>
                    <div class="item-row"><strong>Monthly Installment:</strong> ₹{{ number_format($participant->monthly_installment, 2) }}</div>
                    <div class="item-row"><strong>Duration:</strong> 8 Months (Due by 10th of each month)</div>
                    <div class="item-row"><strong>8 Months Total:</strong> ₹{{ number_format($participant->total_scheme_amount, 2) }}</div>
                    <div class="item-row"><strong>Bonus Added:</strong> ₹{{ number_format($participant->bonus_amount, 2) }}</div>
                    <div class="item-row"><strong>Total Cracker Benefit:</strong> ₹{{ number_format($participant->total_benefit, 2) }}</div>
                    <div class="item-row"><strong>Free 2028 Calendar:</strong> Yes (Included)</div>
                    @if($participant->is_first_ten_offer)
                    <div class="item-row" style="color: #b45309;"><strong>Special Offer:</strong> 1 FREE 30-Shot Aerial Box Included</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <h3 style="color: #1e093b; margin: 15px 0 5px 0;">8-Month Installment Schedule</h3>
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Due Date</th>
                <th>Installment</th>
                <th>Amount Paid</th>
                <th>Status</th>
                <th>Paid At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($participant->installments as $inst)
            <tr>
                <td><strong>Month {{ $inst->installment_number }}</strong></td>
                <td>{{ $inst->due_date->format('d M, Y') }}</td>
                <td>₹{{ number_format($inst->amount, 2) }}</td>
                <td>₹{{ number_format($inst->amount_paid, 2) }}</td>
                <td>
                    <span class="badge {{ $inst->status === 'paid' ? 'badge-paid' : 'badge-pending' }}">
                        {{ strtoupper($inst->status) }}
                    </span>
                </td>
                <td>{{ $inst->paid_at ? $inst->paid_at->format('d M, Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px; background: #fffbeb; border: 1px solid #fde68a; padding: 8px 12px; border-radius: 6px; font-size: 10px;">
        <strong>Important Scheme Rules:</strong>
        <ul style="margin: 4px 0 0 16px; padding: 0;">
            <li>Installments must be paid on or before the 10th of every month via UPI (radhecrakers@tmb).</li>
            <li>Scheme amount with bonus will be redeemed for Sivakasi cracker products by the end of September.</li>
            <li>Midway discontinued amounts cannot be refunded.</li>
        </ul>
    </div>

    <div class="footer">
        Receipt generated automatically on {{ date('d M, Y h:i A') }} • Radhe Crackers Official Scheme Document
    </div>

</body>
</html>

