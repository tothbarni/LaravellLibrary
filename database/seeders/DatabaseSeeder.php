<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Films;
use App\Models\Places;
use App\Models\Reservation;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        User::factory(10)->create();

        // Films and Places (Hungarian locale via factories)
        Films::factory(15)->create();
        Places::factory(6)->create();

        // Reservations referencing existing records
        $userIds = User::pluck('id');
        $filmIds = Films::pluck('id');
        $placeIds = Places::pluck('id');

        Reservation::factory()
            ->count(30)
            ->state(function () use ($userIds, $filmIds, $placeIds) {
                return [
                    'user_id' => $userIds->random(),
                    'film_id' => $filmIds->random(),
                    'place_id' => $placeIds->random(),
                ];
            })
            ->create();
    }
}
