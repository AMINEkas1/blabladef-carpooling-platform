<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBaseMilitairesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Attention au 's' de bases_militaires pour correspondre à tes appels DB::table()
        Schema::create('bases_militaires', function (Blueprint $table) {
            $table->id('id_base_militaire'); // Clé primaire spécifique
            $table->string('nom_de_la_base');
            $table->string('ville')->nullable(); // Ajouté pour correspondre à tes données
            $table->string('nom_de_la_commune')->nullable();
            $table->string('acronyme')->nullable();
            $table->string('code_postal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bases_militaires');
    }
}
