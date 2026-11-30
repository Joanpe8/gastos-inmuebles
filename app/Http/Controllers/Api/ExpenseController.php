<?php

namespace App\Http\Controllers\Api;

use App\Application\Commands\CreateExpense\CreateExpenseCommand;
use App\Application\Commands\CreateExpense\CreateExpenseHandler;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpenseRequest;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function store(
        StoreExpenseRequest $request,
        Property $property,
        CreateExpenseHandler $handler
    ): JsonResponse {
        $data = $request->validated();

        $expense = $handler->handle(
            new CreateExpenseCommand(
                propertyId: $property->id,
                category: $data['category'],
                amount: (float) $data['amount'],
                date: $data['date'],
                description: $data['description'] ?? null,
            )
        );

        return response()->json([
            'data' => [
                'id' => $expense->id,
                'property_id' => $expense->property_id,
                'category' => $expense->category,
                'amount' => $expense->amount,
                'date' => $expense->date,
                'description' => $expense->description,
                'created_at' => $expense->created_at,
            ],
        ], 201);
    }
    public function annualSummary(
        Property $property,
        Request $request
    ): JsonResponse {
        $data = $request->validate([
            'year' => ['required', 'integer', 'digits:4'],
        ]);
    
        $year = (int) $data['year'];
    
        $expenses = $property->expenses()
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();
    
        $totalsByCategory = $expenses
            ->groupBy('category')
            ->map(fn ($items) => round($items->sum('amount'), 2));
    
        return response()->json([
            'data' => [
                'property_id' => $property->id,
                'year' => $year,
                'expenses' => $expenses,
                'totals_by_category' => $totalsByCategory,
                'total' => round($expenses->sum('amount'), 2),
            ],
        ]);
    }
}
