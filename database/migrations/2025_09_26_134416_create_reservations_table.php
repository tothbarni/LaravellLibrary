<?php

use App\Models\Reservation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained("users");
            $table->foreignId("film_id")->constrained("films");
            $table->foreignId("place_id")->constrained("places");
            $table->timestamps();
        });

        Reservation::create([
            'user_id' => 1,
            'film_id' => 3,
            'place_id' => 2,
        ]);

        Reservation::create([
            'user_id' => 2,
            'film_id' => 1,
            'place_id' => 4,
        ]);

        Reservation::create([
            'user_id' => 4,
            'film_id' => 2,
            'place_id' => 1,
        ]);

        Reservation::create([
            'user_id' => 3,
            'film_id' => 4,
            'place_id' => 3,
        ]);


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
