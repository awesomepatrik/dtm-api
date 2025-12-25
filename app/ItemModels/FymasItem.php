<?php

namespace App\ItemModels;

class FymasItem extends Item
{
    /**
     * Get seller's info.
     */
    public function getSaelgerAttribute()
    {
        $saelger = [
            'navn' => ($this->body['saelger'][1] ?? '').' '.($this->body['saelger'][2] ?? ''),
            'email' => $this->body['saelger'][3] ?? '',
        ];

        return $saelger ?? '';
    }

    public function getBeskrivelseAttribute()
    {
        $desc = !empty($this->body['beskrivelse']) ? $this->body['beskrivelse'].PHP_EOL : '';
        $data = [
            'Vægt i kg' => is_array($this->body['property'][10]) ? '' : $this->body['property'][10],
            'Timer' => is_array($this->body['property'][6]) ? '' : $this->body['property'][6],
        ];

        $desc = $desc.PHP_EOL;

        // return $data['Gross weight'];

        foreach ($data as $key => $val) {
            if ($val && ($val !== 'blank' || $val != '')) {
                $desc .= $key.': '.$val.PHP_EOL;
            }
        }

        $desc .= '<br />Varen sælges på http://www.fymasauctions.dk Den viste pris er startprisen på auktionen, salgsprisen kan bliver højere.<br />The item is sold at www. fymasauctions.dk The price shown is the starting price at the auction, the selling price might be higher. <br/>';
        return $desc;
    }

    public function getPrisAttribute()
    {
        return !empty($this->body['pris']) ? $this->body['pris'] : '';
    }
}
