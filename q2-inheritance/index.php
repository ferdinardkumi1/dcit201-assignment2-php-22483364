<?php
// Name: Abofour Ferdinard Kumi
// Student ID: 22483364
// Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-24';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? ' is expired' : ' is not expired') . "\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: {$phone->getSummary()}\n";

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";

$class = get_class($phone);
echo $class;
while ($class = get_parent_class($class)) {
    echo " -> $class";
}
echo "\n";