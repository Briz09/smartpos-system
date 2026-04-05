<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Support\ActivityLogger;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'cashier_id' => ['required', 'integer', 'exists:users,id'],
                'payment_method' => ['required', 'in:cash,gcash,card,other'],
                'amount_paid' => ['required', 'numeric', 'min:0'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
                'items.*.qty' => ['required', 'integer', 'min:1'],
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (int) $item['qty'];

                if ((int) $product->stock_qty < $qty) {
                    return response()->json([
                        'message' => "Not enough finished stock for {$product->name}. Available: {$product->stock_qty}",
                    ], 422);
                }

                $total += (float) $product->price * $qty;
            }

            $amountPaid = (float) $request->amount_paid;

            if ($amountPaid < $total) {
                return response()->json([
                    'message' => 'Amount paid is insufficient.',
                ], 422);
            }

            $change = $amountPaid - $total;

            $sale = Sale::create([
                'cashier_id' => $request->cashier_id,
                'total_amount' => $total,
                'payment_method' => $request->payment_method,
                'amount_paid' => $amountPaid,
                'change_amount' => $change,
                'sale_datetime' => now(),
            ]);

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (int) $item['qty'];
                $unitPrice = (float) $product->price;
                $lineTotal = $unitPrice * $qty;
                $oldProductStock = (int) $product->stock_qty;

                if ($oldProductStock < $qty) {
                    DB::rollBack();

                    return response()->json([
                        'message' => "Not enough finished stock for {$product->name}. Available: {$oldProductStock}",
                    ], 422);
                }

                $product->stock_qty = $oldProductStock - $qty;
                $product->save();

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ]);
            }

            ActivityLogger::log(
                'sales',
                'checkout',
                'Processed sale transaction #' . $sale->id,
                [
                    'sale_id' => $sale->id,
                    'cashier_id' => $sale->cashier_id,
                    'total_amount' => $sale->total_amount,
                    'payment_method' => $sale->payment_method,
                    'item_count' => count($request->items),
                ],
                $sale->cashier_id
            );

            DB::commit();

            return response()->json([
                'message' => 'Sale completed successfully.',
                'sale_id' => $sale->id,
                'total' => $total,
                'change' => $change,
                'receipt_url' => route('receipts.show', $sale),
                'transaction_url' => route('reports.sales.show', $sale),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}