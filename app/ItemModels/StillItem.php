<?php

namespace App\ItemModels;

use Illuminate\Support\Facades\Storage;

class StillItem extends Item
{
    public function getImagesAttribute()
    {
        $imgs = [];

        // images are in PICTURE(1-10)
        for ($i = 1; $i <= 10; ++$i) {
            if ($this->body['PICTURE'.$i]) {
                $imgs[] = Storage::disk('public')->url('images/'.$this->client->slug.'/'.$this->body['PICTURE'.$i]);
            }
        }

        return $imgs;
    }

    public function getBeskrivelseAttribute()
    {
        $fields = ['ACCESSORIES', 'COMMENTS', 'ENGINEMANUFACTURE', 'ENGINEPOWER', 'TRANSMISSION', 'TRANSMISSION_CODE', 'TYPEOFFUEL'];
        $description = '';
        foreach ($fields as $f) {
            if ($this->body[$f]) {
                $description = $description."<p>{$this->body[$f]}</p>";
            }
        }

        return $description;
    }
}
