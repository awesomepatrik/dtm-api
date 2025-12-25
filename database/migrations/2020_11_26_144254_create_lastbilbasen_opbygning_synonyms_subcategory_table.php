<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLastbilbasenOpbygningSynonymsSubcategoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lastbilbasen_opbygning_synonyms_subcategory', function (Blueprint $table) {
            $table->id();
            $table->string('subcategory');
            $table->integer('sent')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lastbilbasen_opbygning_synonyms_subcategory');
    }
}
