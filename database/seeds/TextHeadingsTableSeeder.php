<?php

use Illuminate\Database\Seeder;
use App\TextHeading;
use App\Template;

class TextHeadingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $headings = [
            'id',                       // item id
            'maerke',                   // make
            'model',                    // model
            'model_de',
            'model_en',
            'model_no',
            'serialnumber',             // regnr ??
            'emnetype',                 // trucktype = emnetype/maincategory
            'stand',                    // Optical condition - Optisk stand
            'technical_condition',      // Optical condition - Optisk stand
            'forktype_description',
            'fork_carriage',
            'fork_carriage_de',
            'fork_carriage_en',
            'fork_carriage_no',
            'aargang',                   // year
            'running_hours',
            'closed_height',
            'lift_height',
            'front_tyres',
            'rear_tyres',
            'engine_type',
            'dealer_price',
            'pris',                     // customer_price_DKK
            'capacity',
            'additional_equipment',
            'additional_equipment_ge',
            'additional_equipment_en',
            'additional_equipment_no',
            'attachments',
            'attachments_ge',
            'attachments_en',
            'attachments_no',
            'free_lift',
            'battery',
            'battery_ge',
            'battery_en',
            'battery_no',
            'dealer_remarks',
            'dealer_remarks_ge',
            'dealer_remarks_en',
            'dealer_remarks_no',
            'masttype',
            'engine',
            'engine_ge',
            'engine_en',
            'engine_no',
            'additional_equipment_bits',
            'delivery_from',
            'tramission',
            'transmission_ge',
            'transmission_en',
            'transmission_no',
            'attachment_bits',
            'VF',                       // visible_to_dealers
            'VH',                       // visible_own_homepage
            'Vmanu',                    // Visible on manufacturer og association-page
            'VEK',                      // Visible for end users
            'rental',
            'length',
            'width',
            'weight',
            'remarks_customer',
            'remarks_customer_ge',
            'remarks_customer_en',
            'remarks_customer_no',
            'exposure',
            'end_user_price_EUR',
            'end_user_price_NOK',
            'used_category',
            'mast',
            'mast_ge',
            'mast_en',
            'mast_no',
            'lights',
            'lights_ge',
            'lights_en',
            'lights_no',
            'load_center',
        ];

        $template = Template::where('name', 'protruck_text_template')->first();

        foreach($headings as $h)
        {
            $heading = new TextHeading(['name' => $h]);
            $template->headings()->save($heading);
        }
    }
}
