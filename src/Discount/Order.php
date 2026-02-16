<?php
declare(strict_types=1);

namespace App\Discount;

use App\Discount\Exception\InvalidCurrencyException;
use App\Product\ProductInterface;

class Order
{
    private const int MINIMUM_PRICE = 0;

    // Shortcut - this should be an object (getProduct, getDiscount) instead of an array
    private array $productsWithDiscount;
    private int $orderTotal;
    private int $oderDiscount = 0;
    private string $currency;

    private function __construct($products, $orderTotal, $currency)
    {
        $this->productsWithDiscount = $products;
        $this->orderTotal = $orderTotal;
        $this->currency = $currency;
    }

    public function getOrderTotal(): int
    {
        return $this->orderTotal - $this->getTotalDiscount();
    }

    public function addOrderDiscount(int $discountAmount): void
    {
        $this->oderDiscount += $discountAmount;
    }

    public function addProductDiscount(ProductInterface $product, int $discountAmount): void
    {
        foreach ($this->productsWithDiscount as $key => $productWithDiscount) {
            if ($productWithDiscount['product']->getCode() === $product->getCode()) {
                $this->productsWithDiscount[$key]['discount'] += $discountAmount;

                $productTotal = $product->getPrice()->getAmount() * $product->getQuantity();
                if ($productTotal - $this->productsWithDiscount[$key]['discount'] < self::MINIMUM_PRICE) {
                    $this->productsWithDiscount[$key]['discount'] = self::MINIMUM_PRICE;
                }
            }
        }
    }

    public function getProducts(): array
    {
        return $this->productsWithDiscount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getTotalDiscount(): int
    {
        $productTotalDiscount = 0;
        foreach ($this->productsWithDiscount as $product) {
            $productTotalDiscount += $product['discount'];
        }
        return max(($this->oderDiscount + $productTotalDiscount), self::MINIMUM_PRICE);
    }

    /**
     * @param ProductInterface[] $products
     * @return Order
     * @throws InvalidCurrencyException
     */
    public static function createOrder(array $products): Order
    {
        $total = 0;
        $currency = $products[array_key_first($products)]->getPrice()->getCurrency();
        $productsWithDiscount = [];
        foreach ($products as $product) {
            if ($product->getPrice()->getCurrency() !== $currency) {
                throw new InvalidCurrencyException('All products in order must have the same currency.');
            }
            $total += $product->getPrice()->getAmount() * $product->getQuantity();
            $productsWithDiscount[] = [
                'product' => $product,
                'discount' => 0
            ];
        }
        return new self($productsWithDiscount, $total, $currency);
    }


}