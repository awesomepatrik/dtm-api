<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateViewClientItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("CREATE VIEW view_client_items_count AS
            SELECT clients.id, clients.name, count(items.id) as count
            FROM clients LEFT JOIN items ON clients.id = items.client_id
            Group BY clients.id, clients.name
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW view_client_items_count");
    }
}
