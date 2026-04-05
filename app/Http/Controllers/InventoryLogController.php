<?php

namespace App\Http\Controllers;

use App\Models\InventoryLog;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $userId = $request->user_id;
        $ingredientId = $request->ingredient_id;
        $movementType = $request->movement_type;
        $referenceType = $request->reference_type;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        $logs = $this->filteredLogsQuery($request)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $users = User::orderBy('name')->get();
        $ingredients = Ingredient::orderBy('name')->get();

        return view('inventory-logs.index', compact(
            'logs',
            'search',
            'userId',
            'ingredientId',
            'movementType',
            'referenceType',
            'dateFrom',
            'dateTo',
            'users',
            'ingredients'
        ));
    }

    public function productionHistory(Request $request)
    {
        $search = $request->search;
        $userId = $request->user_id;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        $users = User::orderBy('name')->get();

        $history = $this->buildProductionHistory($request);

        return view('kitchen-production.history', compact(
            'history',
            'search',
            'userId',
            'dateFrom',
            'dateTo',
            'users'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $logs = $this->filteredLogsQuery($request)
            ->latest()
            ->get();

        $filename = 'inventory_logs_' . now()->format('Y_m_d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->streamDownload(function () use ($logs) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Date',
                'User',
                'Ingredient',
                'Movement',
                'Quantity',
                'Reference Type',
                'Reference ID',
                'Remarks',
            ]);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    optional($log->created_at)->format('Y-m-d h:i A'),
                    $log->user->name ?? 'System / Unknown',
                    $log->ingredient->name ?? $log->ingredient_name ?? 'Deleted Ingredient',
                    $log->movement_type,
                    number_format((float) $log->qty, 3, '.', ''),
                    $log->reference_type,
                    $log->reference_id,
                    $log->remarks,
                ]);
            }

            fclose($handle);
        }, $filename, $headers);
    }

    private function filteredLogsQuery(Request $request)
    {
        $search = $request->search;
        $userId = $request->user_id;
        $ingredientId = $request->ingredient_id;
        $movementType = $request->movement_type;
        $referenceType = $request->reference_type;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        return InventoryLog::with(['ingredient', 'user'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('ingredient', function ($iq) use ($search) {
                        $iq->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhere('ingredient_name', 'like', '%' . $search . '%')
                    ->orWhere('movement_type', 'like', '%' . $search . '%')
                    ->orWhere('reference_type', 'like', '%' . $search . '%')
                    ->orWhere('remarks', 'like', '%' . $search . '%');
                });
            })
            ->when($userId, function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->when($ingredientId, function ($query) use ($ingredientId) {
                $query->where('ingredient_id', $ingredientId);
            })
            ->when($movementType, function ($query) use ($movementType) {
                $query->where('movement_type', $movementType);
            })
            ->when($referenceType, function ($query) use ($referenceType) {
                $query->where('reference_type', $referenceType);
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            });
    }

    private function buildProductionHistory(Request $request): Collection
    {
        $logs = InventoryLog::with(['user'])
            ->where('reference_type', 'PRODUCTION')
            ->when($request->search, function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('remarks', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($request->user_id, function ($query) use ($request) {
                $query->where('user_id', $request->user_id);
            })
            ->when($request->date_from, function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->date_to, function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->date_to);
            })
            ->latest()
            ->get();

        if ($logs->isEmpty()) {
            return collect();
        }

        $productIds = $logs->pluck('reference_id')->filter()->unique()->values();

        $productsById = Product::whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        return $logs
            ->groupBy(function ($log) {
                $timestamp = optional($log->created_at)->format('Y-m-d H:i:s');
                $userId = $log->user_id ?? 'system';
                $referenceId = $log->reference_id ?? 'none';
                $remarksHash = md5((string) $log->remarks);

                return "{$timestamp}|{$userId}|{$referenceId}|{$remarksHash}";
            })
            ->map(function ($group) use ($productsById) {
                $first = $group->first();
                $remarks = (string) ($first->remarks ?? '');
                $producedQty = $this->extractProducedQty($remarks);
                $product = $productsById->get($first->reference_id);

                return [
                    'created_at' => $first->created_at,
                    'user_name' => $first->user->name ?? 'System / Unknown',
                    'product_name' => $product->name ?? ('Product #' . ($first->reference_id ?? 'N/A')),
                    'product_id' => $first->reference_id,
                    'produced_qty' => $producedQty,
                    'remarks' => $remarks,
                    'ingredients_used_count' => $group->count(),
                    'ingredient_items' => $group->map(function ($log) {
                        return [
                            'ingredient_name' => $log->ingredient_name ?? optional($log->ingredient)->name ?? 'Deleted Ingredient',
                            'qty' => (float) $log->qty,
                        ];
                    })->values(),
                ];
            })
            ->sortByDesc(function ($item) {
                return optional($item['created_at'])->timestamp ?? 0;
            })
            ->values();
    }

    private function extractProducedQty(string $remarks): int
    {
        if (preg_match('/\((\d+)\s+portion/i', $remarks, $matches)) {
            return (int) $matches[1];
        }

        return 0;
    }
}