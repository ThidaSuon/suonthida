<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * GET /api/products
     */
    public function index()
    {
        // Return all products, including their category relationship
        return Product::with('category')->orderBy('name')->get();
    }

    /**
     * Store a newly created resource in storage.
     * POST /api/products
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'cost' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::create($validatedData);

        return response()->json($product, 201); // 201 = Created
    }

    /**
     * Display the specified resource.
     * GET /api/products/{product}
     */
    public function show(Product $product)
    {
        // Return the specific product, loading its category info
        return $product->load('category');
    }

    /**
     * Update the specified resource in storage.
     * PUT/PATCH /api/products/{product}
     */
    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'category_id' => 'sometimes|required|exists:categories,id',
            'cost' => 'sometimes|required|numeric|min:0',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
        ]);

        $product->update($validatedData);

        return response()->json($product);
    }

    /**
     * Remove the specified resource from storage.
     * DELETE /api/products/{product}
     */
    public function destroy(Product $product)
    {
        $product->delete();

        // Return a 204 No Content response on successful deletion
        return response()->noContent();
    }
}