<?php

declare(strict_types=1);

namespace App\Discount;

use App\Discount\API\DiscountCalculatorInterface;
use App\Discount\Exception\InvalidCurrencyException;
use App\Product\PriceFactory;
use App\Product\PriceInterface;
use App\Product\ProductInterface;

readonly class DiscountCalculator implements DiscountCalculatorInterface
{
    //todo : move minimum price to order and make sure that it's validated
    private const int MINIMUM_PRICE = 0;

    /** @param DiscountInterface[] $discounts */
    public function __construct(
        private PriceFactory $priceFactory,
        private array $discounts,
    ) {}

    /** @param ProductInterface[] $products
     * @throws InvalidCurrencyException
     */
    public function calculate(array $products): PriceInterface
    {
        // should be interface and proper factory - added for MVP
        $order = Order::createOrder($products);
        foreach ($this->discounts as $discount) {
            $order = $discount->apply($order);
        }

        return $this->priceFactory->create($order->getOrderTotal(), $order->getCurrency());
    }
}