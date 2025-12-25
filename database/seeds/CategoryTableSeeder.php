<?php

use Illuminate\Database\Seeder;
use App\Category;
use App\CategoryDetails;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                ['name_en' => 'Suspension', 'name_no' => 'Affjedring'],
                [
                    ['type' => 'bool', 'key' => 'for_parabel', 'description' => 'Front suspension is parabolic'],
                    ['type' => 'bool', 'key' => 'bag_parabel', 'description' => 'Back suspension is parabolic'],
                    ['type' => 'bool', 'key' => 'for_luft', 'description' => 'Front suspension is air'],
                    ['type' => 'bool', 'key' => 'bag_luft', 'description' => 'Back suspension is air'],
                    ['type' => 'bool', 'key' => 'for_konventionel', 'description' => 'Front suspension is spring'],
                    ['type' => 'bool', 'key' => 'bag_konventionel', 'description' => 'Back suspension is spring'],
                    ['type' => 'enum', 'key' => 'affjedring_for', 'description' => 'Front suspension kind',
                                'notes' => 'air, hydraulic, parabolic, spring'],
                    ['type' => 'enum', 'key' => 'affjedring_bag', 'description' => 'Back suspension kind',
                                'notes' => 'air, hydraulic, parabolic, spring'],
                    ['type' => 'bool', 'key' => 'luftaffjedret', 'description' => 'All axles have air suspension'],
                    ['type' => 'bool', 'key' => 'hydraulisk', 'description' => 'All axles have hydraulic suspension']
                ]
            ],
            [
                ['name_en' => 'Loads and stresses', 'name_no' => 'Belastninger'],
                [
                    ['type' => 'double', 'key' => 'max_arbejdstryk_(bar)', 'description' => 'Max operating prressure in bar',
                                'notes' => 'Applies to cranes'],
                    ['type' => 'double', 'key' => 'max_loeftekapasitet_(kg)', 'description' => 'Max lifting capacity in kg',
                                'notes' => 'Applies to cranes']
                ]
            ],
            [
                ['name_en' => 'Brakes', 'name_no' => 'Bremser'],
                [
                    ['type' => 'bool', 'key' => 'skivebremser', 'description' => 'Disc brakes'],
                    ['type' => 'bool', 'key' => 'abs', 'description' => 'Anti-lock braking system'],
                    ['type' => 'bool', 'key' => 'tromlebremser', 'description' => 'Drum brakes'],
                    ['type' => 'bool', 'key' => 'retarder', 'description' => 'Retarder']
                ]
            ],
            [
                ['name_en' => 'Chassis', 'name_no' => 'Chassis'],
                [
                    ['type' => 'double', 'key' => 'akseltryk', 'description' => 'Axle load in kg '],
                    ['type' => 'string', 'key' => 'akselafstand', 'description' => 'Axle distance with unit suffix, e.g 6.2m',
                                'notes' => ' cm, ft, in, km, m, mm, yd '],
                    ['type' => 'double', 'key' => 'akselafstand_mm', 'description' => 'Axle distance in mm'],
                    ['type' => 'bool', 'key' => 'ADR godkendt', 'description' => 'Has ADR equipment'],
                ]
            ],
            [
                ['name_en' => 'Container', 'name_no' => 'Container'],
                [
                    ['type' => 'double', 'key' => 'fod', 'description' => 'External length in feet',
                                'notes' => 'The system also accepts strings with unit suffix '],
                    ['type' => 'double', 'key' => 'kubik_meter', 'description' => 'Volume in m3',
                                'notes' => 'The system also accepts strings with unit suffix'],
                    ['type' => 'bool', 'key' => 'isoleret', 'description' => 'Has insolation'],
                ]
            ],
            [
                ['name_en' => 'Tires', 'name_no' => 'Daek'],
                [
                    ['type' => 'string', 'key' => 'stoerrelse', 'description' => 'Wheel size all axles'],
                    ['type' => 'string', 'key' => 'stoerrelse_1aks', 'description' => 'Wheel size first axle'],
                    ['type' => 'string', 'key' => 'stoerrelse_2aks', 'description' => 'Wheel size second axle'],
                    ['type' => 'string', 'key' => 'stoerrelse_3aks', 'description' => 'Wheel size third axle'],
                    ['type' => 'string', 'key' => 'stoerrelse_4aks', 'description' => 'Wheel size fourth axle'] ,
                    ['type' => 'int', 'key' => 'pct_tilbage', 'description' => 'Tire % remaining all axles'],
                    ['type' => 'int', 'key' => 'pct_tilbage_1aks', 'description' => 'Tire % remaining first axle'],
                    ['type' => 'int', 'key' => 'pct_tilbage_2aks', 'description' => 'Tire % remaining second axle'],
                    ['type' => 'int', 'key' => 'pct_tilbage_3aks', 'description' => 'Tire % remaining third axle'],
                    ['type' => 'int', 'key' => 'pct_tilbage_4aks', 'description' => 'Tire % remaining fourth axle'],
                    ['type' => 'bool', 'key' => 'alufaelge' , 'description' => 'Has alloy wheels'],
                    ['type' => 'bool', 'key' => 'dobbelt_boogie', 'description' => 'Double mounted bogie'],
                    ['type' => 'bool', 'key' => 'norsk_boogie_loeft', 'description' => 'Raiseable double mounted bogie',
                                'notes' => 'Danish people call it “Norwegian double bogie” because it is often used when driving to/in Norway'],
                    ['type' => 'bool', 'key' => 'reservehjulsophaeng', 'description' => 'Has spare tire'],
                ]
            ],
            [
                ['name_en' => 'Dimensions', 'name_no' => 'Dimensioner'],
                [
                    ['type' => 'double', 'key' => 'udv_hoejde', 'description' => 'External height mm', 'notes' => 'Also accepts unit suffix'],
                    ['type' => 'double', 'key' => 'udv_bredde', 'description' => 'External width mm', 'notes' => 'Also accepts unit suffix'],
                    ['type' => 'double', 'key' => 'udv_laengde', 'description' => 'External length mm', 'notes' => 'Also accepts unit suffix'],
                    ['type' => 'double', 'key' => 'ind_hoejde', 'description' => 'Internal height mm', 'notes' => 'Also accepts unit suffix'],
                    ['type' => 'double', 'key' => 'ind_bredde', 'description' => 'Internal width mm', 'notes' => 'Also accepts unit suffix'],
                    ['type' => 'double', 'key' => 'ind_laengde', 'description' => 'Internal length mm', 'notes' => 'Also accepts unit suffix'],
                ]
            ],
            [
                ['name_en' => 'Hoist', 'name_no' => 'Hejs'],
                [
                    ['type' => 'bool', 'key' => 'wirehejs', 'description' => 'Wire hoist'],
                    ['type' => 'string', 'key' => 'fabrikat', 'description' =>'Make'],
                    ['type' => 'bool', 'key' => '3_vejs', 'description' => 'Is three-way hoist'],
                    ['type' => 'bool', 'key' => 'hejs', 'description' => 'Normal hoist'],
                    ['type' => 'double', 'key' => 'max_containerlaengde_mm', 'description' => 'Max container length for the hoist in mm',
                                'notes' => 'Also accepts unit suffix'],
                    ['type' => 'int', 'key' => 'aargang', 'description' => 'Year'],
                    ['type' => 'bool', 'key' => 'kroghejs', 'description' => 'Hook lift hoist'],
                    ['type' => 'bool', 'key' => 'friloeb', 'description' => 'Has freewheel'],
                ]
            ],
            [
                ['name_en' => 'Hydraulic', 'name_no' => 'Hydraulik'],
                [
                    ['type' => 'bool', 'key' => 'hydraulik_anlaeg', 'description' => 'Crane uses hydraulic']
                ]
            ],
            [
                ['name_en' => 'Cabin', 'name_no' => 'Kabine'],
                [
                    ['type' => 'bool', 'key' => 'aircondition', 'description' => 'Aircondition'],
                    ['type' => 'string', 'key' => 'udstyrspakke', 'description' => 'Cabin equipment package',
                                'notes' => 'Manufacturers usually offer different equipment packages for their vehicles. This field contains the title of chosen one.'],
                    ['type' => 'bool', 'key' => 'komfort+_pakke', 'description' =>'“Comfort+” equipment package',
                                'notes' => 'This is a shorthand for the field “udstyrspakke” '],
                    ['type' => 'bool', 'key' => 'new_york_pakke', 'description' => '“New York” equipment package ',
                                'notes' => 'This is a shorthand for the field “udstyrspakke”'],
                    ['type' => 'bool', 'key' => 'euro_cruise_pakke', 'description' => '“Euro Cruise” equipment package',
                                'notes' => 'This is a shorthand for the field “udstyrspakke”'],
                    ['type' => 'bool', 'key' => 'Safety pakke', 'description' => '“Safety” equipment package',
                                'notes' => 'This is a shorthand for the field “udstyrspakke”'],
                    ['type' => 'string', 'key' => 'kabinetype', 'description' => 'Cabin kind'],
                    ['type' => 'bool', 'key' => 'bakkamera', 'description' => 'Rear view camera'],
                    ['type' => 'bool', 'key' => 'sovekabine', 'description' => 'Has sleeping place for the driver',
                                'notes' => 'Usually for busses'],
                    ['type' => 'bool', 'key' => 'fartpilot', 'description' => 'Cruise control'],
                    ['type' => 'bool', 'key' => 'el ruder', 'description' => 'Electric windows'],
                    ['type' => 'bool', 'key' => 'servicebog', 'description' => 'Has service record'],
                    ['type' => 'bool', 'key' => 'klimaanlaeg', 'description' => 'Climate control'],
                    ['type' => 'bool', 'key' => 'analog_fartskriver', 'description' => 'Analog tachograph'],
                    ['type' => 'bool', 'key' => 'navigation', 'description' => 'Navigation (GPS)'],
                    ['type' => 'bool', 'key' => 'kabinevarme', 'description' => 'Cabin heater'],
                    ['type' => 'bool', 'key' => 'afstandsradar_(acc)', 'description' => 'Distance radar'],
                    ['type' => 'int', 'key' => 'antal_siddepladser', 'description' => 'Number of seats',
                                'notes' => 'Usually for busses'],
                    ['type' => 'bool', 'key' => 'saedevarme', 'description' => 'Heated seats'],
                    ['type' => 'bool', 'key' => 'xenon_lys', 'description' => 'Xenon lights'],
                ]
            ],
            [
                ['name_en' => 'Refridgerated cargo hold', 'name_no' => 'Koel'],
                [
                    ['type' => 'int', 'key' => 'timer_diesel', 'description' => 'Number of hours on fuel'],
                    ['type' => 'int', 'key' => 'timerel', 'description' => 'Number of hours on electricity'],
                    ['type' => 'int', 'key' => 'koelemaskine_aargang', 'description' => 'Year of cooling machine'],
                    ['type' => 'bool', 'key' => 'dobbelt_compartment', 'description' => 'Has double compartment'],
                    ['type' => 'string', 'key' => 'model', 'description' => 'Model'],
                    ['type' => 'bool', 'key' => 'temperatur_data_logger', 'description' => 'Has temperature data logger'],
                ]
            ],
            [
                ['name_en' => 'Crane', 'name_no' => 'Kran'],
                [
                    ['type' => 'int', 'key' => 'aargang', 'description' => 'Year'],
                    ['type' => 'bool', 'key' => 'aftagelig', 'description' => 'Is detachable'],
                ]
            ],
            [
                ['name_en' => 'Lift', 'name_no' => 'Lift'],
                [
                    ['type' => 'string', 'key' => 'fabrikat', 'description' => 'Make'],
                    ['type' => 'bool', 'key' => 'fjernbetjening', 'description' => 'Has remote control'],
                    ['type' => 'int', 'key' => 'aargang', 'description' => 'Year'],
                ]
            ],
            [
                ['name_en' => 'Engine and transmission', 'name_no' => 'Motor_og_transmission'],
                [
                    ['type' => 'int', 'key' => 'hk', 'description' => 'Horsepower'],
                    ['type' => 'double', 'key' => 'km', 'description' => 'Kilometers driven ', 'notes' => 'Also supports unit suffix'],
                    ['type' => 'string', 'key' => 'gearkasse', 'description' => 'Gearbox info'],
                    ['type' => 'enum', 'key' =>'eurotype', 'description' => 'Euro emission standard, e.g. “euro1”'],
                    ['type' => 'int', 'key' => 'tank_antal', 'description' => 'Number of fuel tanks'],
                    ['type' => 'double', 'key' => 'tank_liter', 'description' => 'Fuel capacity in liters', 'notes' => 'Also supports volume units'],
                    ['type' => 'bool', 'key' => 'retarder', 'description' => 'Has retarder'],
                    ['type' => 'bool', 'key' => 'servicebog', 'description' => 'Has service record'],
                    ['type' => 'bool', 'key' => 'automatgear', 'description' => 'Has automatic gearbox'],
                    ['type' => 'bool', 'key' => 'manuel_gear', 'description' => 'Has manual gearbox'],
                    ['type' => 'bool', 'key' => 'adblue', 'description' => 'Has Ad-blue'],
                ]
            ],
            [
                ['name_en' => 'Registration', 'name_no' => 'Registrering'],
                [
                    ['type' => 'int', 'key' => 'aargang', 'description' => 'Year'],
                    ['type' => 'date', 'key' => 'registreringsdato', 'description' => 'Registration date ', 'notes' => 'ISO8601'],
                    ['type' => 'date', 'key' => 'sidst_synet', 'description' => 'Last inspection date ', 'notes' => 'ISO8601'],
                    ['type' => 'string', 'key' => 'reference_nr', 'description' => 'Reference number '],
                    ['type' => 'string', 'key' => 'chassis_nr', 'description' => 'Identification number (VIN)'],
                    ['type' => 'string', 'key' => 'reg_nr', 'description' => 'Registration number '],
                ]
            ],
            [
                ['name_en' => 'Equipment control', 'name_no' => 'Styring'],
                [
                    ['type' => 'bool', 'key' => 'radiostyring_(fjernstyring)', 'description' => 'Crane remote control'],
                    ['type' => 'bool', 'key' => 'manuel_topsaede', 'description' => 'Manual top seat'],
                    ['type' => 'bool', 'key' => 'manuel_sidestyring', 'description' => 'Manual side control']
                ]
            ],
            [
                ['name_en' => 'Tank cargo hold', 'name_no' => 'Tank'],
                [
                    ['type' => 'int', 'key' => 'antal_skillerum'],
                    ['type' => 'double', 'key' => 'liter', 'description' => 'Volume in liters',
                                'notes' => 'Also supports other volume units as suffix'],
                    ['type' => 'bool', 'key' => 'isolering', 'description' => 'Has insolation'],
                    ['type' => 'bool', 'key' => 'pumpe', 'description' => 'Has pump'],
                    ['type' => 'bool', 'key' => 'taeller', 'description' => 'Has counter'],
                    ['type' => 'bool', 'key' => 'top_fyld', 'description' => 'Has top fill'],
                    ['type' => 'bool', 'key' => 'foedevaregodkendt', 'description' => 'Is approved for food'],
                ]
            ],
            [
                ['name_en' => 'Tip', 'name_no' => 'Tip'],
                [
                    ['type' => 'bool', 'key' => '1-vejs', 'description' => '1-way tip'],
                    ['type' => 'bool', 'key' => '2-vejs', 'description' => '2-way tip'],
                    ['type' => 'bool', 'key' => '3-vejs', 'description' => '3-way tip'],
                    ['type' => 'bool', 'key' => 'bagtip', 'description' => 'Back tip'],
                    ['type' => 'bool', 'key' => 'sidetip', 'description' => 'Side tip'],
                    ['type' => 'bool', 'key' => 'aut_bagsmaek', 'description' => 'Automatic tailgate'],
                ]
            ],
            [
                ['name_en' => 'Weight', 'name_no' => 'Vaegt'],
                [
                    ['type' => 'double', 'key' => 'totalvaegt', 'description' => 'Total weight in kg ', 'notes' => 'Also supports mass units'],
                    ['type' => 'double', 'key' => 'egenvaegt', 'description' => 'Own weight in kg', 'notes' => 'Also supports mass units'],
                    ['type' => 'double', 'key' => 'lastevne', 'description' => 'Load capacity in kg', 'notes' => 'Also supports mass units'],
                    ['type' => 'double', 'key' => 'akseltryk', 'description' => 'Axle load in kg', 'notes' => 'Also supports mass units'],
                ]
            ],
            [
                ['name_en' => 'Hook-lift hoist', 'name_no' => 'kroghejs'],
                [
                    ['type' => 'string', 'key' => 'fabrikat', 'description' => 'Make'],
                    ['type' => 'bool', 'key' => '3_vejs_tip', 'description' => '3-way tip'],
                    ['type' => 'bool', 'key' => 'hejs', 'description' => 'Hoist'],
                    ['type' => 'double', 'key' => 'max_container_laengde', 'description' => 'Max container length in mm',
                                'notes' => 'Also accepts unit suffix'],
                    ['type' => 'int', 'key' => 'aargang', 'description' => 'Year'],
                    ['type' => 'bool', 'key' => 'kroghejs', 'description' => 'Hook-lift hoist'],
                    ['type' => 'bool', 'key' => 'friloeb', 'description' => 'Has freewheel'],
                    ['type' => 'bool', 'key' => '1_vejs_tip', 'description' => '1-way tip'],
                ]
            ],
            [
                ['name_en' => 'Transmission', 'name_no' => 'Transmission'],
                [
                    ['type' => 'int', 'key' => 'hk', 'description' => 'Horsepower'],
                    ['type' => 'double', 'key' => 'km', 'description' => 'Kilometers driven', 'notes' => 'Also supports length units'],
                    ['type' => 'string', 'key' => 'gearkasse', 'description' => 'Gearbox info'],
                    ['type' => 'enum', 'key' => 'eurotype', 'description' => 'Euro emission standard, e.g. “euro1”'],
                    ['type' => 'int', 'key' => 'tank_antal', 'description' => 'Number of fuel tanks'],
                    ['type' => 'int', 'key' => 'tank_liter', 'description' => 'Fuel capacity in liters', 'notes' => 'Also supports volume units'],
                    ['type' => 'bool', 'key' => 'retarder', 'description' => 'Has retarder'],
                    ['type' => 'bool', 'key' => 'Servicebog', 'description' => 'Has service record'],
                    ['type' => 'bool', 'key' => 'automatgear', 'description' => 'Has automatic gearbox'],
                    ['type' => 'bool', 'key' => 'manuel_gear', 'description' => 'Has manual gearbox'],
                    ['type' => 'bool', 'key' => 'adblue', 'description' => 'Ad-blue'],
                ]
            ],
            [
                ['name_en' => 'Crane extension', 'name_no' => 'udskud_raekkevidde'],
                [
                    ['type' => 'bool', 'key' => 'udskud_(hydraulisk)', 'description' => 'Hydraulic crane extension '],
                    ['type' => 'bool', 'key' => 'udskud_(manuelt)', 'description' => 'Manual crane extension'],
                    ['type' => 'bool', 'key' => 'flyjib', 'description' => 'Has fly jib'],
                ]
            ]
        ];

        foreach($categories as $cat) {
            $c = Category::create($cat[0]);

            foreach($cat[1] as $detail) {
                $d = new CategoryDetails($detail);
                $c->details()->save($d);
            }
        }
    }
}
