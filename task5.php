<?php
declare(strict_types=1);

$orders = [
    ['id' => 1, 'customer' => 'Иван', 'total' => 1200, 'status' => 'done'],
    ['id' => 2, 'customer' => 'Мария', 'total' => 800, 'status' => 'new'],
    ['id' => 3, 'customer' => 'Пётр', 'total' => 3500, 'status' => 'done'],
    ['id' => 4, 'customer' => 'Анна', 'total' => 600, 'status' => 'cancelled'],
    ['id' => 5, 'customer' => 'Олег', 'total' => 2100, 'status' => 'done'],
];

$byStatus = fn(string $status): array =>
    array_filter($orders, fn(array $o): bool => $o['status'] === $status);

$done = $byStatus('done');
$revenue = array_reduce($done, fn(int $s, array $o): int => $s + $o['total'], 0);
echo "Выручка по выполненным заказам: $revenue руб.", PHP_EOL;

$big = array_map(
    fn(array $o): string => "Заказ №{$o['id']} — {$o['total']} руб. ({$o['customer']})",
    array_filter($orders, fn(array $o): bool => $o['total'] > 1000)
);
echo 'Заказы свыше 1000 руб.:', PHP_EOL, implode(PHP_EOL, $big), PHP_EOL;

$sorted = $done;
usort($sorted, fn(array $a, array $b): int => $b['total'] <=> $a['total']);
$top = $sorted[0];
echo "Самый дорогой выполненный: №{$top['id']}, {$top['total']} руб. ({$top['customer']})", PHP_EOL;

$customers = array_unique(array_map(fn(array $o): string => $o['customer'], $orders));
echo 'Клиенты: ', implode(', ', $customers), PHP_EOL;

echo 'Всего заказов: ', count($orders), PHP_EOL;
echo 'Выполнено: ', count($done), PHP_EOL;
echo 'Отменено: ', count($byStatus('cancelled')), PHP_EOL;
echo "Сумма выручки: $revenue руб.", PHP_EOL;
