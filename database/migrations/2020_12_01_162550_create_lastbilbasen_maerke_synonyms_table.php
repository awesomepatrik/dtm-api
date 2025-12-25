<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLastbilbasenMaerkeSynonymsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lastbilbasen_maerke_synonyms', function (Blueprint $table) {
            $table->id();
            $table->integer('lastbilbasen_maerke_id');
            $table->string('maerke');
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
        Schema::dropIfExists('lastbilbasen_maerke_synonyms');
    }
}
