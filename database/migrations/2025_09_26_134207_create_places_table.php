<?php

use App\Models\Places;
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
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('adress');
            $table->integer('capacity');
            $table->timestamps();
        });

        Places::create([
            'name' => 'Cinema City Arena',
            'adress' => 'Budapest, Kerepesi út 9.',
            'capacity' => 350,
        ]);

        Places::create([
            'name' => 'Puskin Mozi',
            'adress' => 'Budapest, Kossuth Lajos utca 18.',
            'capacity' => 200,
        ]);

        Places::create([
            'name' => 'Uránia Nemzeti Filmszínház',
            'adress' => 'Budapest, Rákóczi út 21.',
            'capacity' => 430,
        ]);

        Places::create([
            'name' => 'Apolló Mozi',
            'adress' => 'Debrecen, Miklós utca 1.',
            'capacity' => 300,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
