<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorePropertyTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_a_property(): void
    {
        $response = $this->postJson('/api/properties', [
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.cadastral_reference', '12345678901234567890')
            ->assertJsonPath('data.address', 'Calle Mayor 10, Madrid');

        $this->assertDatabaseHas('properties', [
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);
    }

    public function test_it_rejects_an_invalid_cadastral_reference(): void
    {
        $response = $this->postJson('/api/properties', [
            'cadastral_reference' => '12345',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['cadastral_reference']);

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_it_rejects_a_duplicate_cadastral_reference(): void
    {
        Property::create([
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Calle Mayor 10, Madrid',
        ]);

        $response = $this->postJson('/api/properties', [
            'cadastral_reference' => '12345678901234567890',
            'address' => 'Otra dirección, Barcelona',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['cadastral_reference']);

        $this->assertDatabaseCount('properties', 1);
    }

    public function test_it_requires_an_address(): void
    {
        $response = $this->postJson('/api/properties', [
            'cadastral_reference' => 'ABCDEFGHIJ1234567890',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['address']);

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_it_rejects_an_address_longer_than_255_characters(): void
    {
        $response = $this->postJson('/api/properties', [
            'cadastral_reference' => 'ABCDEFGHIJ1234567890',
            'address' => str_repeat('A', 256),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['address']);

        $this->assertDatabaseCount('properties', 0);
    }
}
