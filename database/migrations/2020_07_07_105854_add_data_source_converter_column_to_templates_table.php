<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDataSourceConverterColumnToTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->string('data_source_converter')->after('data_source_type')->default("App\\\DataSource\\\Converters\\\Xml");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->dropColumn('data_source_converter');
        });
    }
}
