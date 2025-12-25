<?php

use Illuminate\Database\Seeder;
use App\Template;
use App\Client;

class ClientsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $clients = [
            [
                'name'              => 'ATS Norway AS',
                'data_source_url'   => 'https://data.atsnorway.com/export/xml/ads/nb_NO/?key=klkng98s6ggkbXjf',
                'force_upload_url'  => 'https://lastbilbasen.dk/vehicle/sync?dealer_id=257',
                'template_id'       => 1,
                'cronjob'           => true
            ],
            [
                'name'              => 'ATS Sweden AB',
                'data_source_url'   => 'https://data.atssweden.com/export/xml/ads/sv_SE/?key=klkng98s6ggkbXjf',
                'force_upload_url'  => 'https://lastbilbasen.dk/vehicle/sync?dealer_id=258',
                'template_id'       => 1,
                'cronjob'           => true
            ],
            [
                'name'              => 'ProTruck A/S',
                'data_source_url'   => 'https://uniktruck.com/_export/ForkliftUploadLastbilBasenDk.txt',
                'force_upload_url'  => 'https://lastbilbasen.dk/vehicle/sync?dealer_id=268',
                'template_id'       => 2,
                'cronjob'           => false
            ],
            [
                'name'              => 'Jensen A/S',
                'data_source_url'   => 'https://www.jensenas.dk/impfeeds/dk-lastbilbasen.xml',
                'force_upload_url'  => 'https://lastbilbasen.dk/vehicle/sync?dealer_id=105',
                'template_id'       => 3,
                'cronjob'           => false
                ],
                [
                'name'              => 'Vendsyssel Last',
                'data_source_url'   => 'https://altimaskiner.dk/feed/6/xml',
                'force_upload_url'  => 'https://lastbilbasen.dk/vehicle/sync?dealer_id=243',
                'template_id'       => 4,
                'cronjob'           => false,
                ]
        ];

        foreach ($clients as $client) {
            $c = Client::create($client);
        }
    }
}
