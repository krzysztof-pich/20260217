<?php

declare(strict_types=1);

namespace App;

class Container
{
    public function getDiscountCalculatorCommand(): Command\DiscountCalculatorCommand
    {
        return new Command\DiscountCalculatorCommand($this->getDiscountCalculator());
    }

    private function getDiscountCalculator(): Discount\DiscountCalculator
    {
        return new Discount\DiscountCalculator(
            new Product\PriceFactory(),
            [
                new Discount\FixedDiscount(100, 'PLN'),
                new Discount\FixedDiscount(5, 'PLN', ['SHOES'])
            ],

        );
//        return new Discount\DiscountCalculator(
//            new Product\PriceFactory(),
//            [
//                new Discount\PercentageDiscount(50, 'PLN'),
////                new Discount\FixedDiscount(5, 'PLN', ['SHOES'])
//            ],
//
//        );
    }
}
