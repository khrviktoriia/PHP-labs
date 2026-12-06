<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $items = Product::with(['category', 'tags'])->orderBy('id', 'desc')->paginate(10);

        return view('catalog.index', compact('items'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('catalog.create', compact('categories', 'tags'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', 'unique:products,sku'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $product = Product::create($validated);

        if (! empty($validated['tags'])) {
            $product->tags()->sync($validated['tags']);
        }

        return redirect()->route('catalog.index')->with('success', 'Товар успішно створено!');
    }

    public function show(Product $catalog): View
    {
        $catalog->load(['category', 'tags']);

        return view('catalog.show', ['item' => $catalog]);
    }

    public function edit(Product $catalog): View
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $catalog->load('tags');

        return view('catalog.edit', compact('catalog', 'categories', 'tags'));
    }

    public function update(Request $request, Product $catalog): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', Rule::unique('products', 'sku')->ignore($catalog->id)],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $catalog->update($validated);
        $catalog->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('catalog.index')->with('success', 'Товар успішно оновлено!');
    }

    public function destroy(Product $catalog): RedirectResponse
    {
        $catalog->delete();

        return redirect()->route('catalog.index')->with('success', 'Товар успішно видалено!');
    }
}
