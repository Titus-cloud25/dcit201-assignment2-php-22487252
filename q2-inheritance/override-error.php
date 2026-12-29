<?php
// Name: Titus Kwesi Hemeng | Student ID: 22487252
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

// Run separately to demonstrate that a final method cannot be overridden.
class InvalidFoodItem extends FoodItem
{
    public function getSku(): string
    {
        return 'OVERRIDE';
    }
}
