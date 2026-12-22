<?php
declare(strict_types=1);

/**
 * Name: Abel Amissah
 * Student ID: 22457571
 * Question: 4 - Abstraction Test Script
 */

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/helpers.php';

echo "=== Q4: ABSTRACTION TEST ===\n\n";

$studentScores = [
    ['Student ID' => '22457571', 'Name' => 'Abel Amissah', 'Course' => 'DCIT 201', 'Score' => 88.5, 'Grade' => 'A'],
    ['Student ID' => '22451002', 'Name' => 'Henry Nyame', 'Course' => 'DCIT 201', 'Score' => 76.0, 'Grade' => 'B+'],
    ['Student ID' => '22451003', 'Name' => 'Hazel Boateng',  'Course' => 'DCIT 201', 'Score' => 64.5, 'Grade' => 'C'],
    ['Student ID' => '22451004', 'Name' => 'Frances Eshun',   'Course' => 'DCIT 201', 'Score' => 91.0, 'Grade' => 'A'],
];

$title = 'DCIT 201 Lab Scores Report';
$date = '2026-12-16';

// 1. Export as CSV
$csvExporter = new CsvExporter($title, $date);
echo "--- CSV Export Output ---\n";
echo $csvExporter->export($studentScores) . "\n\n";
$csvPath = saveReport($csvExporter, $studentScores, 'lab_scores');
echo "Saved CSV report to: {$csvPath}\n\n";

// 2. Export as Markdown
$mdExporter = new MarkdownExporter($title, $date);
echo "--- Markdown Export Output ---\n";
echo $mdExporter->export($studentScores) . "\n\n";
$mdPath = saveReport($mdExporter, $studentScores, 'lab_scores');
echo "Saved Markdown report to: {$mdPath}\n\n";

// 3. Demonstrate that abstract class ReportExporter cannot be instantiated
echo "--- Testing Abstract Class Instantiation ---\n";
try {
    $exporter = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Caught Error: " . $e->getMessage() . "\n";
}
