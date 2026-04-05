<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\InventoryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class InventoryAuditReportController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        $columns = Schema::getColumnListing('ingredients');
        $possible = ['current_stock', 'stock', 'quantity', 'qty'];
        $stockColumn = collect($possible)->first(fn ($c) => in_array($c, $columns));

        $ingredients = Ingredient::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->get();

        $logsQuery = InventoryLog::query();

        if ($dateFrom) {
            $logsQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $logsQuery->whereDate('created_at', '<=', $dateTo);
        }

        $logs = $logsQuery->get()->groupBy('ingredient_id');

        $auditRows = $ingredients->map(function ($ingredient) use ($logs, $stockColumn) {
            $ingredientLogs = $logs->get($ingredient->id, collect());

            $totalIn = (float) $ingredientLogs
                ->where('movement_type', 'IN')
                ->sum('qty');

            $totalOut = (float) $ingredientLogs
                ->where('movement_type', 'OUT')
                ->sum('qty');

            $salesDeduction = (float) $ingredientLogs
                ->where('reference_type', 'SALE')
                ->sum('qty');

            $manualStockIn = (float) $ingredientLogs
                ->where('reference_type', 'STOCKIN')
                ->sum('qty');

            $adjustmentTotal = (float) $ingredientLogs
                ->where('reference_type', 'ADJUSTMENT')
                ->sum('qty');

            $entryCount = $ingredientLogs->count();

            $currentStock = $stockColumn ? (float) $ingredient->{$stockColumn} : 0;
            $threshold = (float) ($ingredient->threshold_level ?? 0);
            $criticalThreshold = max(1, $threshold / 2);

            if ($currentStock <= 0) {
                $status = 'Out of Stock';
            } elseif ($threshold > 0 && $currentStock <= $criticalThreshold) {
                $status = 'Critical';
            } elseif ($threshold > 0 && $currentStock <= $threshold) {
                $status = 'Low';
            } else {
                $status = 'Good';
            }

            return [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'unit' => $ingredient->unit,
                'current_stock' => $currentStock,
                'threshold_level' => $threshold,
                'status' => $status,
                'total_in' => $totalIn,
                'total_out' => $totalOut,
                'sales_deduction' => $salesDeduction,
                'manual_stock_in' => $manualStockIn,
                'adjustment_total' => $adjustmentTotal,
                'entry_count' => $entryCount,
            ];
        });

        $summary = [
            'ingredient_count' => $auditRows->count(),
            'good_count' => $auditRows->where('status', 'Good')->count(),
            'low_count' => $auditRows->where('status', 'Low')->count(),
            'critical_count' => $auditRows->where('status', 'Critical')->count(),
            'out_count' => $auditRows->where('status', 'Out of Stock')->count(),
        ];

        return view('reports.inventory-audit', compact(
            'auditRows',
            'summary',
            'search',
            'dateFrom',
            'dateTo'
        ));
    }
}