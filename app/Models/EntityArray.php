<?php

$categories = ['Смартфони', 'Ноутбуки', 'Навушники', 'Монітори', 'Клавіатури'];
sort($categories);

$product = [
    'id' => 101,
    'name' => 'Ноутбук ASUS ROG Strix',
    'price' => 45999.99,
    'stock_quantity' => 12,
    'manufacturer' => 'ASUS',
    'in_stock' => true,
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 1</title>
</head>
<body>
    <h2>Категорії товарів:</h2>
    <ul>
        <?php foreach ($categories as $category) { ?>
            <li><?= htmlspecialchars($category) ?></li>
        <?php } ?>
    </ul>

    <h2>Дані товару:</h2>
    <ul>
        <?php foreach ($product as $key => $value) { ?>
            <li>
                <strong><?= htmlspecialchars((string) $key) ?>:</strong>
                <?= is_bool($value) ? ($value ? 'Так' : 'Ні') : htmlspecialchars((string) $value) ?>
            </li>
        <?php } ?>
    </ul>
</body>
</html>