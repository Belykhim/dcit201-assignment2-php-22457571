<?php
declare(strict_types=1);

// Name: Abel Amissah
// Student ID: 22457571
// Question 1: Encapsulation Test Script

require_once __DIR__ . '/StudentRecord.php';

echo "=== Student Record Initialization ===\n";
$record = new StudentRecord("22457571", "  Abel Amissah  ");
echo "Student: {$record->getName()} (ID: {$record->studentId})\n\n";

echo "=== Adding Course Scores ===\n";
$entries = [
    ["DCIT 201", 86.0],   // valid
    ["DCIT 203", 74.5],   // valid
    ["MATH 223", 68.0],   // valid
    ["DCIT 205", 104.0],  // invalid: > 100
    ["DCIT 201", 91.0],   // invalid: duplicate
    ["dcit 207", 79.0],   // invalid: lowercase
    ["ECON201",  80.0],   // invalid: missing space
];

foreach ($entries as [$code, $mark]) {
    $status = $record->addScore($code, $mark) ? "ADDED" : "REJECTED";
    echo "{$code} ({$mark}): {$status}\n";
}

echo "\n=== Academic Summary ===\n";
echo "Total Courses: {$record->getCourseCount()}\n";
echo "Current Average: {$record->getAverage()}\n";
echo "Grade for DCIT 201: {$record->getGrade('DCIT 201')}\n";
echo "Grade for DCIT 203: {$record->getGrade('DCIT 203')}\n";
echo "Grade for MATH 223: {$record->getGrade('MATH 223')}\n";
echo "Grade for STAT 201 (unregistered): {$record->getGrade('STAT 201')}\n\n";

echo "=== Testing Access & Validation Guards ===\n";

// 1. Blank name check
try {
    $record->setName("    ");
} catch (Throwable $e) {
    echo "[Caught] Empty name: {$e->getMessage()}\n";
}

// 2. Direct access to private $scores
try {
    $allScores = $record->scores;
} catch (Throwable $e) {
    echo "[Caught] Private property access: {$e->getMessage()}\n";
}

// 3. Modifying readonly $studentId
try {
    $record->studentId = "20001111";
} catch (Throwable $e) {
    echo "[Caught] Readonly modification: {$e->getMessage()}\n";
}