<?php

namespace App\ItemModels;

class TraktorNordScraperItem extends Item
{
    function getMaerkeAttribute()
    {
        $model = !empty($this->body['model'])? $this->body['model'] : '';
        $brand = $this->checkBrand($model);
        return $brand;
    }

    function getModelAttribute()
    {
        $model = !empty($this->body['model'])? $this->body['model'] : '';
        $brand = $this->checkBrand($model);
        $model = str_replace($brand,"", strtoupper($model) );

        return $model;
    }


    private function checkBrand($model){

        $brands =  array(
            "CASE IH",
            "NEW HOLLAND",
            "JOHN DEERE",
        );

        $result = explode(" ",$model)[0];
        foreach ($brands as $item){
            if(str_contains(strtoupper($model), $item)){
                return $item;
            }
        }
        return $result;
    }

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
