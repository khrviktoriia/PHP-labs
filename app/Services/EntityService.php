<?php

declare(strict_types=1);

function calculateTotalStockValue(float $price, int $quantity): float
{
    return round($price * $quantity, 2);
}

/**
 * @throws Exception
 */
function applyDiscount(float $price, float $discount): float
{
    if ($discount < 0 || $discount > 100) {
        throw new Exception('Неприпустиме значення знижки!');
    }

    return round($price - ($price * $discount / 100), 2);
}
