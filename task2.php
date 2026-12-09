<?php
declare(strict_types=1);

$discount = 0.9;
$applyDiscount = fn(float $price): float => $price * $discount;

foreach ([100, 500, 1500] as $price) {
    echo "$price -> {$applyDiscount($price)}", PHP_EOL;
}

$discount = 0.5;
echo 'После изменения $discount: ', $applyDiscount(1000), PHP_EOL;

$rate = 90.0;
$toRubles = fn(float $price): float => $price * $discount * $rate;
echo 'В рублях: ', $toRubles(10), PHP_EOL;
