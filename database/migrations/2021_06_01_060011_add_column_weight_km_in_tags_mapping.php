<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnWeightKmInTagsMapping extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('xml_tags_mapping', function (Blueprint $table) {
            //
            $table->string('weight',255)->after('categories')->nullable();
            $table->string('km',255)->after('weight')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('xml_tags_mapping', function (Blueprint $table) {
            //
            $table->dropColumn('weight');
            $table->dropColumn('km');
        });
    }
}
