<?php

namespace App\ItemModels;

class VolvoItem extends Item {

    function getSaelgerAttribute (){
        $navn = '';
        $email = '';
        $saelger = !empty($this->body['saelger'])? $this->body['saelger'] : '';
        if(isset($saelger["@attributes"]["navn"]) && isset($saelger["@attributes"]["email"])) {
            $navn = $saelger["@attributes"]["navn"];
            $email = $saelger["@attributes"]["email"];
        }

        $item = array(
            "navn" => $navn,
            "email" => $email
        );

        return $item;
    }

    function getDetaljerAttribute() {
        $items = [];
        $detaljer = !empty($this->body['detaljer']) ?  $this->body['detaljer'] : [];

        if (!isset($detaljer["kategori"])) return false;

        foreach($detaljer["kategori"] as $item){

            if(!isset($item["detalje"])){
               continue;
            }
            $navn= "";
            if(isset($item["@attributes"]["navn"])){
                $navn = $item["@attributes"]["navn"];
            }elseif(isset( $item["@attributes"]["name"])){
                $navn = $item["@attributes"]["name"];
            }

            foreach ( $item["detalje"] as $item2){
                if (isset($item2["navn"]) && isset($item2["value"])){
                    $items[$navn] [$item2["navn"]] = $item2["value"];
                }else {
                    $items[$navn][$item2["@attributes"]["navn"]]= $item2["@attributes"]["value"];
                }
            }
        }
        return $items;
    }

    function getBeskrivelseAttribute() {

        $detaljer = !empty($this->body['detaljer']) ?  $this->body['detaljer'] : [];
        $html = '';

        if (count($detaljer) ==0) return '<br>' ;
        foreach($detaljer["kategori"] as $item){

            if(!isset($item["@attributes"])) continue;

            if(isset($item["@attributes"]["navn"])){
                $html = $html .  $item["@attributes"]["navn"] . '<br>' ;
            }elseif(isset($item["@attributes"]["name"] )){
                $html = $html .  $item["@attributes"]["name"] . '<br>' ;
            }

            if(!isset($item["detalje"])) continue;
            foreach ( $item["detalje"] as $item2){
                if (isset($item2["navn"]) && isset($item2["value"])){
                    if(trim($item2["value"]) == "" ) continue;
                    $html = $html . '   '. $item2["navn"] . ' = '. $item2["value"] . '<br>';
                }else {
                    if(trim($item2["@attributes"]["value"]) == "" ) continue;
                    $html = $html . '   ' . $item2["@attributes"]["navn"] . ' = '. $item2["@attributes"]["value"]. '<br>';
                }
            }
            $html = $html .'<br>';
        }

        return $html;
    }

    function getImagesAttribute () {
        $items = [];
        $billedes = isset($this->body['billeder']['billede']) ? $this->body['billeder']['billede'] : array();
        foreach ($billedes as $item){
            $items[] = $item['@attributes']["url"];
        }
        if(count($items) == 0)
            $items = isset($this->body['billeder']) ? $this->body['billeder'] : array();

        return $items;
    }

    function getPrisAttribute(){
        return '';
    }

}
