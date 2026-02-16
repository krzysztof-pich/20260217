<?php
declare(strict_types=1);

namespace App\Discount\API;

use App\Product\PriceInterface;
use App\Product\ProductInterface;

interface DiscountCalculatorInterface
{

    /**
     * @param ProductInterface[] $products
     * @return PriceInterface
     */
    public function calculate(array $products): PriceInterface;

}