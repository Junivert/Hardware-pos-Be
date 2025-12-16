<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        
        // Search functionality
        if ($request->has('search') && $request->search !== '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Category filter
        if ($request->has('category') && $request->category !== '') {
            $query->where('category', $request->category);
        }
        
        $products = $query->get();
        
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'category' => 'required|string|max:255',
            'image' => 'nullable|string',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
            'size' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0'
        ]);

        $product = Product::create($validated);
        
        return response()->json($product, 201);
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'category' => 'sometimes|required|string|max:255',
            'image' => 'nullable|string',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
            'size' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0'
        ]);

        // Ensure stock is properly validated as integer
        if (isset($validated['stock'])) {
            $validated['stock'] = (int) $validated['stock'];
        }

        $product->update($validated);
        
        return response()->json($product);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        return response()->json(['message' => 'Product deleted successfully']);
    }

    public function categories()
    {
        $categories = Product::distinct()->pluck('category');
        return response()->json($categories);
    }
}