<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnCategoriesTagsMapping extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('xml_tags_mapping', function (Blueprint $table) {
            //
            $table->string('categories',255)->after('metadata')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::table('xml_tags_mapping', function (Blueprint $table) {
            //
            $table->dropColumn('categories');
        });
    }
}
