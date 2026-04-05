<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->id();

            // Les infos brutes du fichier CSV
            $table->string('numero_mission')->unique();
            $table->string('label_mission')->nullable();
            $table->dateTime('date_aller')->nullable();
            $table->dateTime('date_retour')->nullable();
            $table->string('destination_brute');
            $table->integer('places_libres')->default(0);

            // Les infos "Intelligentes" extraites par notre code
            $table->string('code_postal_extrait', 5)->nullable();

            // La clé étrangère pour lier à la table communes (très important !)
            $table->foreignId('commune_id')->nullable()->constrained('communes')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
