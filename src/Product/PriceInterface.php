<?php
declare(strict_types=1);

namespace App\Product;

interface PriceInterface
{
    public function getAmount(): int;

    public function getCurrency(): string;
}