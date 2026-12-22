<?php
declare(strict_types=1);

/**
 * Name: Abel Amissah
 * Student ID: 22457571
 * Question: 4 - Abstraction (ReportExporter Abstract Class)
 */

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    /**
     * @param array<int, string> $columns
     */
    abstract protected function formatHeader(array $columns): string;

    /**
     * @param array<string, mixed> $row
     */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: {$count} | " . $this->stamp($this->date);
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    final public function export(array $rows): string
    {
        $lines = [];

        if (!empty($rows)) {
            $columns = array_keys($rows[0]);
            $lines[] = $this->formatHeader($columns);

            foreach ($rows as $row) {
                $lines[] = $this->formatRow($row);
            }
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }
}
