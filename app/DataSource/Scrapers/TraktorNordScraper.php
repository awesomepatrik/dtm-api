<?php

namespace App\DataSource\Scrapers;

use App\ScrapeUrl;
use Goutte\Client as Goutte;

class TraktorNordScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;

        $crawler = $goutte->request('GET', $client->data_source_url);

        $totalItems = (integer) $crawler->filterXPath('//div[contains(@class,"margin_bottom search_results_summary")]//span')->text('');
        $totalPage = round($totalItems/12);
        if(($totalItems/12) > $totalPage){
            $totalPage = $totalPage + 1;
        }

//        $totalPage = 1;

        //pagination
        for($i = 1; $i <= $totalPage; $i++){
            $url = $client->data_source_url.'?q=&Page='.$i.'&PageSize=12&SortBy=createdate_desc';
            $crawler = $goutte->request('GET', $url);
            $this->save_url($crawler, '.field_brandmodel > a', $client);
        }
        //end pagination

        return true;
    }

    public function getDescription($crawler, $xpath)
    {
        $detaljer = $crawler->filterXpath('//' . $xpath)->each(function ($node) {

            $propertyNode = $node->filterXPath('//td[contains(@class,"header")]//span')->text('');
            $valueNode = $node->filterXPath('//td[contains(@class,"cell1")]//span')->text('');
            if (isset($propertyNode) && isset($valueNode)) {
                return $propertyNode . " - " . $valueNode;
            } else {
                return "";
            }

        });

        $details = implode("<br />", $detaljer);

        return $details;
    }

    public function getPrice($crawler, $xpath)
    {
        return str_replace('SEK','',$crawler->filterXpath('//' . $xpath)->text(''));
    }

    public function getImages($crawler, $xpath)
    {
        $src_items = $crawler->filterXPath('//'.$xpath);
        if($src_items->count() > 0){
            $images = $src_items->each(function ($img){
                return $img->attr('src') ?? $img->attr('lazy-src');

            });
        }else{

            $images = [];
            $images[] = $crawler->filterXPath('//div[contains(@class,"big-media")]//img/@src')->text('');
        }


        return $images;
    }

    public function getRefnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//'. $xpath)->text('');
        return cleanString($refnr);
    }


}
