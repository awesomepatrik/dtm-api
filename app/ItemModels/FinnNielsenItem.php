<?php

namespace App\ItemModels;

class FinnNielsenItem extends Item
{
    function getImagesAttribute () {

        $imgs = !empty($this->body['billeder']) ? (array) $this->body['billeder'] : [];
        foreach($imgs as &$img)
        {
            $img = str_replace("image/product/small", "imagetilewm/product", $img);
        }
        natsort($imgs);

        return (array) $imgs;
    }

    function getMaerkeAttribute() {
        $model = $this->body['model'] ?? '';

        return !empty($model) ? explode(' ', $model)[0] : '';
    }

    function getRegdatoAttribute () {
        return !empty($this->body['regdato']) ? $this->body['regdato'] : '';
    }
}
