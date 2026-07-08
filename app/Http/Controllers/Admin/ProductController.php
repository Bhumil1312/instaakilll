<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return Product::with('category')->orderBy('sort_order')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'actives' => 'nullable|string|max:255',
            'use_cases' => 'nullable|string|max:255',
            'pack_sizes' => 'nullable|array',
            'pack_sizes.*' => 'string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['sort_order'] ??= 0;

        return Product::create($data);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'actives' => 'nullable|string|max:255',
            'use_cases' => 'nullable|string|max:255',
            'pack_sizes' => 'nullable|array',
            'pack_sizes.*' => 'string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $product->update($data);
        return $product->fresh()->load('category');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->noContent();
    }
}
