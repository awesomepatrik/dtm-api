<?php

namespace App\ItemModels;

class ATSItem extends Item
{
    /**
     * Get aksel.
     */
    public function getAkselAttribute()
    {
        $needle = 'Aksel konfigurasjon:';
        $str_arr = split_by_all_tag($this->description);

        for ($i = 0; $i < count($str_arr); ++$i) {
            $res = stripos($str_arr[$i], $needle);

            if (is_numeric($res)) {
                return trim(str_ireplace($needle, '', $str_arr[$i]));
            }
        }
    }

    /**
     * Get registration date.
     */
    public function getRegDatoAttribute()
    {
        $needle = 'Registrert første gang i Norge';
        $str_arr = split_by_all_tag($this->description);

        for ($i = 0; $i < count($str_arr); ++$i) {
            $res = stripos($str_arr[$i], $needle);

            if (is_numeric($res) && isset($str_arr[$i++])) {
                return date('d-m-Y', strtotime(trim($str_arr[$i++])));
            }
        }
    }

    /**
     * Scan for the description, get registration number, 2 letter & 4 digits.
     */
    public function getRegnrAttribute()
    {
        $desc = $this->description;
        $pattern = '/[a-zA-Z]{2}\d{4,5}/';

        return get_value_by_regex($desc, 'registreringsnummer', $pattern);
    }

    /**
     * Scan for the description, get reference number, 4 digit number.
     */
    public function getRefnrAttribute()
    {
        $desc = $this->description;
        $pattern = '/\d{4}/';

        return get_value_by_regex($desc, 'referansenummer', $pattern) ?? $this->item_id;
    }

    /**
     * get item category details
     */
    public function getDetaljerAttribute()
    {
        $details = $this->category_details;
        $detaljer = [];

        foreach ($details as $detail) {
            $detaljer[strtolower($detail->category->name_no)][$detail->key] = $detail->pivot->value;
        }

        return $detaljer;
    }

    /**
     * get description
     */
    public function getBeskrivelseAttribute()
    {
        // text changes
        $to_remove = json_decode($this->client->template->text_changes()->of('beskrivelse')->get()->pluck('text'));
        $to_remove = str_ireplace('{id}', $this->item_id, $to_remove);
        $desc = $this->body['beskrivelse'] ?? '';

        return str_ireplace($to_remove, '', $desc);
    }

    public function getImagesAttribute()
    {
//        $imgs = !empty($this->body['billeder']) ? (array) $this->body['billeder'] : [];
//        rsort($imgs);
//        return (array) $imgs;

        $imgs = !empty($this->body['billeder']) ? (array) $this->body['billeder'] : [];
        //sort by item no
        $items = array();
        foreach ($imgs as $key => $row)
        {
            $items[$key] = $key;
        }
        array_multisort($items, SORT_ASC, $imgs);

        //reloop for final arrangement
        $final_imgs = array();
        foreach ($imgs as $item){
            $final_imgs[] = $item;
        }

        return $final_imgs;
    }
}
