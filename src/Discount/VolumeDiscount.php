<?php

declare(strict_types=1);

namespace App\Discount;

use App\Product\ProductInterface;

class VolumeDiscount extends AbstractDiscount
{
    public function __construct(
        protected int    $amount,
        protected int    $minimumQuantity,
        protected string $currency,
        protected ?array $applicableProductCodes = null,
    )
    {
        parent::__construct($currency, $applicableProductCodes);
    }


    protected function computeProductDiscount(ProductInterface $product): int
    {
        if ($product->getQuantity() >= $this->minimumQuantity) {
            return $this->amount;
        }
        return 0;
    }

    protected function computeOrderDiscount(OrderInterface $order): int
    {
        return 0;
    }
}
