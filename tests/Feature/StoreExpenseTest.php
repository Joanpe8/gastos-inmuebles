<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreExpenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_an_expense(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->postJson(
            "/api/properties/{$property->id}/expenses",
            [
                'category' => 'IBI',
                'amount' => 350.50,
                'date' => '2026-06-15',
                'description' => 'Pago anual del IBI',
            ]
        );

        $response->assertStatus(201)
            ->assertJsonPath('data.property_id', $property->id)
            ->assertJsonPath('data.category', 'IBI')
            ->assertJsonPath('data.amount', 350.5);

        $this->assertDatabaseHas('expenses', [
            'property_id' => $property->id,
            'category' => 'IBI',
            'amount' => 350.50,
            'description' => 'Pago anual del IBI',
        ]);
    }

    public function test_it_rejects_an_invalid_category(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->postJson(
            "/api/properties/{$property->id}/expenses",
            [
                'category' => 'gasolina',
                'amount' => 50,
                'date' => '2026-06-15',
            ]
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['category']);

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_it_rejects_a_zero_or_negative_amount(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        foreach ([0, -50] as $amount) {
            $response = $this->postJson(
                "/api/properties/{$property->id}/expenses",
                [
                    'category' => 'IBI',
                    'amount' => $amount,
                    'date' => '2026-06-15',
                ]
            );

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['amount']);
        }

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_it_rejects_an_amount_with_more_than_two_decimal_places(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->postJson(
            "/api/properties/{$property->id}/expenses",
            [
                'category' => 'IBI',
                'amount' => 12.345,
                'date' => '2026-06-15',
            ]
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_it_rejects_a_future_date(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->postJson(
            "/api/properties/{$property->id}/expenses",
            [
                'category' => 'IBI',
                'amount' => 50,
                'date' => '2027-06-15',
            ]
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['date']);

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_it_rejects_a_description_longer_than_255_characters(): void
    {
        $property = Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->postJson(
            "/api/properties/{$property->id}/expenses",
            [
                'category' => 'IBI',
                'amount' => 50,
                'date' => '2026-06-15',
                'description' => str_repeat('A', 256),
            ]
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['description']);

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_it_returns_not_found_when_property_does_not_exist(): void
    {
        $response = $this->postJson('/api/properties/999/expenses', [
            'category' => 'IBI',
            'amount' => 50,
            'date' => '2026-06-15',
        ]);

        $response->assertNotFound();

        $this->assertDatabaseCount('expenses', 0);
    }
}
