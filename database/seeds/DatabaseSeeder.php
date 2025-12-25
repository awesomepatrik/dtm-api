<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(TemplatesTableSeeder::class);
        $this->call(ClientsTableSeeder::class);

        // seed categories & category_details for ATS clients with xml-type data source
        // $this->call(CategoryTableSeeder::class);

        // seed mapping_datatypes & mapping_datatype_details tables for text-type data source
        // $this->call(DataMappingTableSeeder::class);

        // seed text headings for text-type data source
        // $this->call(TextHeadingsTableSeeder)
    }
}
