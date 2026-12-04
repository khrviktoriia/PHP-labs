<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\AbstractEntity;
use App\Models\Product;
use App\Models\User;
use InvalidArgumentException;

class EntityFactory
{
    /**
     * @param  array<string, mixed>  $data
     */
    public static function createEntity(string $type, array $data): AbstractEntity
    {
        return match ($type) {
            'product' => new Product(
                (string) ($data['id'] ?? '1'),
                (string) ($data['createdAt'] ?? date('Y-m-d')),
                (string) ($data['name'] ?? 'Товар'),
                (float) ($data['price'] ?? 0.0)
            ),
            'user' => new User(
                (string) ($data['id'] ?? '1'),
                (string) ($data['createdAt'] ?? date('Y-m-d')),
                (string) ($data['fullName'] ?? 'Клієнт'),
                (string) ($data['email'] ?? 'user@example.com')
            ),
            default => throw new InvalidArgumentException("Невідомий тип сутності: {$type}"),
        };
    }
}
