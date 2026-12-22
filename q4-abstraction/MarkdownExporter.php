<?php
declare(strict_types=1);

/**
 * Name: Abel Amissah
 * Student ID: 22457571
 * Question: 4 - Abstraction (MarkdownExporter Class)
 */

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return implode(PHP_EOL, [$heading, '', $headerRow, $separator]);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_values($row)) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . '*' . parent::formatFooter($count) . '*';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
