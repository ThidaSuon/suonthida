<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function store(Request $request)
    {
        $cart = $request->cart;
        $total = $request->total;

        // Use a database transaction to ensure data integrity
        DB::transaction(function () use ($cart, $total) {
            // 1. Create a new Sale
            $sale = Sale::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'paid' => $total, // Assuming paid in full for now
                'date_time' => now(),
            ]);

            // 2. Create Sale Items and update product stock
            foreach ($cart as $item) {
                // Create the sale item record
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'cost' => Product::find($item['id'])->cost, // Get cost from product
                ]);

                // 3. Decrement the product stock
                Product::find($item['id'])->decrement('stock', $item['qty']);
            }
        });

        return response()->json(['message' => 'Sale completed successfully!']);
    }
}