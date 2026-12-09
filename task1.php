<?php
declare(strict_types=1);

$square = fn(int $x): int => $x * $x;
$isEven = fn(int $x): bool => $x % 2 === 0;
$greet = fn(string $name): string => "Привет, $name!";
$max = fn(int $a, int $b): int => $a > $b ? $a : $b;

echo $square(3), PHP_EOL, $square(7), PHP_EOL;
echo $isEven(4) ? 'true' : 'false', PHP_EOL;
echo $isEven(5) ? 'true' : 'false', PHP_EOL;
echo $greet('Иван'), PHP_EOL, $greet('Мария'), PHP_EOL;
echo $max(3, 9), PHP_EOL, $max(12, 5), PHP_EOL;
