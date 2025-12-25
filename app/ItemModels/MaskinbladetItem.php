<?php

namespace App\ItemModels;

use Illuminate\Database\Eloquent\Model;

class MaskinbladetItem extends Item
{
    /**
     * Get description with additional data.
     */
    public function getBeskrivelseAttribute()
    {
        $desc = !empty($this->body['beskrivelse']) ? $this->body['beskrivelse'] : '';
        $info = $this->body['info'];

        $data = [
            'ad_product_number' => is_array($info[3]) ? '' : $info[3],
            'hours'             => is_array($info[4]) ? '' : $info[4],
            'serial_number'     => is_array($info[5]) ? '' : $info[5],
            'hp'                => is_array($info[7]) ? '' : $info[7],
            'tyre_size'         => is_array($info[8]) ? '' : $info[8],
            'tyre_tread_pct_front' => is_array($info[9]) ? '' : $info[9],
            'tyre_tread_pct_back' => is_array($info[10]) ? '' : $info[10],
            'tyre_mounting'     => is_array($info[11]) ? '' : $info[11],
            'working_width_cm'  => is_array($info[12]) ? '' : $info[12],
            'working_width_m'   => is_array($info[13]) ? '' : $info[13],
            'no_of_cylinders'   => is_array($info[14]) ? '' : $info[14],
            'tank_volume_litres' => is_array($info[15]) ? '' : $info[15],
        ];
        $desc = $desc.PHP_EOL;

        foreach ($data as $key => $val) {
            if ($val && $val !== 'blank') {
                $desc .= ucwords(str_replace('_', ' ', $key)).': '.$val.PHP_EOL;
            }
        }

        return $desc;
    }

    /**
     * Get model whose value is an array.
     */
    public function getModelAttribute()
    {
        $model = !empty($this->body['model']) ? $this->body['model'] : '';

        if (is_array($model)) {
            $model = '';
        }

        return $model;
    }
}
