<?php

use App\Models\Films;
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
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->timestamp('released_date');
            $table->string('director');
            $table->decimal('duration');
            $table->timestamps();
        });

        Films::create([
            'title' => 'The Matrix',
            'released_date' => '1999-03-31 00:00:00',
            'director' => 'Lana Wachowski, Lilly Wachowski',
            'duration' => 136.0,
        ]);

        Films::create([
            'title' => 'Inception',
            'released_date' => '2010-07-16 00:00:00',
            'director' => 'Christopher Nolan',
            'duration' => 148.0,
        ]);

        Films::create([
            'title' => 'Pulp Fiction',
            'released_date' => '1994-10-14 00:00:00',
            'director' => 'Quentin Tarantino',
            'duration' => 154.0,
        ]);

        Films::create([
            'title' => 'The Lord of the Rings: The Fellowship of the Ring',
            'released_date' => '2001-12-19 00:00:00',
            'director' => 'Peter Jackson',
            'duration' => 178.0,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
