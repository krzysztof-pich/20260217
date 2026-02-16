<?php
declare(strict_types=1);

namespace App\Tests\Discount;

use App\Discount\DiscountCalculator;
use App\Product\PriceFactory;
use PHPUnit\Framework\TestCase;

class DiscountCalculatorTest extends TestCase
{
    public function testCanBeInstantiated(): void
    {
        $this->assertInstanceOf(DiscountCalculator::class, new DiscountCalculator(new PriceFactory(), []));
    }
}
