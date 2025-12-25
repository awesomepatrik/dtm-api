<?php

use Illuminate\Database\Seeder;
use App\MappingDataType;
use App\MappingDataTypeDetails;

class DataMappingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data_map = [
            [
                // Trucktype
                ['type' => 'Trucktype', 'type_no' => 'emnetype'],
                [
                    [ 'beskrivelse_dk'=>'Øvrige', 'beskrivelse_en'=>'Other', 'beskrivelse_de'=>'Sonstige', 'beskrivelse_no'=>'Øvrige', 'id'=> 0 ],
                    [ 'beskrivelse_dk'=>'Terrængående truck', 'beskrivelse_en'=>'Rough-Terrain-Forklift', 'beskrivelse_de'=>'Geländestapler', 'beskrivelse_no'=>'Terrenggående truck', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Container truck', 'beskrivelse_en'=>'Container-Stacker', 'beskrivelse_de'=>'Containerstapler', 'beskrivelse_no'=>'Container truck', 'id'=> 2 ],
                    [ 'beskrivelse_dk'=>'Container stacker', 'beskrivelse_en'=>'Reach-Stacker', 'beskrivelse_de'=>'Reach-Stacker', 'beskrivelse_no'=>'Container stacker', 'id'=> 4 ],
                    [ 'beskrivelse_dk'=>'Terminal trækker', 'beskrivelse_en'=>'Terminal Tractor', 'beskrivelse_de'=>'Terminaltraktor', 'beskrivelse_no'=>'Terminal trekker', 'id'=> 6 ],
                    [ 'beskrivelse_dk'=>'Trækker', 'beskrivelse_en'=>'Tractor', 'beskrivelse_de'=>'Schlepper', 'beskrivelse_no'=>'Trekker', 'id'=> 7 ],
                    [ 'beskrivelse_dk'=>'Trailer', 'beskrivelse_en'=>'Trailer', 'beskrivelse_de'=>'Anhänger', 'beskrivelse_no'=>'Trailer', 'id'=> 8 ],
                    [ 'beskrivelse_dk'=>'El-ladvogne og trækkere', 'beskrivelse_en'=>'Electric Platform Trucks', 'beskrivelse_de'=>'Elektro-Plattformwagen', 'beskrivelse_no'=>'El-ladevogn og trekker', 'id'=> 9 ],
                    [ 'beskrivelse_dk'=>'3-hjulet eltruck', 'beskrivelse_en'=>'Electric 3-wheel', 'beskrivelse_de'=>'Elektro 3-Rad', 'beskrivelse_no'=>'3-hjulet eltruck', 'id'=> 11 ],
                    [ 'beskrivelse_dk'=>'4-hjulet eltruck', 'beskrivelse_en'=>'Electric 4-wheel', 'beskrivelse_de'=>'Elektro 4-Rad', 'beskrivelse_no'=>'4-hjulet eltruck', 'id'=> 12 ],
                    [ 'beskrivelse_dk'=>'Dieseltruck', 'beskrivelse_en'=>'Diesel Forklift', 'beskrivelse_de'=>'Dieselstapler', 'beskrivelse_no'=>'Dieseltruck', 'id'=> 13 ],
                    [ 'beskrivelse_dk'=>'Kompakt truck', 'beskrivelse_en'=>'Compact Forklift Truck', 'beskrivelse_de'=>'Kompaktstapler', 'beskrivelse_no'=>'Kompakt truck', 'id'=> 14 ],
                    [ 'beskrivelse_dk'=>'Gastruck', 'beskrivelse_en'=>'LPG Forklift', 'beskrivelse_de'=>'Treibgasstapler', 'beskrivelse_no'=>'Propantruck', 'id'=> 15 ],
                    [ 'beskrivelse_dk'=>'El palleløfter', 'beskrivelse_en'=>'Pallet Truck', 'beskrivelse_de'=>'Niederhubwagen', 'beskrivelse_no'=>'El- Jekketralle', 'id'=> 16 ],
                    [ 'beskrivelse_dk'=>'Tværvogn', 'beskrivelse_en'=>'Seated LLP Truck', 'beskrivelse_de'=>'Quersitzhubwagen', 'beskrivelse_no'=>'Tvervogn', 'id'=> 17 ],
                    [ 'beskrivelse_dk'=>'Sakseløfter', 'beskrivelse_en'=>'Shears Elevating Truck Platf', 'beskrivelse_de'=>'Scherenhubwagen', 'beskrivelse_no'=>'Saxiløfter', 'id'=> 18 ],
                    [ 'beskrivelse_dk'=>'Palleløfter med vægt', 'beskrivelse_en'=>'Lift Truck with Scales', 'beskrivelse_de'=>'Hubwagen mit Waage', 'beskrivelse_no'=>'Jekketralle med vekt', 'id'=> 19 ],
                    [ 'beskrivelse_dk'=>'Hånd palleløfter', 'beskrivelse_en'=>'Hand Pallet Truck', 'beskrivelse_de'=>'Handhubwagen', 'beskrivelse_no'=>'Jekketralle', 'id'=> 20 ],
                    [ 'beskrivelse_dk'=>'Lavtløftende plukketruck', 'beskrivelse_en'=>'Low level Order Picker', 'beskrivelse_de'=>'Niederhubkommissionierer', 'beskrivelse_no'=>'Lavløftende plukktruck', 'id'=> 21 ],
                    [ 'beskrivelse_dk'=>'Mediumløftende plukketruck', 'beskrivelse_en'=>'Medium-lift Order Picker', 'beskrivelse_de'=>'Mittelhubkommissionierer', 'beskrivelse_no'=>'Mediumløftende plukktruck', 'id'=> 22 ],
                    [ 'beskrivelse_dk'=>'Højtløftende plukketruck', 'beskrivelse_en'=>'High level Order Picker', 'beskrivelse_de'=>'Hochhubkommissionierer', 'beskrivelse_no'=>'Høytløftende plukktruck', 'id'=> 23 ],
                    [ 'beskrivelse_dk'=>'El-stabler', 'beskrivelse_en'=>'High-lift Pallet Truck', 'beskrivelse_de'=>'Hochhubwagen', 'beskrivelse_no'=>'El-stabler', 'id'=> 24 ],
                    [ 'beskrivelse_dk'=>'El-stabler stand-in/on', 'beskrivelse_en'=>'Stacker Stand-on', 'beskrivelse_de'=>'Fahrerstandstapler', 'beskrivelse_no'=>'El-stabler stand-in/on', 'id'=> 25 ],
                    [ 'beskrivelse_dk'=>'Stabler sit-on', 'beskrivelse_en'=>'Stacker Sit-on', 'beskrivelse_de'=>'Quersitzstapler', 'beskrivelse_no'=>'Stabler sit-on', 'id'=> 26 ],
                    [ 'beskrivelse_dk'=>'Reachtruck', 'beskrivelse_en'=>'Reach Truck', 'beskrivelse_de'=>'Schubmaststapler', 'beskrivelse_no'=>'Skyvemast truck', 'id'=> 27 ],
                    [ 'beskrivelse_dk'=>'Smalgangstruck', 'beskrivelse_en'=>'Narrow Aisle Truck', 'beskrivelse_de'=>'Schmalgangstapler', 'beskrivelse_no'=>'Smalgangstruck', 'id'=> 28 ],
                    [ 'beskrivelse_dk'=>'El-stabler', 'beskrivelse_en'=>'Stacker Compact', 'beskrivelse_de'=>'Deichselgerät', 'beskrivelse_no'=>'El-stabler', 'id'=> 29 ],
                    [ 'beskrivelse_dk'=>'Teleskop truck', 'beskrivelse_en'=>'Telescopic Forklift, fixed', 'beskrivelse_de'=>'Teleskopstapler starr', 'beskrivelse_no'=>'Teleskop truck', 'id'=> 30 ],
                    [ 'beskrivelse_dk'=>'Teleskop truck, roterende', 'beskrivelse_en'=>'Telescopic Forklift, rotating', 'beskrivelse_de'=>'Teleskopstapler, drehbar', 'beskrivelse_no'=>'Teleskop truck, rotenende', 'id'=> 31 ],
                    [ 'beskrivelse_dk'=>'4-vejs sideloader', 'beskrivelse_en'=>'Four-way Side Loader', 'beskrivelse_de'=>'Vierwegeseitenstapler', 'beskrivelse_no'=>'4 veis sidelaster', 'id'=> 32 ],
                    [ 'beskrivelse_dk'=>'4-vejs reachtruck', 'beskrivelse_en'=>'Four-way Reach Truck', 'beskrivelse_de'=>'Vierwege-Schubmaststapler', 'beskrivelse_no'=>'4 veis skyvemasttruck', 'id'=> 33 ],
                    [ 'beskrivelse_dk'=>'Sideloader', 'beskrivelse_en'=>'Side Loader', 'beskrivelse_de'=>'Seitenstapler', 'beskrivelse_no'=>'Sidelaster', 'id'=> 34 ],
                    [ 'beskrivelse_dk'=>'Medbringetruck', 'beskrivelse_en'=>'Truck Mounted Forklift', 'beskrivelse_de'=>'Mitnehmstapler', 'beskrivelse_no'=>'Medbringertruck', 'id'=> 35 ],
                    [ 'beskrivelse_dk'=>'Selvkørende trailer', 'beskrivelse_en'=>'Tugger-train-trailer', 'beskrivelse_de'=>'Routenzuganhänger', 'beskrivelse_no'=>'Selvkjørende trailer', 'id'=> 36 ],
                ]
            ],
            [
                // Optisk stand (Optical condition, same as Technical condition)
                ['type' => 'Optisk stand', 'type_no' => 'stand'],
                [
                    [ 'beskrivelse_dk'=>'Som ny', 'beskrivelse_en'=>'Like new', 'beskrivelse_de'=>'Neuwertig', 'beskrivelse_no'=>'Som ny', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Meget god', 'beskrivelse_en'=>'Very good', 'beskrivelse_de'=>'Sehr gut', 'beskrivelse_no'=>'Veldig bra', 'id'=> 2 ],
                    [ 'beskrivelse_dk'=>'God', 'beskrivelse_en'=>'Good', 'beskrivelse_de'=>'Gut', 'beskrivelse_no'=>'Bra', 'id'=> 3 ],
                    [ 'beskrivelse_dk'=>'Normal', 'beskrivelse_en'=>'Normal', 'beskrivelse_de'=>'Normal', 'beskrivelse_no'=>'Normal', 'id'=> 4 ],
                    [ 'beskrivelse_dk'=>'Dårlig', 'beskrivelse_en'=>'Poor', 'beskrivelse_de'=>'Schlecht', 'beskrivelse_no'=>'Dårlig', 'id'=> 5 ],
                    [ 'beskrivelse_dk'=>'Meget dårlig', 'beskrivelse_en'=>'Very poor', 'beskrivelse_de'=>'Sehr schlecht', 'beskrivelse_no'=>'Veldig dårlig', 'id'=> 6 ],
                    [ 'beskrivelse_dk'=>'Fabriksny', 'beskrivelse_en'=>'New', 'beskrivelse_de'=>'Neu', 'beskrivelse_no'=>'Fabriksny', 'id'=> 7 ],
                ]
            ],
            [
                // Dækmontering drivhjul (front tyres)
                ['type' => 'Dækmontering drivhjul', 'type_no' => ''],
                [
                    [ 'beskrivelse_dk'=>'Ukendt', 'beskrivelse_en'=>'Unknown', 'beskrivelse_de'=>'Unbekannt', 'beskrivelse_no'=>'Ukjent', 'id'=> 0 ],
                    [ 'beskrivelse_dk'=>'Bandager', 'beskrivelse_en'=>'Cushion', 'beskrivelse_de'=>'Bandager-Reifen', 'beskrivelse_no'=>'Bandager', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Luftgummi', 'beskrivelse_en'=>'Pneumatic', 'beskrivelse_de'=>'Luft-Reifen', 'beskrivelse_no'=>'Luftgummi', 'id'=> 2 ],
                    [ 'beskrivelse_dk'=>'Polyurethan', 'beskrivelse_en'=>'Polyurethane', 'beskrivelse_de'=>'Polyurethan', 'beskrivelse_no'=>'Polyuretan', 'id'=> 3 ],
                    [ 'beskrivelse_dk'=>'Supersoft', 'beskrivelse_en'=>'Supersoft', 'beskrivelse_de'=>'Superelastik', 'beskrivelse_no'=>'Supersoft', 'id'=> 4 ],
                    [ 'beskrivelse_dk'=>'Solid', 'beskrivelse_en'=>'Solid', 'beskrivelse_de'=>'Vollgummi', 'beskrivelse_no'=>'Solid', 'id'=> 5 ],
                ]
            ],
            [
                // Dækmontering styrehjul (rear tyres)
                ['type' => 'Dækmontering styrehjul', 'type_no' => ''],
                [
                    [ 'beskrivelse_dk'=>'Ukendt', 'beskrivelse_en'=>'Unknown', 'beskrivelse_de'=>'Unbekannt', 'beskrivelse_no'=>'Ukjent', 'id'=> 0 ],
                    [ 'beskrivelse_dk'=>'Bandager', 'beskrivelse_en'=>'Cushion', 'beskrivelse_de'=>'Bandager-Reifen', 'beskrivelse_no'=>'Bandager', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Luftgummi', 'beskrivelse_en'=>'Pneumatic', 'beskrivelse_de'=>'Luft-Reifen', 'beskrivelse_no'=>'Luftgummi', 'id'=> 2 ],
                    [ 'beskrivelse_dk'=>'Polyurethan', 'beskrivelse_en'=>'Polyurethane', 'beskrivelse_de'=>'Polyurethan', 'beskrivelse_no'=>'Polyuretan', 'id'=> 3 ],
                    [ 'beskrivelse_dk'=>'Supersoft', 'beskrivelse_en'=>'Supersoft', 'beskrivelse_de'=>'Superelastik', 'beskrivelse_no'=>'Supersoft', 'id'=> 4 ],
                    [ 'beskrivelse_dk'=>'Solid', 'beskrivelse_en'=>'Solid', 'beskrivelse_de'=>'Vollgummi', 'beskrivelse_no'=>'Solid', 'id'=> 5 ],
                ]
            ],
            [
                // Drivmiddel
                ['type' => 'Drivmiddel', 'type_no' => ''],
                [
                    [ 'beskrivelse_dk'=>'El', 'beskrivelse_en'=>'Electric', 'beskrivelse_de'=>'Elektro', 'beskrivelse_no'=>'El', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Diesel', 'beskrivelse_en'=>'Diesel', 'beskrivelse_de'=>'Diesel', 'beskrivelse_no'=>'Diesel', 'id'=> 2 ],
                    [ 'beskrivelse_dk'=>'Gas', 'beskrivelse_en'=>'LPG', 'beskrivelse_de'=>'Treibgas', 'beskrivelse_no'=>'Gas', 'id'=> 3 ],
                    [ 'beskrivelse_dk'=>'Manuel/ingen', 'beskrivelse_en'=>'Manual/none', 'beskrivelse_de'=>'Hand/keiner', 'beskrivelse_no'=>'Manuel/ingen', 'id'=> 4 ],
                    [ 'beskrivelse_dk'=>'Benzin', 'beskrivelse_en'=>'Gasoline', 'beskrivelse_de'=>'Benzin', 'beskrivelse_no'=>'Bensin', 'id'=> 5 ],
                    [ 'beskrivelse_dk'=>'Naturgas', 'beskrivelse_en'=>'Natural gas (CNG)', 'beskrivelse_de'=>'Erdgas', 'beskrivelse_no'=>'Naturgas', 'id'=> 6 ],
                ]
            ],
            [
                // Masttype
                ['type' => 'Masttype', 'type_no' => ''],
                [
                    [ 'beskrivelse_dk'=>'Standard', 'beskrivelse_en'=>'Standard', 'beskrivelse_de'=>'Standard', 'beskrivelse_no'=>'Standard', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Duplex', 'beskrivelse_en'=>'Duplex', 'beskrivelse_de'=>'Duplex', 'beskrivelse_no'=>'Duplex', 'id'=> 3 ],
                    [ 'beskrivelse_dk'=>'Triplex', 'beskrivelse_en'=>'Triplex', 'beskrivelse_de'=>'Triplex', 'beskrivelse_no'=>'Triplex', 'id'=> 5 ],
                    [ 'beskrivelse_dk'=>'Quatro', 'beskrivelse_en'=>'Quatro', 'beskrivelse_de'=>'Quatro', 'beskrivelse_no'=>'Quatro', 'id'=> 8 ],
                    [ 'beskrivelse_dk'=>'Teleskop', 'beskrivelse_en'=>'Telescope', 'beskrivelse_de'=>'Teleskop', 'beskrivelse_no'=>'Teleskop', 'id'=> 9 ],
                    [ 'beskrivelse_dk'=>'Ingen', 'beskrivelse_en'=>'None', 'beskrivelse_de'=>'Keiner', 'beskrivelse_no'=>'Ingen', 'id'=> 0 ],
                ]
            ],
            [
                // Ekstraudstyr (Extra Equipment)
                ['type' => 'Ekstraudstyr', 'type_no' => ''],
                [
                    ['beskrivelse_dk'=>'3. ventil', 'beskrivelse_en'=>'3. valve', 'beskrivelse_de'=>'3. Ventil', 'beskrivelse_no'=>'3. ventil', 'id'=> 0 ],
                    ['beskrivelse_dk'=>'4. ventil', 'beskrivelse_en'=>'4. valve', 'beskrivelse_de'=>'4. Ventil', 'beskrivelse_no'=>'4. ventil', 'id'=> 1 ],
                    ['beskrivelse_dk'=>'Arbejdslys bag', 'beskrivelse_en'=>'Working lights rear', 'beskrivelse_de'=>'Arbeitsbeleuchtung hinten', 'beskrivelse_no'=>'Arbejdslys bag', 'id'=> 2 ],
                    ['beskrivelse_dk'=>'Arbejdslys front', 'beskrivelse_en'=>'Working lights front', 'beskrivelse_de'=>'Arbeitsbeleuchtung vorne', 'beskrivelse_no'=>'Arbejdslys front', 'id'=> 3 ],
                    ['beskrivelse_dk'=>'Styrtbøjle', 'beskrivelse_en'=>'Safety roof', 'beskrivelse_de'=>'Fahrerschutzdach', 'beskrivelse_no'=>'Vernebøyle', 'id'=> 4 ],
                    ['beskrivelse_dk'=>'Frontrude', 'beskrivelse_en'=>'Front pane', 'beskrivelse_de'=>'Frontscheibe', 'beskrivelse_no'=>'Frontrute', 'id'=> 5 ],
                    ['beskrivelse_dk'=>'Halvkabine', 'beskrivelse_en'=>'Semi cabin', 'beskrivelse_de'=>'Halbkabine', 'beskrivelse_no'=>'Halvkabin', 'id'=> 6 ],
                    ['beskrivelse_dk'=>'Kabinevarmer', 'beskrivelse_en'=>'Canin heater', 'beskrivelse_de'=>'Kabinenheizung', 'beskrivelse_no'=>'Kabinvarmer', 'id'=> 7 ],
                    ['beskrivelse_dk'=>'Lastgitter', 'beskrivelse_en'=>'Load-grill', 'beskrivelse_de'=>'Lastschutzgitter', 'beskrivelse_no'=>'Lastegitter', 'id'=> 8 ],
                    ['beskrivelse_dk'=>'Magnetventil', 'beskrivelse_en'=>'Spool valve', 'beskrivelse_de'=>'Magnetventil', 'beskrivelse_no'=>'Magnetventil', 'id'=> 9 ],
                    ['beskrivelse_dk'=>'Ekstra oliekøler', 'beskrivelse_en'=>'Extra oil-cooler', 'beskrivelse_de'=>'Extra Ölkühler', 'beskrivelse_no'=>'Ekstra oljekjøler', 'id'=> 10 ],
                    ['beskrivelse_dk'=>'Diesel partikelfilter', 'beskrivelse_en'=>'Diesel perticulate filter', 'beskrivelse_de'=>'Partikelfilter', 'beskrivelse_no'=>'Diesel partikelfilter', 'id'=> 11 ],
                    ['beskrivelse_dk'=>'Fuld belysning', 'beskrivelse_en'=>'Full lighting', 'beskrivelse_de'=>'StvZo Beluchtung', 'beskrivelse_no'=>'Full belysning', 'id'=> 12 ],
                    ['beskrivelse_dk'=>'Fuld kabine', 'beskrivelse_en'=>'Full cabin', 'beskrivelse_de'=>'Wetterschutz Vollkabine', 'beskrivelse_no'=>'Full kabin', 'id'=> 13 ],
                    ['beskrivelse_dk'=>'Eksplosionssikret', 'beskrivelse_en'=>'X-proof', 'beskrivelse_de'=>'X-Schutz', 'beskrivelse_no'=>'Eksplosjonssikret', 'id'=> 14 ],
                    ['beskrivelse_dk'=>'Elhydrauliske betjeningsgreb', 'beskrivelse_en'=>'Mini-lever hydraulics', 'beskrivelse_de'=>'Mini-Hebel für Hydraulik', 'beskrivelse_no'=>'Elhydrauliske spaker', 'id'=> 15 ],
                    ['beskrivelse_dk'=>'Initialløft', 'beskrivelse_en'=>'Initial lifting', 'beskrivelse_de'=>'Initialhub', 'beskrivelse_no'=>'Initiallift', 'id'=> 16 ],
                    ['beskrivelse_dk'=>'Air condition', 'beskrivelse_en'=>'Airconditioning', 'beskrivelse_de'=>'Klimaanlage', 'beskrivelse_no'=>'Air condition', 'id'=> 17 ],
                    ['beskrivelse_dk'=>'Fuld friløft', 'beskrivelse_en'=>'Full freelift', 'beskrivelse_de'=>'Voll-Freihub', 'beskrivelse_no'=>'Full friløft', 'id'=> 18 ],
                    ['beskrivelse_dk'=>'CE certifikat', 'beskrivelse_en'=>'CE Marking', 'beskrivelse_de'=>'CE Zeichen', 'beskrivelse_no'=>'CE sertifikat', 'id'=> 19 ],
                    ['beskrivelse_dk'=>'Special truck', 'beskrivelse_en'=>'Special trucks', 'beskrivelse_de'=>'Sonderbau', 'beskrivelse_no'=>'Special truck', 'id'=> 20 ],
                    ['beskrivelse_dk'=>'Rustfri stål', 'beskrivelse_en'=>'Stainless steel', 'beskrivelse_de'=>'Edelstahl', 'beskrivelse_no'=>'Rustfri stål', 'id'=> 21 ],
                    ['beskrivelse_dk'=>'Frysehus', 'beskrivelse_en'=>'Cold store', 'beskrivelse_de'=>'Kühlhaus', 'beskrivelse_no'=>'Frysehus', 'id'=> 22 ],
                    ['beskrivelse_dk'=>'Vægt', 'beskrivelse_en'=>'Scales', 'beskrivelse_de'=>'Waage', 'beskrivelse_no'=>'Vægt', 'id'=> 23 ],
                    ['beskrivelse_dk'=>'Tvillingehjul', 'beskrivelse_en'=>'Twin tyres', 'beskrivelse_de'=>'Zwillingsbereifung', 'beskrivelse_no'=>'Tvillingehjul', 'id'=> 24 ],
                ]
            ],
            [
                // Aggregat udstyr
                ['type' => 'Aggregat udstyr', 'type_no' => ''],
                [
                    [ 'beskrivelse_dk'=>'Teleskopgafler', 'beskrivelse_en'=>'Telescopic forks', 'beskrivelse_de'=>'Teleskop-Gabeln', 'beskrivelse_no'=>'Teleskopgafler', 'id'=> 0 ],
                    [ 'beskrivelse_dk'=>'Dobbeltklemme', 'beskrivelse_en'=>'Double clamp', 'beskrivelse_de'=>'Doppelklammer', 'beskrivelse_no'=>'Dobbeltklemme', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Dobbelt sideskift', 'beskrivelse_en'=>'Double sideshift', 'beskrivelse_de'=>'Doppelseitenschieber', 'beskrivelse_no'=>'Dobbelt sideskift', 'id'=> 2 ],
                    [ 'beskrivelse_dk'=>'360 grader rotator', 'beskrivelse_en'=>'360degree totator', 'beskrivelse_de'=>'Drehgerät', 'beskrivelse_no'=>'360 grader rotator', 'id'=> 3 ],
                    [ 'beskrivelse_dk'=>'3-palle klemme', 'beskrivelse_en'=>'3-pallet clamp', 'beskrivelse_de'=>'Dreifachklammer', 'beskrivelse_no'=>'3-pall klemme', 'id'=> 4 ],
                    [ 'beskrivelse_dk'=>'Triple sideskifte', 'beskrivelse_en'=>'Triple sideshift', 'beskrivelse_de'=>'Dreifachseitenschieber', 'beskrivelse_no'=>'Triple sideskifte', 'id'=> 5 ],
                    [ 'beskrivelse_dk'=>'Fadklemme', 'beskrivelse_en'=>'Barrel clamp', 'beskrivelse_de'=>'Faßklammer', 'beskrivelse_no'=>'Fatklemme', 'id'=> 6 ],
                    [ 'beskrivelse_dk'=>'Gaffelforlængere', 'beskrivelse_en'=>'Fork extensions', 'beskrivelse_de'=>'Gabelverlängerung', 'beskrivelse_no'=>'Gaffelforlengere', 'id'=> 7 ],
                    [ 'beskrivelse_dk'=>'Gaffelklemme', 'beskrivelse_en'=>'Fork clamp', 'beskrivelse_de'=>'Klammergabel', 'beskrivelse_no'=>'Gaffelklemme', 'id'=> 8 ],
                    [ 'beskrivelse_dk'=>'Lastgitter', 'beskrivelse_en'=>'Load grill', 'beskrivelse_de'=>'Lastschutzgitter', 'beskrivelse_no'=>'Lastegitter', 'id'=> 9 ],
                    [ 'beskrivelse_dk'=>'Teleskopgaffel', 'beskrivelse_en'=>'Telescopic forks', 'beskrivelse_de'=>'Schubgabel', 'beskrivelse_no'=>'Teleskopgaffel', 'id'=> 10 ],
                    [ 'beskrivelse_dk'=>'Hydraulisk skovl', 'beskrivelse_en'=>'Hydraulic shovel', 'beskrivelse_de'=>'Schüttgutschaufel', 'beskrivelse_no'=>'Hydraulisk skovl', 'id'=> 11 ],
                    [ 'beskrivelse_dk'=>'Sideskifte', 'beskrivelse_en'=>'Sideshift', 'beskrivelse_de'=>'Seitenschieber', 'beskrivelse_no'=>'Sideskifte', 'id'=> 12 ],
                    [ 'beskrivelse_dk'=>'Mandskabskurv', 'beskrivelse_en'=>'Personnel basket', 'beskrivelse_de'=>'Tragedorn', 'beskrivelse_no'=>'Mannskapskurv', 'id'=> 13 ],
                    [ 'beskrivelse_dk'=>'Gaffelflytter', 'beskrivelse_en'=>'Fork positioner', 'beskrivelse_de'=>'Zinkenverstellgerät', 'beskrivelse_no'=>'Gaffelspreder', 'id'=> 14 ],
                    [ 'beskrivelse_dk'=>'Dobbeltpalleaggregat', 'beskrivelse_en'=>'Double-pallet attachment', 'beskrivelse_de'=>'Doppelpalettenklammer', 'beskrivelse_no'=>'Dobbeltpalleaggregat', 'id'=> 15 ],
                    [ 'beskrivelse_dk'=>'Multipalleaggregat', 'beskrivelse_en'=>'Multi-pallet attachment', 'beskrivelse_de'=>'Doppelpalettengabel', 'beskrivelse_no'=>'Multipalleaggregat', 'id'=> 16 ],
                ]
            ],
            [
                //  Brugtkategori
                ['type' => 'Brugtkategori', 'type_no' => ''],
                [
                    [ 'beskrivelse_dk'=>'Ingen', 'beskrivelse_en'=>'None', 'beskrivelse_de'=>'Keiner', 'beskrivelse_no'=>'Ingen', 'id'=> 0 ],
                    [ 'beskrivelse_dk'=>'Guld', 'beskrivelse_en'=>'Gold', 'beskrivelse_de'=>'Gold', 'beskrivelse_no'=>'Gull', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Sølv', 'beskrivelse_en'=>'Silver', 'beskrivelse_de'=>'Silber', 'beskrivelse_no'=>'Sølv', 'id'=> 2 ],
                    [ 'beskrivelse_dk'=>'Bronze', 'beskrivelse_en'=>'Bronze', 'beskrivelse_de'=>'Bronze', 'beskrivelse_no'=>'Bronze', 'id'=> 3 ],
                ]
            ],
            [
                // Masttype _i
                ['type' => 'Masttype _i', 'type_no' => ''],
                [
                    [ 'beskrivelse_dk'=>'', 'beskrivelse_en'=>'', 'beskrivelse_de'=>'', 'beskrivelse_no'=>'', 'id'=> 0],
                    [ 'beskrivelse_dk'=>'Simplex', 'beskrivelse_en'=>'Simplex', 'beskrivelse_de'=>'Simplex', 'beskrivelse_no'=>'Simplex', 'id'=> 1 ],
                    [ 'beskrivelse_dk'=>'Duplex Frisigt', 'beskrivelse_en'=>'Duplex Frisigt', 'beskrivelse_de'=>'Duplex Frisigt', 'beskrivelse_no'=>'Duplex Frisigt', 'id'=> 2 ],
                    [ 'beskrivelse_dk'=>'Duplex Friløft', 'beskrivelse_en'=>'Duplex Friløft', 'beskrivelse_de'=>'Duplex Friløft', 'beskrivelse_no'=>'Duplex Friløft', 'id'=> 3 ],
                    [ 'beskrivelse_dk'=>'Triplex', 'beskrivelse_en'=>'Triplex', 'beskrivelse_de'=>'Triplex', 'beskrivelse_no'=>'Triplex', 'id'=> 4 ],
                    [ 'beskrivelse_dk'=>'Quadro', 'beskrivelse_en'=>'Quadro', 'beskrivelse_de'=>'Quadro', 'beskrivelse_no'=>'Quadro', 'id'=> 5 ],
                ]
            ]
        ];

        foreach($data_map as $map) {
            $c = MappingDataType::create($map[0]);

            foreach($map[1] as $detail) {
                $d = new MappingDataTypeDetails($detail);
                $c->details()->save($d);
            }
        }
    }
}
