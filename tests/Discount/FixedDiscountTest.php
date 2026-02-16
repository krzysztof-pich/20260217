<?php

declare(strict_types=1);

namespace App\Tests\Discount;

use App\Discount\FixedDiscount;
use App\Discount\Order;
use App\Product\PriceInterface;
use App\Product\ProductInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class FixedDiscountTest extends TestCase
{
    public function testSuccessfulPass(): void
    {
        $product = $this->createMockProduct(100, 'PLN');
        $discount = new FixedDiscount(20, 'PLN');
        $order = Order::createOrder([$product]);

        $result = $discount->apply($order);

        $this->assertEquals(80, $result->getOrderTotal());
    }



    public function testProducts(): void
    {
        $discount = new FixedDiscount(20, 'PLN', ['product_1', 'product_2']);
        $order = Order::createOrder([
            $this->createMockProduct(100, 'PLN', 'product_1'),
            $this->createMockProduct(100, 'PLN', 'product_2'),
            $this->createMockProduct(100, 'PLN', 'product_3'),
        ]);

        $result = $discount->apply($order);

        $this->assertEquals(260, $result->getOrderTotal());
    }

    public function testMoreThanOneQuantity(): void
    {
        $discount = new FixedDiscount(20, 'PLN', ['product_1', 'product_2']);
        $order = Order::createOrder([
            $this->createMockProduct(100, 'PLN', 'product_1'),
            $this->createMockProduct(100, 'PLN', 'product_2', 2),
            $this->createMockProduct(100, 'PLN', 'product_3'),
        ]);

        $result = $discount->apply($order);

        $this->assertEquals(340, $result->getOrderTotal());
    }

    public function testDifferentCurrencies(): void
    {
        $discount = new FixedDiscount(20, 'EUR');
        $order = Order::createOrder([
            $this->createMockProduct(100, 'PLN'),
            $this->createMockProduct(100, 'PLN'),
        ]);

        $result = $discount->apply($order);

        $this->assertEquals(200, $result->getOrderTotal());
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

    public static function productScenariosDataProvider(): array
    {
        return [
            [['product1'], 20],
            [['product1', 'product2'], 40],
        ];
    }
}
