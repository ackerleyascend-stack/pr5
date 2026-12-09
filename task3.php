<?php
declare(strict_types=1);

$products = [
    ['title' => 'Книга', 'price' => 500],
    ['title' => 'Рюкзак', 'price' => 2500],
    ['title' => 'Кружка', 'price' => 350],
    ['title' => 'Наушники', 'price' => 4200],
    ['title' => 'Блокнот', 'price' => 150],
];

$lines = array_map(fn(array $p): string => "{$p['title']} — {$p['price']} руб.", $products);
echo implode(PHP_EOL, $lines), PHP_EOL;

$expensive = array_filter($products, fn(array $p): bool => $p['price'] > 1000);
echo 'Дороже 1000: ', implode(', ', array_column($expensive, 'title')), PHP_EOL;

$total = array_reduce($products, fn(int $sum, array $p): int => $sum + $p['price'], 0);
echo "Общая стоимость: $total руб.", PHP_EOL;

$discounted = array_map(fn(array $p): array => [...$p, 'price' => $p['price'] * 0.85], $products);
print_r($discounted);
