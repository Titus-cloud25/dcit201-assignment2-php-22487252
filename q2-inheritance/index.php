<?php
// Name: Titus Kwesi Hemeng | Student ID: 22487252
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-12-01');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2027-05-30');
$laptop = new ElectronicItem('Laptop', 4200.00, 'EL-001', 24);
$phone = new SmartPhone('Campus Phone', 2500.00, 'EL-002', 12, 256);

foreach ([$rice, $milk, $laptop, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}
echo 'Rice expired on 2026-12-29: ' . ($rice->isExpired('2026-12-29') ? 'yes' : 'no') . PHP_EOL;
echo 'Milk expired on 2026-12-29: ' . ($milk->isExpired('2026-12-29') ? 'yes' : 'no') . PHP_EOL;
$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;
