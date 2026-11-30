<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnualExpenseSummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_the_annual_expense_summary(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        Expense::create([
            'property_id' => $property->id,
            'category' => 'IBI',
            'amount' => 350.50,
            'date' => '2026-06-15',
            'description' => 'Pago anual del IBI',
        ]);

        Expense::create([
            'property_id' => $property->id,
            'category' => 'seguro',
            'amount' => 200.00,
            'date' => '2026-03-10',
            'description' => 'Seguro del inmueble',
        ]);

        Expense::create([
            'property_id' => $property->id,
            'category' => 'IBI',
            'amount' => 100.00,
            'date' => '2026-09-20',
            'description' => 'Segundo pago del IBI',
        ]);

        $response = $this->getJson(
            "/api/properties/{$property->id}/expenses/summary?year=2026"
        );

        $response->assertOk()
            ->assertJsonPath('data.property_id', $property->id)
            ->assertJsonPath('data.year', 2026)
            ->assertJsonCount(3, 'data.expenses')
            ->assertJsonPath('data.totals_by_category.IBI', 450.5)
            ->assertJsonPath('data.totals_by_category.seguro', 200)
            ->assertJsonPath('data.total', 650.5);
    }

    public function test_it_does_not_include_expenses_from_other_years(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        Expense::create([
            'property_id' => $property->id,
            'category' => 'IBI',
            'amount' => 350.00,
            'date' => '2026-06-15',
        ]);

        Expense::create([
            'property_id' => $property->id,
            'category' => 'IBI',
            'amount' => 200.00,
            'date' => '2025-06-15',
        ]);

        $response = $this->getJson(
            "/api/properties/{$property->id}/expenses/summary?year=2026"
        );

        $response->assertOk()
            ->assertJsonCount(1, 'data.expenses')
            ->assertJsonPath('data.total', 350);
    }

    public function test_it_returns_an_empty_summary_when_there_are_no_expenses(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->getJson(
            "/api/properties/{$property->id}/expenses/summary?year=2026"
        );

        $response->assertOk()
            ->assertJsonCount(0, 'data.expenses')
            ->assertJsonPath('data.total', 0)
            ->assertJsonPath('data.totals_by_category', []);
    }

    public function test_it_requires_a_year(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->getJson(
            "/api/properties/{$property->id}/expenses/summary"
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['year']);
    }

    public function test_it_rejects_an_invalid_year(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->getJson(
            "/api/properties/{$property->id}/expenses/summary?year=abc"
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['year']);
    }

    public function test_it_returns_not_found_when_property_does_not_exist(): void
    {
        $response = $this->getJson(
            '/api/properties/999/expenses/summary?year=2026'
        );

        $response->assertNotFound();
    }
}
