<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientItemCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_item_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->integer('count')->default(0);
            $table->string('lastbilbasen_kategorier')->nullable();
            $table->string('lastbilbasen_opbygning')->nullable();
            $table->unsignedInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('client_item_categories');
    }
}
