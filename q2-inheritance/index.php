<?php
// Name: Maron Kabukuor Amenyah
// Student ID: 22487509
// Question: 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.5, 'FD-002', '2026-12-20');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Samsung Galaxy A15', 2000, 'EL-002', 24, 128);

$products = [$rice, $milk, $kettle, $phone];
foreach ($products as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-28';
echo "Rice expired on $today? " . ($rice->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Milk expired on $today? " . ($milk->isExpired($today) ? 'Yes' : 'No') . "\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Discount of 150%: {$e->getMessage()}\n";
}

echo "Is the phone a Product? " . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class('ElectronicItem') . "\n";