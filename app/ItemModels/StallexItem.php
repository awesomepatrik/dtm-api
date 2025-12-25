<?php

namespace App\ItemModels;

use Illuminate\Database\Eloquent\Model;

class StallexItem extends Item
{
    /**
     * Scan for the description, get reference number (Serienummer)
     */
    public function getRefnrAttribute()
    {
        $needle = 'Serienummer:';
        $str_arr = split_by_all_tag($this->beskrivelse);

        for ($i = 0; $i < count($str_arr); ++$i) {
            $res = stripos($str_arr[$i], $needle);

            if (is_numeric($res)) {
                return trim(str_ireplace($needle, '', $str_arr[$i]));
            }
        }
        return $this->item_id;
    }

    /**
     * get price
     */
    function getPrisAttribute() {
        return $this->body['pris'] == '-' ? '' : str_replace('kr. ', '', $this->body['pris']);
    }

    /**
     * get maerke
     */
    function getMaerkeAttribute() {
        $maerke = !empty($this->body['maerke']) ? str_replace('Diverse entreprenørmateriel ', '', $this->body['maerke']) : '';
        return !empty($maerke) ? explode(' ', $maerke)[0] : '';
    }

    /**
     * get model
    */
    function getModelAttribute() {
        return !empty($this->body['maerke']) ? str_replace('Diverse entreprenørmateriel ', '', $this->body['maerke']) : '';
    }

    /**
     * set saelger navn & email
     */
    function getSaelgerAttribute()
    {
        return ['navn' => 'Piet Andersen', 'email' => 'piet@stallex.dk'];
    }
}
