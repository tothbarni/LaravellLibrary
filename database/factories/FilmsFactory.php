<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Films>
 */
class FilmsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => rtrim(fake('hu_HU')->sentence(mt_rand(2, 5)), '.'),
            'released_date' => fake('hu_HU')->dateTimeBetween('-30 years', 'now'),
            'director' => fake('hu_HU')->name(),
            'duration' => fake('hu_HU')->numberBetween(70, 210),
        ];
    }
}
