<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Places>
 */
class PlacesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Mozi ' . fake('hu_HU')->citySuffix() . ' ' . fake('hu_HU')->streetName(),
            'adress' => fake('hu_HU')->city() . ', ' . fake('hu_HU')->streetAddress(),
            'capacity' => fake('hu_HU')->numberBetween(50, 500),
        ];
    }
}
