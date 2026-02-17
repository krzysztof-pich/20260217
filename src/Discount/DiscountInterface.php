<?php

declare(strict_types=1);

namespace App\Discount;

interface DiscountInterface
{
    public function apply(OrderInterface $order): OrderInterface;
}
