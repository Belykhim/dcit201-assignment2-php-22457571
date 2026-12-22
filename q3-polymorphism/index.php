<?php
declare(strict_types=1);

// Name: Abel Amissah
// Student ID: 22457571
// Question 3: Polymorphism Test Script

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Method: %-35s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, "0244123456"),
    new CardPayment("4532-8910-2234-9087"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$purchaseAmount = 200.00;
$totalFees = 0.0;

echo "=== Processing Checkout for GHS 200.00 ===\n";
foreach ($methods as $paymentMethod) {
    echo checkout($paymentMethod, $purchaseAmount) . "\n";
    $totalFees += $paymentMethod->getFee($purchaseAmount);
}

echo "\nTotal Fees Across All Methods: GHS " . number_format($totalFees, 2) . "\n\n";

echo "=== Testing Invalid Mobile Money Number ===\n";
try {
    $badMomo = new MobileMoney(Network::Telecel, "244123456"); // 9 digits, doesn't start with 0
} catch (InvalidArgumentException $e) {
    echo "[Caught] Invalid Mobile Money: {$e->getMessage()}\n";
}