<?php

declare(strict_types=1);

require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/app/Services/EntityService.php';
require_once __DIR__.'/app/Services/DataProcessor.php';

use Faker\Factory;

$faker = Factory::create('uk_UA');
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №3 — Варіант 3</title>
</head>
<body>
    <h2>Завдання 2. Користувацькі функції та строга типізація</h2>
    <?php
    $total = calculateTotalStockValue(1250.50, 8);
?>
    <p>Загальна вартість товарів на складі: <strong><?= $total ?> грн</strong></p>

    <h2>Завдання 3. Анонімні функції (замикання) та Faker</h2>
    <?php
$prices = [];
for ($i = 0; $i < 10; $i++) {
    $prices[] = $faker->randomFloat(2, 100, 2000);
}

$minThreshold = 500.0;
$expensivePrices = array_filter(
    $prices,
    static function (float $price) use ($minThreshold): bool {
        return $price > $minThreshold;
    }
);
?>
    <p>Усі 10 цін: <?= implode(', ', $prices) ?></p>
    <p>Дорожчі за 500 грн: <?= implode(', ', $expensivePrices) ?></p>

    <h2>Завдання 4. Обробка винятків (try-catch-finally)</h2>
    <?php
try {
    $newPrice = applyDiscount(2000.0, 150.0);
    echo "<p>Ціна зі знижкою: {$newPrice} грн</p>";
} catch (Exception $e) {
    echo '<p style="color: red;">Помилка: '.htmlspecialchars($e->getMessage()).'</p>';
} finally {
    echo '<p><em>Спробу розрахунку знижки завершено.</em></p>';
}
?>

    <h2>Завдання 5. Індивідуальне завдання (Варіант 3)</h2>
    <?php
$arrRes = insertZeroAfterPositive([4, -2, 7, 0, 5]);
$wordsRes = getLastThreeWords('Сучасний інтернет магазин електроніки та техніки');
$charsRes = digitsFirstLettersLast('a1b2c3d4e5');
?>
    <p>1) Масив з нулями після додатних: [<?= implode(', ', $arrRes) ?>]</p>
    <p>2) Останні 3 слова: <?= htmlspecialchars($wordsRes) ?></p>
    <p>3) Цифри спочатку, букви в кінці: <?= htmlspecialchars($charsRes) ?></p>
</body>
