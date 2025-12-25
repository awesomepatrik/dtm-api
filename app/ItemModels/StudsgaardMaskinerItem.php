<?php

namespace App\ItemModels;

class StudsgaardMaskinerItem extends Item
{
    public function getBeskrivelseAttribute()
    {
        $desc = !empty($this->body['beskrivelse']) ? $this->body['beskrivelse'] : '';
        $fields = !empty($this->body['Fields']['AdvertFieldData']) ? $this->body['Fields']['AdvertFieldData'] : '';
        $desc = $desc.PHP_EOL;

        if ($fields) {
            foreach ($fields as $field) {
                if (!empty($field['Name'])) {
                    $desc .= ($field['Name'] ?? '').': '.($field['Value'] ?? '').PHP_EOL;
                }
            }
        }

        return $desc;
    }
}
