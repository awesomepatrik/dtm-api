<?php

namespace App\ItemModels;

use App\MappingDataType;
use App\ClientItemCategory;

class ProtruckItem extends Item
{
     /** ------------------------------------- M O D E L   E V E N T S -----------------------------------------------
     *
     * before deleting items, delete first related category details
     */
    protected static function booted()
    {
       // get item category, store it in client_item_categories table
       static::created(function ($item)
       {
            $emnetype = $item->body['emnetype'];
            $kategori =  is_numeric($emnetype) ? $item->get_beskrivelse_dk($item->valueOf('Trucktype', $emnetype)) : '';

            if ($kategori)
            {
                if (is_array($kategori)){
                    $kategori = implode(' ', $kategori);
                }
                $category = ClientItemCategory::updateOrCreate(
                    ['category' => $kategori, 'client_id' => $item->client->id],
                    ['client_id' => $item->client->id]
                )->increment('count');
            }
       });
   }
    /** ------------------------------------------------------------------------------------------------------------
     * To get data from DataMapping that corresponds to the export_id of a given type.
     */
    public function valueOf($type, $export_id)
    {
        $type = MappingDataType::where('type', $type)->first();
        $details = $type->details->where('id', $export_id)->first();

        return $details;
    }

    public function get_beskrivelse_dk($map)
    {
        return $map->beskrivelse_dk;
    }

    /**
     * Override parent getMainCategoryAttribute, get string value since text file returns only an export_id.
     */
    public function getEmnetypeAttribute()
    {
        $emnetype = $this->body['emnetype'] ? $this->get_beskrivelse_dk($this->valueOf('Trucktype', $this->body['emnetype'])) : '';
        return $this->change_emnetype($emnetype) ?? $emnetype;
    }

    /**
     * Override parent getStandAttribute, get string value since text file returns only an export_id.
     */
    public function getStandAttribute()
    {
        $stand = $this->body['stand'];

        return $stand ? $this->get_beskrivelse_dk($this->valueOf('Optisk stand', $stand)) : '';
    }

    /**
     * get string value of Rear Tyre since text file returns only an export_id.
     */
    public function getFrontTyresAttribute()
    {
        $rear = $this->body['front_tyres'];

        return $rear ? $this->get_beskrivelse_dk($this->valueOf('Dækmontering drivhjul', $rear)) : '';
    }

    /**
     * get string value of Rear Tyre since text file returns only an export_id.
     */
    public function getRearTyresAttribute()
    {
        $rear = $this->body['rear_tyres'];

        return $rear ? $this->get_beskrivelse_dk($this->valueOf('Dækmontering styrehjul', $rear)) : '';
    }

    /**
     * Get string value of Engine Type.
     */
    public function getEngineTypeAttribute()
    {
        $engine = $this->body['engine_type'];

        return $engine != 0 ? $this->get_beskrivelse_dk($this->valueOf('Drivmiddel', $engine)) : '';
    }

    /**
     * Get string value of Masttype.
     */
    public function getMasttypeAttribute()
    {
        $masttype = $this->body['masttype'];

        return $masttype ? $this->get_beskrivelse_dk($this->valueOf('Masttype', $masttype)) : '';
    }

    /**
     * Add some tags to description.
     */
    public function getBeskrivelseAttribute()
    {
        $fields = [
            'forktype_description',
            'fork_carriage',
            'running_hours',
            'closed_height',
            'lift_height',
            'front_tyres',
            'rear_tyres',
            'engine_type',
            'capacity',
            'additional_equipment',
            'attachments',
            'free_lift',
            'battery',
            'dealer_remarks',
            'masttype',
            'engine',
            'additional_equipment_bits',
            'delivery_from',
            'tramission',
            'length',
            'width',
            'weight',
            'remarks_customer',
            'used_category',
            'mast',
            'lights',
        ];

        $description = '';
        return $this->add_to_field($fields, $description);;
    }
}
