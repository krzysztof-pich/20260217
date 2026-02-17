<?php
declare(strict_types=1);

namespace App\Tests\Discount;

use App\Discount\Exception\InvalidCurrencyException;
use App\Discount\Order;
use App\Product\PriceInterface;
use App\Product\ProductInterface;
use PHPUnit\Framework\TestCase;

class OrderTest extends TestCase
{
    public function testCreateOrderWithoutProducts(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Order::createOrder([]);
    }

    public function testMinimumPriceSafeguard(): void
    {
        $price = $this->createMock(PriceInterface::class);
        $price->method('getAmount')->willReturn(100);
        $price->method('getCurrency')->willReturn('PLN');

        $product = $this->createMock(ProductInterface::class);
        $product->method('getCode')->willReturn('PROD1');
        $product->method('getPrice')->willReturn($price);
        $product->method('getQuantity')->willReturn(1);

        $order = Order::createOrder([$product]);
        $order->addProductDiscount($product, 200);

        var_dump($order->getOrderTotal());

        $this->assertSame(0, $order->getOrderTotal());
    }

    public function testDifferentCurrenciesInOrder(): void
    {
        $this->expectException(InvalidCurrencyException::class);

        $pricePln = $this->createMock(PriceInterface::class);
        $pricePln->method('getCurrency')->willReturn('PLN');
        $pricePln->method('getAmount')->willReturn(100);

        $priceEur = $this->createMock(PriceInterface::class);
        $priceEur->method('getCurrency')->willReturn('EUR');
        $priceEur->method('getAmount')->willReturn(50);

        $productPln = $this->createMock(ProductInterface::class);
        $productPln->method('getCode')->willReturn('PROD1');
        $productPln->method('getPrice')->willReturn($pricePln);
        $productPln->method('getQuantity')->willReturn(1);

        $productEur = $this->createMock(ProductInterface::class);
        $productEur->method('getCode')->willReturn('PROD2');
        $productEur->method('getPrice')->willReturn($priceEur);
        $productEur->method('getQuantity')->willReturn(1);

        Order::createOrder([$productPln, $productEur]);
    }
}