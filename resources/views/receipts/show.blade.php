<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #{{ $sale->id }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 24px;
        }

        .page-wrap {
            max-width: 420px;
            margin: 0 auto;
        }

        .actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-secondary {
            background: #4b5563;
            color: #fff;
        }

        .receipt {
            background: #fff;
            border: 1px solid #d1d5db;
            padding: 20px;
            color: #111827;
        }

        .center {
            text-align: center;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 13px;
            color: #4b5563;
            margin-bottom: 16px;
        }

        .meta,
        .totals,
        .items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .meta td,
        .totals td,
        .items th,
        .items td {
            padding: 6px 0;
            font-size: 14px;
            vertical-align: top;
        }

        .items th {
            text-align: left;
            border-bottom: 1px dashed #9ca3af;
            padding-bottom: 8px;
        }

        .items td {
            border-bottom: 1px dashed #e5e7eb;
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .divider {
            border-top: 1px dashed #9ca3af;
            margin: 12px 0;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            margin-top: 18px;
            color: #4b5563;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .actions {
                display: none;
            }

            .page-wrap {
                max-width: 100%;
                margin: 0;
            }

            .receipt {
                border: none;
                padding: 0;
            }

            @page {
                size: 80mm auto;
                margin: 8mm;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="actions">
            <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
            <a href="{{ route('reports.sales.show', $sale) }}" class="btn btn-secondary">View Transaction</a>
            <a href="{{ route('pos.index') }}" class="btn btn-secondary">Back to POS</a>
        </div>

        <div class="receipt">
            <div class="center">
                <div class="title">Smart POS</div>
                <div class="subtitle">Official Sales Receipt</div>
            </div>

            <table class="meta">
                <tr>
                    <td><span class="bold">Receipt No:</span></td>
                    <td class="text-right">#{{ $sale->id }}</td>
                </tr>
                <tr>
                    <td><span class="bold">Date:</span></td>
                    <td class="text-right">{{ \Carbon\Carbon::parse($sale->sale_datetime)->format('M d, Y') }}</td>
                </tr>
                <tr>
                    <td><span class="bold">Time:</span></td>
                    <td class="text-right">{{ \Carbon\Carbon::parse($sale->sale_datetime)->format('h:i A') }}</td>
                </tr>
                <tr>
                    <td><span class="bold">Payment:</span></td>
                    <td class="text-right">{{ strtoupper($sale->payment_method ?? 'N/A') }}</td>
                </tr>
            </table>

            <div class="divider"></div>

            <table class="items">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                        <tr>
                            <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                            <td class="text-right">{{ $item->qty }}</td>
                            <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-right">{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="divider"></div>

            <table class="totals">
                <tr>
                    <td>Subtotal</td>
                    <td class="text-right">₱{{ number_format($sale->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Amount Paid</td>
                    <td class="text-right">₱{{ number_format($sale->amount_paid ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Change</td>
                    <td class="text-right">₱{{ number_format($sale->change_amount ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td class="bold">Grand Total</td>
                    <td class="text-right bold">₱{{ number_format($sale->total_amount, 2) }}</td>
                </tr>
            </table>

            <div class="footer">
                Thank you for your purchase!
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 400);
        });
    </script>
</body>
</html>