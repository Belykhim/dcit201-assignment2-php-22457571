<?php
declare(strict_types=1);

// Name: Abel Amissah
// Student ID: 22457571
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digitsOnly = preg_replace('/\D/', '', $cardNumber);

        if (strlen($digitsOnly) < 4) {
            throw new InvalidArgumentException("Card number must contain at least 4 digits.");
        }

        $this->lastFour = substr($digitsOnly, -4);
    }

    public function getName(): string
    {
        return "Card ending in {$this->lastFour}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}