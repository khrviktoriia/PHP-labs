<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::query()
            ->with(['category:id,name', 'tags:id,name'])
            ->where('is_active', true)
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $products,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'sku' => ['required', 'string', 'unique:products,sku'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $product = Product::create($validated);

        if (! empty($validated['tags'])) {
            $product->tags()->sync($validated['tags']);
        }

        $product->load(['category:id,name', 'tags:id,name']);

        return response()->json([
            'status' => 'created',
            'data' => $product,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $product = Product::with(['category', 'tags'])->findOrFail((int) $id);

        return response()->json([
            'status' => 'success',
            'data' => $product,
        ], 200);
    }
}
