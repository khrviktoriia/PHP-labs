<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class ProductApiController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    #[OA\Get(
        path: '/products',
        summary: 'Отримати список товарів із пагінацією',
        tags: ['Products'],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку'),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $products = $this->productService->getPaginatedList(10);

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
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load(['category', 'tags', 'user']));
    }

    #[OA\Post(
        path: '/products',
        summary: 'Створити новий товар',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'price', 'category_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Ноутбук Pro 16'),
                    new OA\Property(property: 'sku', type: 'string', example: 'NB-2026-01'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 45999.99),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'tags', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Сутність успішно створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(StoreProductRequest $request): JsonResponse
    {
        $this->authorize('create', Product::class);

        $product = $this->productService->createProduct(
            $request->validated(),
            $request->user()
        );

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Put(
        path: '/products/{id}',
        summary: 'Оновити власний товар',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Сутність успішно оновлено'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $this->authorize('update', $product);

        $updatedProduct = $this->productService->updateProduct($product, $request->validated());

        return new ProductResource($updatedProduct);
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
            new OA\Response(response: 204, description: 'Товар видалено'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);

        $this->productService->deleteProduct($product);

        return response()->json(null, 204);
    }
}
