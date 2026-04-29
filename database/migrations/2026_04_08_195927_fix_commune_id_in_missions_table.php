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
            $table->string('commune_id', 10)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->integer('commune_id')->nullable()->change();
        });
    }
};
