<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Coca-Cola',
            'category_id' => 1, // Beverages
            'photo' => 'coca-cola.jpg',
            'cost' => 0.30,
            'price' => 0.75,
            'stock' => 200
        ]);

        Product::create([
            'name' => 'Sting',
            'category_id' => 1, // Beverages
            'photo' => 'sting.jpg',
            'cost' => 0.35,
            'price' => 0.80,
            'stock' => 150
        ]);
        Product::create([
            'name' => 'Krud',
            'category_id' => 1, // Beverages
            'photo' => 'krud.jpg',
            'cost' => 0.55,
            'price' => 0.80,
            'stock' => 100
        ]);
        Product::create([
            'name' => 'Redbull',
            'category_id' => 1, // Beverages
            'photo' => 'redbull.jpg',
            'cost' => 1.95,
            'price' => 1.7,
            'stock' => 190
        ]);
        Product::create([
            'name' => 'Prime',
            'category_id' => 1, // Beverages
            'photo' => 'prime.jpg',
            'cost' => 2.55,
            'price' => 2.80,
            'stock' => 100
        ]);

        Product::create([
            'name' => 'Potato Chips',
            'category_id' => 2, // Snacks
            'photo' => 'potato-chips.jpg',
            'cost' => 0.50,
            'price' => 1.25,
            'stock' => 100
        ]);
        Product::create([
            'name' => 'Hamburger',
            'category_id' => 2, // Snacks
            'photo' => 'hamburger.jpg',
            'cost' => 2.50,
            'price' => 5.25,
            'stock' => 10
        ]);
        Product::create([
            'name' => 'Fried-Potato',
            'category_id' => 2, // Snacks
            'photo' => 'fried-potato.jpg',
            'cost' => 1.50,
            'price' => 2.25,
            'stock' => 120
        ]);
        Product::create([
            'name' => 'Angkor',
            'category_id' => 1, // Beverages
            'photo' => 'angkor.jpg',
            'cost' => 0.55,
            'price' => 1.80,
            'stock' => 110
        ]);
        Product::create([
            'name' => 'USB-C',
            'category_id' => 3, // Electronics
            'photo' => 'usb-c.jpg',
            'cost' => 2.00,
            'price' => 5.00,
            'stock' => 50
        ]);
    }
}