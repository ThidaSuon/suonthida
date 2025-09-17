<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Product;
use Carbon\Carbon;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        // --- Sale 1 ---
        $sale1 = Sale::create([
            'date_time' => Carbon::now(),
            'user_id' => 1, // admin_main
            'total' => 2.75,
            'paid' => 3.00
        ]);

        // Add items to Sale 1
        $product1 = Product::find(1); // Coca-cola
        $product3 = Product::find(3); // Lays Chips

        $sale1->saleItems()->create([
            'product_id' => $product1->id,
            'qty' => 2,
            'cost' => $product1->cost,
            'price' => $product1->price
        ]); // 2 x 0.75 = 1.50

        $sale1->saleItems()->create([
            'product_id' => $product3->id,
            'qty' => 1,
            'cost' => $product3->cost,
            'price' => $product3->price
        ]); // 1 x 1.25 = 1.25
        // Total should be 2.75
    }
}