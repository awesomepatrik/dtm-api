<?php

namespace App\DataSource\Scrapers;

use App\ScrapeUrl;
use Goutte\Client as Goutte;
use GuzzleHttp\Client as GuzzleHttpClient;
use GuzzleHttp\Exception\GuzzleException;

class PlusTechScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        try{
            $guzzleClient = new GuzzleHttpClient([
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $response = $guzzleClient->request('GET', $client->data_source_url);
            $result = json_decode($response->getBody()->getContents());
            $totalItems = 0;
            foreach ($result->facets[0]->items as $item){
                $totalItems = $totalItems + $item->count;
            }

            $totalPage = round($totalItems/32);
            if(($totalItems/32) > $totalPage){
                $totalPage = $totalPage + 1;
            }
//            $totalPage = 1;
            for($i = 1; $i <= $totalPage; $i++){
                $guzzleClient = new GuzzleHttpClient([
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ]
                ]);

                $response = $guzzleClient->request('GET', 'https://plustech.com/en/api/navigation/product?page='. $i);
                $items = json_decode($response->getBody()->getContents());
                foreach($items->items as $item){
                    $client->item_page_urls()->save(ScrapeUrl::firstOrNew(['url' => 'https://plustech.com/en/node/'.$item->id ]));
                }
            }

            return true;
        }catch (GuzzleException $exception){
            return false;
        }

    }

    public function getModel($crawler, $xpath)
    {
        $model = $crawler->filterXPath('//'.$xpath)->text('');
        $brand = $crawler->filterXPath('//div[contains(@class,"field")]//div[contains(text(),"Brand")]/following-sibling::*[1]')->text('');

        $model = str_replace($brand,"", $model);
        return trim($model);
    }

    public function getPrice($crawler, $xpath)
    {
        return str_replace('€','', $crawler->filterXPath('//'. $xpath)->text(''));
    }

    public function getImages($crawler, $xpath)
    {
        $images = $crawler->filterXPath('//'.$xpath)->each(function($node){
            return 'https://plustech.com/en'. $node->filterXPath('//img/@src')->text('');
        });

        return $images;
    }

    public function getDescription($crawler, $xpath)
    {
        $detaljer = $crawler->filterXpath('//' . $xpath)->each(function ($node) {

            $propertyNode = $node->filterXPath('//div[contains(@class,"field--label")]')->text('');
            $valueNode = $node->filterXPath('//div[contains(@class,"field--item")]')->text('');
            if (isset($propertyNode) && isset($valueNode)) {
                return $propertyNode . " - " . $valueNode;
            } else {
                return "";
            }

        });

        $description = $crawler->filterXPath('//div[contains(@class,"field--type-text-with-summary")]')->html('');
        $details = '<h2>Information </h2><br><br>' . implode("<br />", $detaljer) . '<h2>Description </h2><br><br>' . $description;

        return $details;
    }

    public function getRefnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//'. $xpath)->text('');
        return cleanString($refnr);
    }


}
