<?php

declare(strict_types=1);

namespace App\Tests\Discount;

use App\Discount\Order;
use App\Discount\VolumeDiscount;
use App\Product\PriceInterface;
use App\Product\ProductInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class VolumeDiscountTest extends TestCase
{
    /**
     * @dataProvider quantityThresholdDataProvider
     */
    public function testQuantityThreshold(int $quantity, int $expectedTotal): void
    {
        $discount = new VolumeDiscount(20, 3, 'PLN', ['product_1']);
        $order = Order::createOrder([
            $this->createMockProduct(100, 'PLN', 'product_1', $quantity),
        ]);

        $result = $discount->apply($order);

        $this->assertEquals($expectedTotal, $result->getOrderTotal());
    }

    public static function quantityThresholdDataProvider(): array
    {
        return [
            'no discount' => [2, 200],
            'single discount' => [5, 480],
            'single discount even if volume doubled' => [6, 580],
        ];
    }

    public function testProductNotQualifyingForDiscount(): void
    {
        $discount = new VolumeDiscount(20, 3, 'PLN', ['product_1']);
        $order = Order::createOrder([
            $this->createMockProduct(100, 'PLN', 'product_1', 2),
            $this->createMockProduct(100, 'PLN', 'product_2', 6),
        ]);

        $result = $discount->apply($order);

        $this->assertEquals(800, $result->getOrderTotal());
    }

    public function testMultipleApplicableProductsMeetThreshold(): void
    {
        $discount = new VolumeDiscount(20, 3, 'PLN', ['product_1', 'product_2']);
        $order = Order::createOrder([
            $this->createMockProduct(100, 'PLN', 'product_1', 3),
            $this->createMockProduct(100, 'PLN', 'product_2', 3),
            $this->createMockProduct(100, 'PLN', 'product_3', 1),
        ]);

        $result = $discount->apply($order);

        $this->assertEquals(660, $result->getOrderTotal());
    }

    public function testNoProductsSelected(): void
    {
        $discount = new VolumeDiscount(20, 3, 'PLN');
        $order = Order::createOrder([
            $this->createMockProduct(100, 'PLN', 'product_1', 3),
            $this->createMockProduct(100, 'PLN', 'product_2', 3),
            $this->createMockProduct(100, 'PLN', 'product_3', 1),
        ]);

        $result = $discount->apply($order);

        $this->assertEquals(700, $result->getOrderTotal());
    }

    private function createMockProduct(int $amount, string $currency, string $code = 'default', int $quantity = 1): ProductInterface&MockObject
    {
        $product = $this->createMock(ProductInterface::class);
        $price = $this->createMock(PriceInterface::class);
        $price->method('getCurrency')->willReturn($currency);
        $price->method('getAmount')->willReturn($amount);
        $product->method('getPrice')->willReturn($price);
        $product->method('getCode')->willReturn($code);
        $product->method('getQuantity')->willReturn($quantity);
        return $product;
    }
}
