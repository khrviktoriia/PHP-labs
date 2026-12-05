<?php

declare(strict_types=1);

require_once __DIR__.'/vendor/autoload.php';

use App\Core\Database;
use App\Core\EntityFactory;
use App\Models\Product;
use App\Services\ConsoleLogger;
use App\Services\EntityService;
use App\Tasks\Book;
use App\Tasks\Category;
use App\Tasks\DieselEngine;
use App\Tasks\TurbojetEngine;
use App\Tasks\Worker;

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №4 — Варіант 3</title>
</head>
<body>
    <h2>Завдання 3. Патерн Singleton (Database)</h2>
    <?php
    $db1 = Database::getInstance();
$db2 = Database::getInstance();
?>
    <p>Чи це один і той самий екземпляр БД? <strong><?= $db1 === $db2 ? 'Так (Singleton працює)' : 'Ні' ?></strong></p>

    <h2>Завдання 1, 2 та 3. Factory, Наслідування, Інтерфейси та Трейт</h2>
    <?php
$product = EntityFactory::createEntity('product', [
    'id' => '101',
    'createdAt' => '2026-12-04',
    'name' => 'Ноутбук ASUS ROG Strix',
    'price' => 45999.99,
]);

$user = EntityFactory::createEntity('user', [
    'id' => '505',
    'createdAt' => '2026-12-04',
    'fullName' => 'Вікторія Х.',
    'email' => 'viktoriia@example.com',
]);
?>
    <p><?= htmlspecialchars($product->getDetails()) ?></p>
    <p><?= htmlspecialchars($user->getDetails()) ?></p>

    <?php if ($product instanceof Product) { ?>
        <p><strong>Експорт товару у JSON (через JsonExportTrait):</strong></p>
        <pre><?= htmlspecialchars($product->exportToJson()) ?></pre>
    <?php } ?>

    <h2>Завдання 4. Dependency Injection (EntityService + ConsoleLogger)</h2>
    <?php
$logger = new ConsoleLogger;
$service = new EntityService($logger);
$service->processEntity($product);
$service->processEntity($user);
?>

    <h2>Завдання 6. Індивідуальні завдання (Варіант 3)</h2>

    <h3>1) Композиція класів: Book та Category</h3>
    <?php
$category = new Category(1, 'Програмування та IT');
$category->addBook(new Book(1, 'Чистий код', 'Роберт Мартін', 2019));
$category->addBook(new Book(2, 'PHP 8. Обʼєкти, шаблони та методики програмування', 'Метт Зандстра', 2022));
$category->addBook(new Book(3, 'Патерни проєктування', 'Ерік Фрімен', 2020));

$foundBook = $category->searchBook('PHP 8');
$category->removeBook(1);
?>
    <p>Категорія: <strong><?= htmlspecialchars($category->name) ?></strong> (залишилось книг після видалення ID=1: <?= count($category->books) ?>)</p>
    <p>Результат пошуку «PHP 8»: <strong><?= $foundBook ? htmlspecialchars("{$foundBook->title} ({$foundBook->authors}, {$foundBook->pubYear})") : 'Не знайдено' ?></strong></p>

    <h3>2) Ієрархія класів: Engine &rarr; DieselEngine &rarr; TurbojetEngine</h3>
    <?php
$diesel = new DieselEngine('TDI 2.0', 190);
$turbojet = new TurbojetEngine('АІ-222-25', 5500);
?>
    <p><?= htmlspecialchars($diesel->startEngine()) ?></p>
    <p><?= htmlspecialchars($turbojet->startEngine()) ?></p>

    <h3>3) Інкапсуляція алгоритмів: Worker</h3>
    <?php
$worker = new Worker('Олександр Ковальчук', 15000.0, 120, 450.0);
?>
    <p>Працівник: <strong><?= htmlspecialchars($worker->name) ?></strong> | Нарахована зарплата: <strong><?= $worker->calculateSalary() ?> грн</strong></p>
</body>
</html>
