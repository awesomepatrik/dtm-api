<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientItemCategoryMappingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_item_category_mapping', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('item_id');
            $table->string('lastbilbasen_kategorier')->nullable();
            $table->string('lastbilbasen_opbygning')->nullable();
            $table->unsignedInteger('client_id')->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('client_item_category_mapping');
    }
}
