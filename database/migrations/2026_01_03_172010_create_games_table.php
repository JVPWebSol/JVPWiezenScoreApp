<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

$adjectives = ['Dronken', 'Slappe', 'Zwoele', 'Vettige', 'Slimme', 'Valse'];
$animals = ['Bever', 'Papegaai', 'Wasbeer', 'Egel', 'Kalkoen', 'Marmot'];
$randomName = $adjectives[array_rand($adjectives)] . ' ' . $animals[array_rand($animals)];
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('games', function (Blueprint $table) {
        $table->id();
        $table->string('name')->nullable();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link naar de ingelogde gebruiker
        $table->string('player_1');
        $table->string('player_2');
        $table->string('player_3');
        $table->string('player_4');
        $table->string('player_5');
        $table->integer('dealer_index')->default(1); // Wie begint als deler?
        $table->boolean('dealer_scores')->default(true); // Scoort de deler mee?
        $table->timestamps(); // Houdt automatisch 'created_at' bij
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
