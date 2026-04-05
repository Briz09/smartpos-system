<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth()->startOfDay();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth()->endOfDay();

        $sales = Sale::whereBetween('sale_datetime', [$startDate, $endDate])
            ->orderByDesc('sale_datetime')
            ->paginate(10)
            ->withQueryString();

        $totalSales = Sale::whereBetween('sale_datetime', [$startDate, $endDate])
            ->sum('total_amount');

        $totalTransactions = Sale::whereBetween('sale_datetime', [$startDate, $endDate])
            ->count();

        $totalItemsSold = SaleItem::whereHas('sale', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_datetime', [$startDate, $endDate]);
        })->sum('qty');

        $dailySales = Sale::select(
                DB::raw('DATE(sale_datetime) as sale_date'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('COUNT(*) as total_transactions')
            )
            ->whereBetween('sale_datetime', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(sale_datetime)'))
            ->orderBy('sale_date', 'asc')
            ->get();

        $bestSellingProducts = SaleItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(line_total) as total_revenue')
            )
            ->with('product')
            ->whereHas('sale', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('sale_datetime', [$startDate, $endDate]);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        $dailyChartLabels = $dailySales->map(function ($day) {
            return Carbon::parse($day->sale_date)->format('M d');
        })->values();

        $dailyChartSales = $dailySales->map(function ($day) {
            return (float) $day->total_amount;
        })->values();

        $topProductChartLabels = $bestSellingProducts->map(function ($item) {
            return $item->product->name ?? 'Deleted Product';
        })->values();

        $topProductChartQty = $bestSellingProducts->map(function ($item) {
            return (int) $item->total_qty;
        })->values();

        return view('reports.sales', compact(
            'sales',
            'startDate',
            'endDate',
            'totalSales',
            'totalTransactions',
            'totalItemsSold',
            'dailySales',
            'bestSellingProducts',
            'dailyChartLabels',
            'dailyChartSales',
            'topProductChartLabels',
            'topProductChartQty'
        ));
    }

    public function showSale(Sale $sale)
    {
        $sale->load(['items.product']);

        return view('reports.sale-show', compact('sale'));
    }

    public function exportSalesPdf(Request $request)
    {
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth()->startOfDay();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth()->endOfDay();

        $sales = Sale::whereBetween('sale_datetime', [$startDate, $endDate])
            ->orderByDesc('sale_datetime')
            ->get();

        $totalSales = Sale::whereBetween('sale_datetime', [$startDate, $endDate])
            ->sum('total_amount');

        $totalTransactions = Sale::whereBetween('sale_datetime', [$startDate, $endDate])
            ->count();

        $totalItemsSold = SaleItem::whereHas('sale', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_datetime', [$startDate, $endDate]);
        })->sum('qty');

        $dailySales = Sale::select(
                DB::raw('DATE(sale_datetime) as sale_date'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('COUNT(*) as total_transactions')
            )
            ->whereBetween('sale_datetime', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(sale_datetime)'))
            ->orderBy('sale_date', 'asc')
            ->get();

        $bestSellingProducts = SaleItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(line_total) as total_revenue')
            )
            ->with('product')
            ->whereHas('sale', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('sale_datetime', [$startDate, $endDate]);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        $pdf = Pdf::loadView('reports.sales-pdf', compact(
            'sales',
            'startDate',
            'endDate',
            'totalSales',
            'totalTransactions',
            'totalItemsSold',
            'dailySales',
            'bestSellingProducts'
        ))->setPaper('a4', 'portrait');

        $fileName = 'sales_report_' . $startDate->format('Ymd') . '_to_' . $endDate->format('Ymd') . '.pdf';

        return $pdf->download($fileName);
    }
}