<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class ProductApiController extends Controller
{
    #[OA\Get(
        path: '/products',
        summary: 'Отримати список товарів із пагінацією',
        tags: ['Products'],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку'),
        ]
    )]
    public function index()
    {
        $products = Product::with(['category', 'tags'])->paginate(10);

        return ProductResource::collection($products);
    }

    #[OA\Get(
        path: '/products/{id}',
        summary: 'Отримати детальну інформацію про товар',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Дані товару'),
            new OA\Response(response: 404, description: 'Товар не знайдено'),
        ]
    )]
    public function show(Product $product)
    {
        $product->load(['category', 'tags']);

        return new ProductResource($product);
    }

    #[OA\Post(
        path: '/products',
        summary: 'Створити новий товар',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'sku', 'price', 'category_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Ноутбук Pro 16'),
                    new OA\Property(property: 'sku', type: 'string', example: 'NB-2026-01'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 45999.99),
                    new OA\Property(property: 'stock_quantity', type: 'integer', example: 5),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'tags', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Сутність успішно створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ (відсутній токен)'),
            new OA\Response(response: 422, description: 'Помилка валідації вхідних даних'),
        ]
    )]
    public function store(Request $request)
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

        $validated['user_id'] = $request->user()->id;
        $product = Product::create($validated);

        if (! empty($validated['tags'])) {
            $product->tags()->sync($validated['tags']);
        }

        $product->load(['category', 'tags']);

        return (new ProductResource($product))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/products/{id}',
        summary: 'Оновити власний товар',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'sku', 'price', 'category_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Оновлений Ноутбук Pro'),
                    new OA\Property(property: 'sku', type: 'string', example: 'NB-2026-01'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 42999.00),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Сутність успішно оновлено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Forbidden (спроба змінити чужий запис)'),
        ]
    )]
    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', Rule::unique('products', 'sku')->ignore($product->id)],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $product->update($validated);
        if (array_key_exists('tags', $validated)) {
            $product->tags()->sync($validated['tags'] ?? []);
        }

        $product->load(['category', 'tags']);

        return new ProductResource($product);
    }

    #[OA\Delete(
        path: '/products/{id}',
        summary: 'Видалити власний товар',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Товар видалено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Forbidden (спроба видалити чужий запис)'),
        ]
    )]
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        $product->delete();

        return response()->json(['message' => 'Товар успішно видалено.']);
    }
}
