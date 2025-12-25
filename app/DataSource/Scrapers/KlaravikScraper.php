<?php

namespace App\DataSource\Scrapers;

use App\ScrapeUrl;
use Goutte\Client as Goutte;

class KlaravikScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;

        $crawler = $goutte->request('GET', $client->data_source_url);

        $totalPage = (integer) $crawler->filterXPath('//ul[contains(@class,"paginator")][2]//li[position() = (last()-1)]//a')->text('');

//        $totalPage = 1;
        //pagination
        for($i = 1; $i <= $totalPage; $i++){
            $url = $client->data_source_url.'/auction/all/'.$i.'/';
            $crawler = $goutte->request('GET', $url);
            $this->save_url($crawler, '.listingBox > a', $client);
        }
        //end pagination

        return true;
    }

    public function getBrand($crawler, $xpath)
    {
        $model = $crawler->filterXpath('//'. $xpath)->text('');
        $brand = count(explode(" ", $model)) > 0 ? explode(" ", $model)[0] : '';
        return $brand;
    }

    public function getModel($crawler, $xpath)
    {
        $model = $crawler->filterXpath('//'. $xpath)->text('');
        $brand = count(explode(" ", $model)) > 0 ? explode(" ", $model)[0] : '';
        $model = str_replace($brand,"", $model);

        return $model;
    }

    public function getImages($crawler, $xpath)
    {
        $dom = $crawler->filterXPath('//'. $xpath);


        $images = $dom->each(function ($node) use($crawler){
            return substr($this->client->data_source_url,0, strlen($this->client->data_source_url) -1)  . $node->filterXPath('//img/@data-fullscreen-src')->text('');
        });

        return $images;
    }

    public function getDescription($crawler, $xpath)
    {
        $details = $crawler->filterXPath('//'. $xpath)->each(function($node){
            $property = $node->filterXPath('//td[contains(@class,"productField")]')->text('');
            $value = $node->filterXPath('//td[contains(@class,"productValue")]')->text('');
            if($property != '' && $value != ''){
                return $property . ' : ' . $value;
            }
        });

        $beskrivelse = '<h2>Beskrivelse</h2> <br>'. $crawler->filterXPath('//h2[contains(text(),"Beskrivelse")]/following-sibling::*[1]//p')->html('') . '<br><br>';
        $info = '<h2>Vigtig info</h2> <br>'. $crawler->filterXPath('//h2[contains(text(),"Vigtig info")]/following-sibling::*[1]//p')->html('');
        $finalDetails = '<h2>Stamdata</h2><br>' . implode("<br />", $details) .'<br><br>' . $beskrivelse. $info;

        return $finalDetails;

    }

    public function getRefnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//'. $xpath)->text('');
        return cleanString($refnr);
    }


}
