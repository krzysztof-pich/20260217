<?php

declare(strict_types=1);

namespace App\Command;

use App\Discount\DiscountCalculator;
use App\Product\Price;
use App\Product\Product;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class DiscountCalculatorCommand extends Command
{
    public function __construct(private DiscountCalculator $calculator)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('ibexa:kpich:discontCalculator');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $products = [
            new Product('SHIRT', new Price(200, 'PLN'), 1),
            new Product('PANTS', new Price(150, 'PLN'), 2),
            new Product('SHOES', new Price(50, 'PLN'), 1),
        ];

        $table = new Table($output);
        $table->setHeaders(['Product', 'Unit Price', 'Qty', 'Subtotal']);

        $originalTotal = 0;
        foreach ($products as $product) {
            $subtotal = $product->getPrice()->getAmount() * $product->getQuantity();
            $originalTotal += $subtotal;
            $table->addRow([
                $product->getCode(),
                $product->getPrice()->getAmount() . ' ' . $product->getPrice()->getCurrency(),
                $product->getQuantity(),
                $subtotal . ' ' . $product->getPrice()->getCurrency(),
            ]);
        }

        $table->render();

        $finalPrice = $this->calculator->calculate($products);
        $output->writeln('');
        $output->writeln(sprintf('Original total:              %d %s', $originalTotal, $finalPrice->getCurrency()));
        $output->writeln(sprintf('Final price after discounts: %d %s', $finalPrice->getAmount(), $finalPrice->getCurrency()));

        return Command::SUCCESS;
    }
}
