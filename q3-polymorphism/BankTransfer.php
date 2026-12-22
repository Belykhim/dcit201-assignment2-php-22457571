<?php
declare(strict_types=1);

// Name: Abel Amissah
// Student ID: 22457571
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
        if (trim($this->bankName) === '') {
            throw new InvalidArgumentException("Bank name cannot be empty.");
        }
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}