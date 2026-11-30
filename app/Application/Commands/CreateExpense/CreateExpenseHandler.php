<?php

namespace App\Application\Commands\CreateExpense;

use App\Models\Expense;

class CreateExpenseHandler
{
    public function handle(CreateExpenseCommand $command): Expense
    {
        return Expense::create([
            'property_id' => $command->propertyId,
            'category' => $command->category,
            'amount' => $command->amount,
            'date' => $command->date,
            'description' => $command->description,
        ]);
    }
}
