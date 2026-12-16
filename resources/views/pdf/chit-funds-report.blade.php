<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Chit Funds Report - Radhe Crackers</title>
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
        body, th, td, div, span, p, h1, h2, h3 {
            font-family: 'DejaVu Sans', 'Noto Sans Tamil', Arial, sans-serif;
        }
        body {
            font-size: 11px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #b37a2c;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1e093b;
            font-size: 22px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            color: #666;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 7px 6px;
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
            background-color: #f9f9f9;
        }
        .badge {
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
        }
        .badge-active { background: #e0f2fe; color: #0369a1; }
        .badge-completed { background: #dcfce7; color: #15803d; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Radhe Crackers - Chit Funds Report</h1>
        <p>Generated on {{ date('d M Y, h:i A') }} | Total Participants: {{ $participants->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Participant</th>
                <th>Phone</th>
                <th>City</th>
                <th>Scheme</th>
                <th>Monthly</th>
                <th>Total Scheme</th>
                <th>Bonus</th>
                <th>Benefit</th>
                <th>Paid</th>
                <th>Months</th>
                <th>Status</th>
                <th>Free 30-Shot</th>
            </tr>
        </thead>
        <tbody>
            @foreach($participants as $index => $part)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $part->customer_name }}</strong></td>
                <td>{{ $part->customer_phone }}</td>
                <td>{{ $part->customer_city ?: '-' }}</td>
                <td>{{ $part->scheme->name ?? 'N/A' }}</td>
                <td>₹{{ number_format($part->monthly_installment, 0) }}</td>
                <td>₹{{ number_format($part->total_scheme_amount, 0) }}</td>
                <td>₹{{ number_format($part->bonus_amount, 0) }}</td>
                <td><strong>₹{{ number_format($part->total_benefit, 0) }}</strong></td>
                <td>₹{{ number_format($part->total_paid, 0) }}</td>
                <td>{{ $part->installments_completed }}/8</td>
                <td>
                    <span class="badge {{ $part->status === 'completed' ? 'badge-completed' : 'badge-active' }}">
                        {{ strtoupper($part->status) }}
                    </span>
                </td>
                <td>{{ $part->is_first_ten_offer ? 'YES (Free)' : 'No' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Radhe Crackers Chit Funds Management • Sivakasi</p>
    </div>
</body>
</html>

