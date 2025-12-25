<?php

namespace App\DataSource\Scrapers;

use Goutte\Client as Goutte;

class AkerhustraktorScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;
        $sources = explode(',', $client->data_source_url);

        foreach ($sources  as $source){
            $crawler = $goutte->request('GET', $source);

            $this->save_url($crawler, '.result-item > a', $client);
            while(1){
                $pageUrl = $crawler->filterXPath('//a[contains(text(),"Neste")]/@href')->text('');
                if($pageUrl == '') break;
                $crawler = $goutte->request('GET', $pageUrl);
                $this->save_url($crawler, '.result-item > a', $client);
            }
        }

        return true;
    }

    public function getEmneType($crawler, $xpath)
    {
        if(str_contains($crawler->getBaseHref(),'agriculture-tractor')){
            return 'Traktor';
        }else{
            return $crawler->filterXPath('//'. $xpath)->text('');
        }
    }

    public function getBrand($crawler, $xpath)
    {
        $brand = explode(" ",$crawler->filterXpath('//'. $xpath)->text(''))[0];
        return trim($brand);
    }

    public function getModel($crawler, $xpath)
    {
        $brand = explode(" ",$crawler->filterXpath('//' . $xpath)->text(''))[0];
        $model = $crawler->filterXpath('//' . $xpath)->text('');
        $model = str_replace($brand, '',$model);
        return trim($model);
    }

    public function getPrice($crawler, $xpath)
    {
        $pris =  str_replace('-','',$crawler->filterXpath('//' . $xpath)->text(''));
        $pris = str_replace(',','',$pris);
        return $pris;
    }

    public function getImages($crawler, $xpath)
    {
        $images =  $crawler->filterXPath('//'.$xpath);
        $img = $images->each(function($node){
            $imageSrc = $node->filterXPath('//img/@src')->text('');
            $imageDataSrc = $node->filterXPath('//img/@data-src')->text('');

            $imageArray = '';
            if($imageSrc !== ''){
                $imageArray = $imageSrc;
            }else if ($imageDataSrc !== ''){
                $imageArray = $imageDataSrc;
            }
            return $imageArray;
        });

        return $img;
    }

    public function getRefnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//'. $xpath)->text('');
        return cleanString($refnr);
    }


}
