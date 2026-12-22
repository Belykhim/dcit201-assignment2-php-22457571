<?php
declare(strict_types=1);

/**
 * Name: Abel Amissah
 * Student ID: 22457571
 * Question: 4 - Abstraction (Helper Functions)
 */

require_once __DIR__ . '/Exportable.php';

/**
 * @param array<int, array<string, mixed>> $rows
 */
function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $content = $exporter->export($rows);
    $extension = $exporter->getFileExtension();
    $relativePath = "output/{$basename}.{$extension}";
    $fullPath = "{$outputDir}/{$basename}.{$extension}";

    file_put_contents($fullPath, $content . PHP_EOL);

    return $relativePath;
}
