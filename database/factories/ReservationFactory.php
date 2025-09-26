<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Films;
use App\Models\Places;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $userId = User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id;
        $filmId = Films::query()->inRandomOrder()->value('id') ?? Films::factory()->create()->id;
        $placeId = Places::query()->inRandomOrder()->value('id') ?? Places::factory()->create()->id;

        return [
            'user_id' => $userId,
            'film_id' => $filmId,
            'place_id' => $placeId,
        ];
    }
}


