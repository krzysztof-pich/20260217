<?php

declare(strict_types=1);

namespace App\Discount;

use App\Product\ProductInterface;

class FixedDiscount extends AbstractDiscount
{

    public function __construct(
         protected int $amount,
         protected string $currency,
         protected ?array $applicableProductCodes = null
    )
    {
        parent::__construct($currency, $applicableProductCodes);
    }

    protected function computeProductDiscount(ProductInterface $product): int
    {
        return $this->amount * $product->getQuantity();
    }

    protected function computeOrderDiscount(OrderInterface $order): int
    {
        return $this->amount;
    }
}
