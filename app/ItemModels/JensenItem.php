<?php

namespace App\ItemModels;

use Illuminate\Database\Eloquent\Model;

class JensenItem extends Item
{
    /**
     * Get model.
     */
    public function getModelAttribute()
    {
        $model = !empty($this->body['model']) ? $this->body['model'] : '';
        $maerke = !empty($this->body['maerke']) &&  $this->body['maerke'] != '- - -' ? $this->body['maerke'] : '';
        $brand = $maerke != '' ? explode($maerke, $model)[0] : '';

        return trim(str_ireplace($brand, '', $model));
    }

    /**
     * Get image Urls.
     */
    public function getImagesAttribute()
    {
        $images = !empty($this->body['billeder']['billede']) ? json_decode(json_encode($this->body['billeder']['billede'])) : '';

        $imgs = [];
        if (is_array($images)) {
            foreach ($images as $image) {
                $imgs[$image->{'@attributes'}->placering] = $image->{'@attributes'}->url;
            }
        }

        return $imgs;
    }

    /**
     * Get description.
     */
    public function getBeskrivelseAttribute()
    {
        $desc = !empty($this->body['beskrivelse']) ? $this->body['beskrivelse'].PHP_EOL : '';
        $addntl_fields = ['chassis_nr', 'motor', 'kilometer', 'geartype', 'egenvaegt', 'totalvaegt'];

        return $this->add_to_field($addntl_fields, $desc);
    }

    /**
     * Get seller's info -- name & email (navn & email).
     */
    public function getSaelgerAttribute()
    {
        $saelger = !empty($this->body['saelger']) ? json_decode(json_encode($this->body['saelger'])) : '';

        if ($saelger) {
            $seller = ['navn' => $saelger->{'@attributes'}->navn, 'email' => $saelger->{'@attributes'}->email];

            return !empty($seller) ? $seller : [];
        }
    }

    /**
     * Get stelnr (frame number).
     */
    public function getStelnrAttribute()
    {
        $desc = $this->beskrivelse;

        $find = '/(stelnr|stel nr|stel.nr|stel. nr)/i';
        $pattern = '/(\d{4,6}|[a-zA-Z]{1}\d{5,6})/';

        return get_value_by_regex_strings($find, $desc, $pattern);
    }

    /**
     * Get reference number (the same with the item_id).
     */
    public function getRefnrAttribute()
    {
        return $this->item_id;
    }

    /**
     * Get make
     */
    function getMaerkeAttribute() {
        $maerke = !empty($this->body['maerke']) &&  $this->body['maerke'] != '- - -' ? $this->body['maerke'] : '';
        $model = !empty($this->body['model']) ? $this->body['model'] : '';
        return $maerke != '' ? explode(' ', $model)[0] : $maerke;
    }
}
