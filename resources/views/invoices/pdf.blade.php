<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 13px;
            color: #000;
        }

        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .header-left {
            float: left;
            width: 60%;
        }

        .header-right {
            float: right;
            width: 40%;
            text-align: right;
        }

        .invoice-title {
            font-size: 26px;
            font-weight: bold;
            color: #1f6feb;
        }

        .clear {
            clear: both;
        }

        .divider {
            border-top: 3px solid #1f6feb;
            margin: 20px 0;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-table td {
            vertical-align: top;
            width: 50%;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 6px;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table.items th {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            background: #f5f5f5;
        }

        table.items td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .amount {
            text-align: right;
        }

        .total {
            margin-top: 15px;
            text-align: right;
            font-size: 16px;
            font-weight: bold;
        }

        .logo {
            max-width: 150px;
        }
    </style>
</head>
<body>

{{-- HEADER --}}
<div class="header">
    <div class="header-left">
        <div class="invoice-title">INVOICE</div>
        <p>
            <strong>Invoice No:</strong> {{ $invoice->invoice_number ?? 'N/A' }}<br>
            <strong>Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') }}<br>
            <strong>Billing Period:</strong> {{ $invoice->billing_period ?? 'N/A' }}<br>
            <strong>Status:</strong> {{ ucfirst($invoice->status) }}
        </p>
    </div>

    <div class="header-right">
        <img src="{{ public_path('images/logo.png') }}" class="logo">
    </div>
</div>

<div class="clear"></div>

<div class="divider"></div>

{{-- FROM / BILL TO --}}
<table class="info-table">
    <tr>
        <td>
            <div class="section-title">From</div>
            <strong>{{ $invoice->from_name }}</strong><br>
            {{ $invoice->from_contact }}<br>
            {{ $invoice->from_number }}<br>
            {!! nl2br(e($invoice->from_address)) !!}
        </td>
        <td>
            <div class="section-title">Bill To</div>
            <strong>{{ $invoice->to_name }}</strong><br>
            {!! nl2br(e($invoice->to_address)) !!}<br>
            <strong>{{ $invoice->to_country }}</strong>
        </td>
    </tr>

    <tr>
        <td>
            <div class="section-title">Payment Method</div>
            <strong>{{ $invoice->payment_method }}</strong>
        </td>
        <td>
            <div class="section-title">Payment Info</div>
            {{ $invoice->payment_info }}
        </td>
    </tr>


    <tr>
        <td colspan="2">
            <div class="section-title">Reference</div>
            {{ $invoice->reference }}
        </td>
    </tr>
</table>

{{-- ITEMS --}}
<table class="items">
    <thead>
    <tr>
        <th>Description</th>
        <th class="amount">Amount</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>{{ $invoice->description }}</td>
        <td class="amount">
            {{ $invoice->currency }} {{ number_format($invoice->amount, 2) }}
        </td>
    </tr>
    </tbody>
</table>

<div class="total">
    Total: {{ $invoice->currency }} {{ number_format($invoice->amount, 2) }}
</div>

</body>
</html>
