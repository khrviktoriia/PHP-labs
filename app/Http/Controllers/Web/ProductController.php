<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function index(): View
    {
        $items = $this->productService->getPaginatedList(10);

        return view('catalog.index', compact('items'));
    }

    public function show(Product $catalog): View
    {
        $catalog->load(['category', 'tags']);

        return view('catalog.show', ['item' => $catalog]);
    }

    public function create(): View
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('catalog.create', compact('categories', 'tags'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->authorize('create', Product::class);

        $this->productService->createProduct(
            $request->validated(),
            $request->user()
        );

        return redirect()->route('catalog.index')->with('success', 'Товар успішно створено!');
    }

    public function edit(Product $catalog): View
    {
        $this->authorize('update', $catalog);

        $categories = Category::all();
        $tags = Tag::all();

        return view('catalog.edit', compact('catalog', 'categories', 'tags'));
    }

    public function update(UpdateProductRequest $request, Product $catalog): RedirectResponse
    {
        $this->authorize('update', $catalog);

        $this->productService->updateProduct($catalog, $request->validated());

        return redirect()->route('catalog.index')->with('success', 'Товар успішно оновлено!');
    }

    public function destroy(Product $catalog): RedirectResponse
    {
        $this->authorize('delete', $catalog);

        $this->productService->deleteProduct($catalog);

        return redirect()->route('catalog.index')->with('success', 'Товар успішно видалено!');
    }
}
