<?php

namespace App\Application\Commands\CreateExpense;

class CreateExpenseCommand
{
    public function __construct(
        public readonly int $propertyId,
        public readonly string $category,
        public readonly float $amount,
        public readonly string $date,
        public readonly ?string $description,
    ) {}
}
