<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateXmlTagsMappingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('xml_tags_mapping', function (Blueprint $table) {
            $table->increments('id');
            $table->string('emne')->nullable();                     // item
            $table->string('emneid');                               // id
            $table->string('emnetype')->nullable();                 // maincategory
            $table->string('maerke')->nullable();                   // make
            $table->string('model')->nullable();                    // model
            $table->string('opbygning')->nullable();                // structure / category
            $table->string('aksel')->nullable();                    // dimension
            $table->string('stand')->nullable();                    // condition
            $table->string('aargang')->nullable();                  // year
            $table->string('regdato')->nullable();                  // registration date
            $table->string('regnr')->nullable();                    // registration number
            $table->string('synet')->nullable();
            $table->string('stelnr')->nullable();                   // Frame number
            $table->string('refnr')->nullable();                    // reference number (same with ID)
            $table->string('pris')->nullable();                     // price
            $table->string('datoCreate')->nullable();               // date created
            $table->string('datoLastEdit')->nullable();             // date updated
            $table->string('saelger')->nullable();                  // seller
            $table->string('detaljer')->nullable();                 // category details (usually from metadata)
            $table->string('billeder')->nullable();                 // images
            $table->string('beskrivelse')->nullable();              // description
            $table->string('metadata')->nullable();                 // other data
            $table->unsignedInteger('template_id');
            $table->timestamps();

            $table->foreign('template_id')->references('id')->on('templates')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('xml_tags_mapping');
    }
}
