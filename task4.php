<?php
declare(strict_types=1);

$students = [
    ['name' => 'Анна', 'grade' => 4.5],
    ['name' => 'Борис', 'grade' => 3.2],
    ['name' => 'Вера', 'grade' => 4.8],
    ['name' => 'Глеб', 'grade' => 2.9],
];

$byName = $students;

usort($students, fn(array $a, array $b): int => $b['grade'] <=> $a['grade']);
echo 'Рейтинг:', PHP_EOL;
foreach ($students as $i => $s) {
    echo $i + 1, ". {$s['name']} — {$s['grade']}", PHP_EOL;
}

usort($byName, fn(array $a, array $b): int => strcmp($a['name'], $b['name']));
echo 'По алфавиту: ', implode(', ', array_column($byName, 'name')), PHP_EOL;

$greaterThan = fn(float $limit) => fn(array $student): bool => $student['grade'] > $limit;
$good = array_filter($students, $greaterThan(4.0));
echo 'Выше 4.0: ', implode(', ', array_column($good, 'name')), PHP_EOL;
echo 'Количество: ', count($good), PHP_EOL;
