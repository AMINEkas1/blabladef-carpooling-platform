<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('communes', function (Blueprint $table) {
            $table->id(); // Clé primaire auto-incrémentée (attendue par Laravel)
            $table->string('code_commune_insee')->unique()->nullable();
            $table->string('nom'); // Renommé pour correspondre à ton contrôleur d'inscription
            $table->string('code_postal');
            $table->string('libelle_d_acheminement')->nullable();

            // Colonnes vitales pour l'algorithme de regroupement (coordonnées GPS)
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();

            $table->timestamps();

            // Ajout des index pour accélérer les recherches lors de l'inscription
            $table->index('nom');
            $table->index('code_postal');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('communes');
    }
}
