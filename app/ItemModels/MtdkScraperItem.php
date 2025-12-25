<?php

namespace App\ItemModels;

class MtdkScraperItem extends Item
{
    function getImagesAttribute () {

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
