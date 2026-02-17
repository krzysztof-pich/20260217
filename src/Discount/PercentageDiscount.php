<?php

declare(strict_types=1);

namespace App\Discount;

use App\Product\ProductInterface;

class PercentageDiscount extends AbstractDiscount
{
    public function __construct(
        protected int $percentage,
        protected string $currency,
        protected ?array $applicableProductCodes = null,
    )
    {
        parent::__construct($currency, $applicableProductCodes);
    }

    protected function computeProductDiscount(ProductInterface $product): int
    {
        return intval(($product->getPrice()->getAmount() * $product->getQuantity()) * ($this->percentage / 100));
    }

    protected function computeOrderDiscount(OrderInterface $order): int
    {
        return intval($order->getOrderTotal() * ($this->percentage / 100));
    }
}
