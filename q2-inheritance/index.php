<?php
declare(strict_types=1);

// Name: Abel Amissah
// Student ID: 22457571
// Question 2: Inheritance Test Script

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = "2026-12-16";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-15");
$milk = new FoodItem("Fresh Milk 1L", 28.50, "FD-002", "2026-11-30");
$kettle = new ElectronicItem("Electric Kettle", 185.00, "EL-104", 12);
$phone = new SmartPhone("Samsung Galaxy A55", 4200.00, "SP-309", 24, 256);

echo "=== Campus Shop Products ===\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "=== Expiry Checks (Today: {$today}) ===\n";
echo "Is Jasmine Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is Fresh Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n\n";

echo "=== Applying 10% Discount to SmartPhone ===\n";
$phone->applyDiscount(10.0);
echo "Updated Phone Summary: " . $phone->getSummary() . "\n\n";

echo "=== Inheritance Verification ===\n";
echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Direct parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";