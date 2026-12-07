<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Read - عرض جميع المنتجات
    public function index()
    {
        $products = Product::all();

        return response()->json($products, 200);
    }

    // Read - عرض منتج واحد
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return response()->json($product, 200);
    }

    // Create - إضافة منتج
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'image' => 'required|string|max:255',
            'stock' => 'required|integer|min:0|max:4294967295',
            'is_featured' => 'sometimes|boolean',
        ]);

        $product = Product::create($data);

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);
    }

    // Update - تعديل منتج
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0|max:99999999.99',
            'image' => 'sometimes|required|string|max:255',
            'stock' => 'sometimes|required|integer|min:0|max:4294967295',
            'is_featured' => 'sometimes|boolean',
        ]);

        $product->update($data);

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ], 200);
    }

    // Delete - حذف منتج
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }
}