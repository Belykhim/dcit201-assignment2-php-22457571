<?php
declare(strict_types=1);

// Name: Abel Amissah
// Student ID: 22457571
// Question 1: Encapsulation

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $this->studentId)) {
            throw new InvalidArgumentException("Student ID must be an 8-digit number.");
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $cleanName = trim($name);

        if ($cleanName === '') {
            throw new InvalidArgumentException("Student name cannot be blank.");
        }

        $this->name = $cleanName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // Expect 4 uppercase letters, a space, and 3 digits (e.g. DCIT 201)
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        // Reject scores outside the 0 - 100 range
        if ($score < 0.0 || $score > 100.0) {
            return false;
        }

        // Prevent overwriting an existing course score
        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $totalCourses = count($this->scores);

        if ($totalCourses === 0) {
            return 0.0;
        }

        return round(array_sum($this->scores) / $totalCourses, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }

        $mark = (int) floor($this->scores[$courseCode]);

        return match (true) {
            $mark >= 80 => 'A',
            $mark >= 75 => 'B+',
            $mark >= 70 => 'B',
            $mark >= 65 => 'C+',
            $mark >= 60 => 'C',
            $mark >= 55 => 'D+',
            $mark >= 50 => 'D',
            $mark >= 45 => 'E',
            default     => 'F',
        };
    }
}