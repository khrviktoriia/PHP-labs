<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private array $items = [
        ['id' => 1, 'name' => 'Ноутбук Dell XPS 15', 'category' => 'Laptops', 'price' => 45000.0, 'stock' => 5],
        ['id' => 2, 'name' => 'Смартфон Samsung Galaxy S25', 'category' => 'Smartphones', 'price' => 32000.0, 'stock' => 12],
        ['id' => 3, 'name' => 'Бездротова мишка Logitech MX', 'category' => 'Accessories', 'price' => 3500.0, 'stock' => 20],
    ];

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->items,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category' => ['required', 'string', 'min:2', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $newItem = [
            'id' => count($this->items) + 1,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => (float) $validated['price'],
            'stock' => (int) $validated['stock'],
        ];

        $this->items[] = $newItem;

        return response()->json([
            'status' => 'created',
            'data' => $newItem,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $itemId = (int) $id;

        foreach ($this->items as $item) {
            if ($item['id'] === $itemId) {
                return response()->json([
                    'status' => 'success',
                    'data' => $item,
                ], 200);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Товар із зазначеним ідентифікатором не знайдено.',
        ], 404);
    }
}
