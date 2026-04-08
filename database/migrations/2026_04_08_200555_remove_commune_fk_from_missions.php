<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('missions', function (Blueprint $table) {
            // Supprime la contrainte FK
            $table->dropForeign(['commune_id']);
            // Remet la colonne comme simple string sans contrainte
            $table->string('commune_id', 10)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->foreign('commune_id')->references('id')->on('communes');
        });
    }
};
