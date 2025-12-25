    <?php

use Illuminate\Database\Seeder;
use App\Template;

class TemplatesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $templates = [
            [
                'name'              => 'ats_xml_template',
                'data_source_type'  => 'xml',
                'itemtype'          => 'App\ItemModels\ATSItem'
            ],
            [
                'name'              => 'protruck_text_template',
                'data_source_type'  => 'text',
                'itemtype'          => 'App\ItemModels\ProtruckItem'
            ],
            [
                'name'              => 'jensen_xml_template',
                'data_source_type'  => 'xml',
                'itemtype'          => 'App\ItemModels\JensenItem'
            ],
            [
                'name'              => 'altimaskiner_xml_template',
                'data_source_type'  => 'xml',
                'itemtype'          => 'App\ItemModels\AltimaskinerItem'
            ]
        ];

        foreach($templates as $template) {
            Template::create($template);
        }
    }
}
