<?php

declare(strict_types=1);

namespace App\Product;
 readonly class PriceFactory
{
    public function create(int $amount, string $currency): PriceInterface
    {
        return new Price($amount, $currency);
    }
}
