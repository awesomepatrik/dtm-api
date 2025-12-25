<?php

namespace App\DataSource\Scrapers;

use Goutte\Client as Goutte;
use function GuzzleHttp\Psr7\str;

class MtdkAsScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;
        $crawler = $goutte->request('GET', $client->data_source_url);
        $this->save_url($crawler, '.field_image > a', $client);

        $crawler->filter('div.pager_pages > a')->each(function ($cat_link) use ($goutte, $client)
        {
            $link = $cat_link->link()->getUri();
            $page = $goutte->request('GET', $link);
            $this->save_url($page, '.field_image > a', $client);
        });

        return true;
    }

    public function getPrice($crawler, $xpath)
    {
        $price = $crawler->filterXpath('//'. $xpath)->text('');
        $price = str_replace("Ring for pris","",$price);
        $price = str_replace(".","",$price);
        return $price;
    }

    public function getBrand($crawler, $xpath)
    {
        $brand =  explode(' ', $crawler->filterXpath('//'. $xpath)->text(''))[0];
        return $brand;

    }

    public function getModel($crawler, $xpath)
    {
        $brand =  explode(' ', $crawler->filterXpath('//'. $xpath)->text(''))[0];
        $model = $crawler->filterXpath('//'. $xpath)->text('');

        $finalModel = trim(str_replace($brand,"", $model));
        return $finalModel;
    }

    public function getDescription($crawler, $xpath){
        $totalCount = count($crawler->filterXpath('//'. $xpath));


        $detaljer = $crawler->filterXpath('//'. $xpath)->each(function ($node,$index) use($totalCount){

            if( $index !== ($totalCount-2)){
                if(!empty($node->filterXPath('//td[contains(@class,"header")]//span')->text())){
                    $property = $node->filterXPath('//td[contains(@class,"header")]//span')->text('');
                    $value = $node->filterXPath('//td[contains(@class,"cell1")]//span')->text('');
                }
            }else{
                if(!empty($node->filterXPath('//td[contains(@class,"header")]//span')->text())){
                    $property = $node->filterXPath('//td[contains(@class,"header")]//span')->text('');
                    $value = $node->filterXPath('//td[contains(@class,"cell1")]//span')->html('');
                }
            }

            return $property." - ".$value;
        });

        return implode("<br />", $detaljer);
    }

    public function getRefnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//'. $xpath)->text('');
        return cleanString($refnr);
    }
}
