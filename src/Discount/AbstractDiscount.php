<?php
declare(strict_types=1);

namespace App\Discount;

use App\Product\ProductInterface;

abstract class AbstractDiscount implements DiscountInterface
{
    public function __construct(
        protected string $currency,
        protected ?array $applicableProductCodes = null
    )
    {
    }

    public function apply(OrderInterface $order): OrderInterface
    {
        if ($order->getCurrency() !== $this->currency) {
            return $order;
        }
        if ($this->applicableProductCodes !== null) {
            foreach ($order->getProducts() as $entry) {
                $product = $entry['product'];
                if (in_array($product->getCode(), $this->applicableProductCodes, true)) {
                    $order->addProductDiscount($product, $this->computeProductDiscount($product));
                }
            }
        } else {
            $order->addOrderDiscount(
                $this->computeOrderDiscount($order)
            );
        }

        return $order;
    }

    abstract protected function computeProductDiscount(ProductInterface $product): int;
    abstract protected function computeOrderDiscount(OrderInterface $order): int;

}