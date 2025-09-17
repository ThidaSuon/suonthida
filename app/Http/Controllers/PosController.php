<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Make sure you have this 'use' statement at the top

class PosController extends Controller
{
    /**
     * Display the POS screen with products.
     */
    public function index(Request $request)
    {
        // FIX: This line creates the base query builder instance. It was missing before.
        $query = Product::query();

        // If a search term is provided in the URL, filter the products
        if ($request->has('search') && $request->input('search') != '') {
            $searchTerm = $request->input('search');
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }

        // Now, execute the query to get the final list of products
        $products = $query->latest()->get();

        // Return the 'welcome' view and pass the products variable to it
        return view('welcome', ['products' => $products]);
    }

    /**
     * Add a product to the cart/order (example logic).
     */
    public function add(Product $product)
    {
        // This is example logic. You would typically add the product to the session here.
        return redirect()->route('pos.index')->with('success', $product->name . ' added to order!');
    }
}