<?php

declare(strict_types=1);

namespace App\Discount;

use App\Product\ProductInterface;

interface OrderInterface
{
    public function getCurrency(): string;

    public function getProducts(): array;

    public function getOrderTotal(): int;

    public function addOrderDiscount(int $discountAmount): void;

    public function addProductDiscount(ProductInterface $product, int $discountAmount): void;
}
