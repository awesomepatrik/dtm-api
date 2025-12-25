<?php

namespace App\ItemModels;

class FymasScraperItem extends Item
{
    function getImagesAttribute () {

        $imgs = !empty($this->body['billeder']) ? (array) $this->body['billeder'] : [];
        //sort by item no
        $items = array();
        foreach ($imgs as $key => $row)
        {
            $items[$key] = $row['item_no'];
        }
        array_multisort($items, SORT_ASC, $imgs);

        //reloop for final arrangement
        $final_imgs = array();
        foreach ($imgs as $item){
            $final_imgs[] = $item['href'];
        }

        return $final_imgs;
    }

    function getModelAttribute()
    {
        $model = !empty($this->body['model'])? $this->body['model'] : '';
        $note = !empty($this->body['note'])? $this->body['note'] : '';

        return $model.$note;
    }

    function getNoteAttribute()
    {
        return '';
    }
}
