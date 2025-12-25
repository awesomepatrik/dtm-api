<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateXmlTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('xml', function (Blueprint $table) {
            $table->id();

            $table->string('url');
            $table->string('path');
            $table->string('name');
            $table->string('size');
            $table->string('parse_status');
            $table->string('json_path')->nullable();
            $table->string('formatted_path')->nullable();
            $table->boolean('sanitized')->default(false);
            $table->boolean('last_date_parse')->default(false);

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
        Schema::dropIfExists('xml');
    }
}
