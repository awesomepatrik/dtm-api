<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTachinesCategorySynonymsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tachines_categories_synonyms', function (Blueprint $table) {
            $table->id();
            $table->integer('tachines_category_id');
            $table->integer('category_level')->nullable();
            $table->string('category',255);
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
        Schema::dropIfExists('tachines_category_synonyms');
    }
}
