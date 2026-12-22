<?php
declare(strict_types=1);

// Name: Abel Amissah
// Student ID: 22457571
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}