<?php

use Illuminate\Database\Seeder;
use App\XMLTagMapping;

class XMLTagsMappingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     * > means child tag
     * @ means attribute
     */
    public function run()
    {
        $xml_tags = [
            [
                'emne'              => 'item',
                'emneid'            => 'id',
                'emnetype'          => 'maincategory',
                'maerke'            => 'make',
                'model'             => 'model',
                'opbygning'         => 'category',
                'aksel'             => null,
                'stand'             => null,
                'aargang'           => 'year',
                'regdato'           => null,
                'regnr'             => null,
                'synet'             => null,
                'stelnr'            => null,
                'refnr'             => 'id',
                'pris'              => 'price',
                'datoCreate'        => 'published',
                'datoLastEdit'      => 'changed',
                'saelger'           => null,
                'detaljer'          => null,
                'billeder'          => 'images',
                'beskrivelse'       => 'description',
                'metadata'          => 'metadata',
                'template_id'       => 1,
            ],
            [
                'emne'              => null,
                'emneid'            => 'id',
                'emnetype'          => 'custom',
                'maerke'            => 'make',
                'model'             => 'model',
                'opbygning'         => 'stand',
                'aksel'             => null,
                'stand'             => null,
                'aargang'           => null,
                'regdato'           => null,
                'regnr'             => null,
                'synet'             => null,
                'stelnr'            => null,
                'refnr'             => 'id',
                'pris'              => null,
                'datoCreate'        => null,
                'datoLastEdit'      => null,
                'saelger'           => null,
                'detaljer'          => null,
                'billeder'          => null,
                'beskrivelse'       => null,
                'metadata'          => null,
                'template_id'       => 2,
            ],
            [
                'emne'              => 'emne',
                'emneid'            => 'emneid',
                'emnetype'          => 'emnetype',
                'maerke'            => 'fabrikat',
                'model'             => 'model',
                'opbygning'         => 'opbygning',
                'aksel'             => 'aksel',
                'stand'             => null,
                'aargang'           => 'aargang',
                'regdato'           => null,
                'regnr'             => null,
                'synet'             => null,
                'stelnr'            => null,
                'refnr'             => null,
                'pris'              => 'pris',
                'datoCreate'        => null,
                'datoLastEdit'      => null,
                'saelger'           => 'saelger',
                'detaljer'          => null,
                'billeder'          => 'billder/billede[@url]',
                'beskrivelse'       => 'beskrivelse',
                'metadata'          => null,
                'template_id'       => 3,
            ],
            [
                'emne'              => 'AdvertData',
                'emneid'            => 'ADID',
                'emnetype'          => 'CategoryLvl3',
                'maerke'            => 'Brand',
                'model'             => 'Model',
                'opbygning'         => 'SubCategory',
                'aksel'             => null,
                'stand'             => null,
                'aargang'           => 'Year',
                'regdato'           => 'Fields/AdvertFieldData/Name[text()="RegDate"]/following-sibling::Value',
                'regnr'             => null,
                'synet'             => null,
                'stelnr'            => null,
                'refnr'             => 'Fields/AdvertFieldData/Name[text()="Ref.nr."]/following-sibling::Value',
                'pris'              => 'Price',
                'datoCreate'        => 'DateCreate',
                'datoLastEdit'      => 'DateUpdated',
                'saelger'           => null,
                'detaljer'          => null,
                'billeder'          => 'Pictures/AdvertPictureData/Url',
                'beskrivelse'       => 'Descriptions/AdvertDescriptionData/Description',
                'metadata'          => 'Fields/AdvertFieldData',
                'template_id'       => 4,
            ],
        ];

        foreach($xml_tags as $tag)
        {
            XMLTagMapping::create($tag);
        }
    }
}
