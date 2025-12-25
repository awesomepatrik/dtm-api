<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMappingDatatypeDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mapping_datatype_details', function (Blueprint $table) {
            $table->integer('id');
            $table->string('beskrivelse_dk');
            $table->string('beskrivelse_en');
            $table->string('beskrivelse_de');
            $table->string('beskrivelse_no');
            $table->unsignedInteger('type_id');

            $table->primary(['id','type_id']);
            $table->foreign('type_id')->references('id')->on('mapping_datatypes')
                    ->onDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('mapping_datatype_details');
    }
}
