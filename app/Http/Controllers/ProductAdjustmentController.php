<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductAdjustmentLog;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductAdjustmentController extends Controller
{
    public function create(Request $request)
    {
        $selectedProductId = $request->get('product_id');

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        $recentAdjustments = ProductAdjustmentLog::with(['product', 'user'])
            ->latest()
            ->take(12)
            ->get();

        return view('product-adjustment.create', compact(
            'products',
            'selectedProductId',
            'recentAdjustments'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'adjustment_type' => [
                'required',
                Rule::in([
                    'expired',
                    'damaged',
                    'spoilage',
                    'staff_meal',
                    'manual_correction',
                    'returned_disposal',
                ]),
            ],
            'qty' => ['required', 'integer', 'min:1'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            $deductQty = (int) $validated['qty'];
            $oldStock = (int) ($product->stock_qty ?? 0);

            if ($oldStock < $deductQty) {
                abort(422, "Only {$oldStock} portion(s) of {$product->name} are available for adjustment.");
            }

            $newStock = $oldStock - $deductQty;
            $product->stock_qty = $newStock;
            $product->save();

            ProductAdjustmentLog::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'adjustment_type' => $validated['adjustment_type'],
                'qty' => $deductQty,
                'old_stock' => $oldStock,
                'new_stock' => $newStock,
                'remarks' => $validated['remarks'] ?? null,
            ]);

            if (class_exists(ActivityLogger::class)) {
                ActivityLogger::log(
                    'product_adjustment',
                    'create',
                    'Adjusted product stock: ' . $product->name,
                    [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'adjustment_type' => $validated['adjustment_type'],
                        'qty_deducted' => $deductQty,
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'remarks' => $validated['remarks'] ?? null,
                    ],
                    Auth::id()
                );
            }
        });

        return redirect()
            ->route('product-adjustment.create', ['product_id' => $validated['product_id']])
            ->with('success', 'Product adjustment recorded successfully.');
    }

    public function history(Request $request)
    {
        $search = $request->search;
        $productId = $request->product_id;
        $adjustmentType = $request->adjustment_type;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        $logs = ProductAdjustmentLog::with(['product', 'user'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhere('adjustment_type', 'like', '%' . $search . '%')
                    ->orWhere('remarks', 'like', '%' . $search . '%');
                });
            })
            ->when($productId, function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->when($adjustmentType, function ($query) use ($adjustmentType) {
                $query->where('adjustment_type', $adjustmentType);
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('product-adjustment.history', compact(
            'logs',
            'products',
            'search',
            'productId',
            'adjustmentType',
            'dateFrom',
            'dateTo'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $logs = ProductAdjustmentLog::with(['product', 'user'])
            ->when($request->search, function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->whereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhere('adjustment_type', 'like', '%' . $search . '%')
                    ->orWhere('remarks', 'like', '%' . $search . '%');
                });
            })
            ->when($request->product_id, function ($query) use ($request) {
                $query->where('product_id', $request->product_id);
            })
            ->when($request->adjustment_type, function ($query) use ($request) {
                $query->where('adjustment_type', $request->adjustment_type);
            })
            ->when($request->date_from, function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->date_to, function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->date_to);
            })
            ->latest()
            ->get();

        $filename = 'product_adjustments_' . now()->format('Y_m_d_His') . '.csv';

        return response()->streamDownload(function () use ($logs) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Date',
                'Product',
                'User',
                'Type',
                'Qty Removed',
                'Old Stock',
                'New Stock',
                'Remarks',
            ]);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    optional($log->created_at)->format('Y-m-d h:i A'),
                    $log->product->name ?? 'Unknown Product',
                    $log->user->name ?? 'System / Unknown',
                    $log->adjustment_type,
                    $log->qty,
                    $log->old_stock,
                    $log->new_stock,
                    $log->remarks,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}