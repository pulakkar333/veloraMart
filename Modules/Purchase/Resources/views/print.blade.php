<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Details - {{ $purchase->reference }}</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 13px;
            color: #333;
            line-height: 1.4;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .info-table {
            margin-bottom: 25px;
        }
        .info-table td {
            vertical-align: top;
            width: 33.33%;
            padding: 5px;
        }
        .info-title {
            font-size: 14px;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }
        .details-table th, .details-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .details-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            background-color: #28a745;
            color: #fff;
            padding: 2px 6px;
            font-size: 10px;
            border-radius: 3px;
        }
        .summary-table {
            width: 40%;
            float: right;
            margin-top: 15px;
        }
        .summary-table td {
            padding: 5px;
            border-bottom: 1px solid #eee;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-style: italic;
            color: #777;
            clear: both;
        }
    </style>
</head>
<body>

    <!-- Logo & Header -->
    <div class="header">
        @if(file_exists(public_path('images/favicon1.png')))
            <img width="160" src="{{ public_path('images/favicon1.png') }}" alt="Logo">
        @endif
        <h3 style="margin-top: 10px; margin-bottom: 5px;">
            Reference: <strong>{{ $purchase->reference }}</strong>
        </h3>
    </div>

    <!-- 3-Column Info Table -->
    <table class="info-table">
        <tr>
            <td>
                <div class="info-title">Company Info</div>
                <strong>{{ settings()->company_name }}</strong><br>
                {{ settings()->company_address }}<br>
                Email: {{ settings()->company_email }}<br>
                Phone: {{ settings()->company_phone }}
            </td>
            <td>
                <div class="info-title">Supplier Info</div>
                <strong>{{ $supplier->supplier_name }}</strong><br>
                {{ $supplier->address }}<br>
                Email: {{ $supplier->supplier_email }}<br>
                Phone: {{ $supplier->supplier_phone }}
            </td>
            <td>
                <div class="info-title">Invoice Info</div>
                Invoice: <strong>INV/{{ $purchase->reference }}</strong><br>
                Date: {{ \Carbon\Carbon::parse($purchase->date)->format('d M, Y') }}<br>
                Status: <strong>{{ $purchase->status }}</strong><br>
                Payment: <strong>{{ $purchase->payment_status }}</strong>
            </td>
        </tr>
    </table>

    <!-- Items Table -->
    <table class="details-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Net Unit Price</th>
                <th>Quantity</th>
                <th>Discount</th>
                <th>Tax</th>
                <th>Sub Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchase->purchaseDetails as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product_name }}</strong><br>
                        <span class="badge">{{ $item->product_code }}</span>
                    </td>
                    <td>{{ format_currency($item->unit_price) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ format_currency($item->product_discount_amount) }}</td>
                    <td>{{ format_currency($item->product_tax_amount) }}</td>
                    <td>{{ format_currency($item->sub_total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals Summary -->
    <table class="summary-table">
        <tr>
            <td><strong>Discount ({{ $purchase->discount_percentage }}%)</strong></td>
            <td class="text-right">{{ format_currency($purchase->discount_amount) }}</td>
        </tr>
        <tr>
            <td><strong>Tax ({{ $purchase->tax_percentage }}%)</strong></td>
            <td class="text-right">{{ format_currency($purchase->tax_amount) }}</td>
        </tr>
        <tr>
            <td><strong>Shipping</strong></td>
            <td class="text-right">{{ format_currency($purchase->shipping_amount) }}</td>
        </tr>
        <tr style="background-color: #f8f9fa;">
            <td><strong>Grand Total</strong></td>
            <td class="text-right"><strong>{{ format_currency($purchase->total_amount) }}</strong></td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>{{ settings()->company_name }} &copy; {{ date('Y') }}</p>
    </div>

</body>
</html>