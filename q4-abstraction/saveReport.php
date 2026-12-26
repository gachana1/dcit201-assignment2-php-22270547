<?php
// Name: Achana Godfred, Student ID: 22270547, Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = $folder . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}