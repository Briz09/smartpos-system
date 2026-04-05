<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 20px;
        }

        h1, h2, h3 {
            margin: 0 0 10px 0;
        }

        .header {
            margin-bottom: 20px;
        }

        .meta {
            margin-bottom: 20px;
            font-size: 12px;
        }

        .summary-table,
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .summary-table td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .data-table th {
            background: #f2f2f2;
        }

        .section-title {
            margin-top: 25px;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Smart POS Sales Report</h1>
        <div class="meta">
            <strong>Period:</strong>
            {{ $startDate->format('F d, Y') }} to {{ $endDate->format('F d, Y') }}
        </div>
    </div>

    <table class="summary-table">
        <tr>
            <td><strong>Total Sales</strong><br>₱{{ number_format($totalSales, 2) }}</td>
            <td><strong>Total Transactions</strong><br>{{ $totalTransactions }}</td>
            <td><strong>Total Items Sold</strong><br>{{ $totalItemsSold }}</td>
        </tr>
    </table>

    <div class="section-title">Daily Sales Summary</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Transactions</th>
                <th>Total Sales</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dailySales as $day)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($day->sale_date)->format('M d, Y') }}</td>
                    <td>{{ $day->total_transactions }}</td>
                    <td>₱{{ number_format($day->total_amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No daily sales summary available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Top 10 Best-Selling Products</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity Sold</th>
                <th>Revenue</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bestSellingProducts as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                    <td>{{ $item->total_qty }}</td>
                    <td>₱{{ number_format($item->total_revenue, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No product sales data available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Sales Transactions</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Sale ID</th>
                <th>Date</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($sale->sale_datetime)->format('M d, Y h:i A') }}</td>
                    <td>₱{{ number_format($sale->total_amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No sales found for this date range.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>