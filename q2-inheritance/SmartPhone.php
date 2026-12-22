<?php
declare(strict_types=1);

// Name: Abel Amissah
// Student ID: 22457571
// Question 2: Inheritance

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}