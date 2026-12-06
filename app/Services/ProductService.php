<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendProductCreatedNotificationJob;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return Product::with(['category', 'tags', 'user'])
            ->latest()
            ->paginate($perPage);
    }

    public function createProduct(array $data, User $author): Product
    {
        $product = DB::transaction(function () use ($data, $author): Product {
            $product = Product::create([
                'name' => $data['name'],
                'sku' => $data['sku'] ?? ('PRD-'.strtoupper(Str::random(8))),
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'stock_quantity' => $data['stock_quantity'] ?? 0,
                'category_id' => $data['category_id'],
                'user_id' => $author->id,
            ]);

            if (! empty($data['tags'])) {
                $product->tags()->sync($data['tags']);
            }

            return $product->load(['category', 'tags']);
        });

        // Диспетчеризація фонового завдання після фіксації транзакції в БД
        SendProductCreatedNotificationJob::dispatch($product);

        return $product;
    }

    public function updateProduct(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data): Product {
            $product->update([
                'name' => $data['name'],
                'sku' => $data['sku'] ?? $product->sku,
                'description' => $data['description'] ?? $product->description,
                'price' => $data['price'],
                'stock_quantity' => $data['stock_quantity'] ?? $product->stock_quantity,
                'category_id' => $data['category_id'],
            ]);

            if (array_key_exists('tags', $data)) {
                $product->tags()->sync($data['tags'] ?? []);
            }

            return $product->load(['category', 'tags']);
        });
    }

    public function deleteProduct(Product $product): void
    {
        DB::transaction(function () use ($product): void {
            $product->tags()->detach();
            $product->delete();
        });
    }

    /**
     * Чистий бізнес-метод для демонстрації ізольованого Unit-тестування.
     */
    public function calculateDiscountedPrice(float $price, float $discountPercent): float
    {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new \InvalidArgumentException('Відсоток знижки має бути в межах від 0 до 100.');
        }

        return round($price * (1 - $discountPercent / 100), 2);
    }
}
