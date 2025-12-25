<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInClientItemCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('client_item_categories', function (Blueprint $table) {
            //
            $table->string('tachines_category',255)->nullable()->after('lastbilbasen_opbygning');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('client_item_categories', function (Blueprint $table) {
            //
            $table->dropColumn('tachines_category');
        });
    }
}
