<?php

namespace App\DataSource\Scrapers;

use Goutte\Client as Goutte;
use function GuzzleHttp\Psr7\str;

class JorgenOlsenScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;
        $crawler = $goutte->request('GET', $client->data_source_url);
        $this->save_url($crawler, '.caritem > a', $client);

        return true;
    }

    /**
     * scrape description
     */
    public function getPrice($crawler, $xpath)
    {
        $price = $crawler->filterXpath('//'. $xpath)->text('');
        $price = str_replace("\xc2\xa0","",str_replace("Pris DKK","", $price));
        $price = str_replace(".","",$price);
        return $price;
    }

    public function getModel($crawler, $xpath)
    {
        $model = $crawler->filterXpath('//'. $xpath)->text('');
        $brand = explode("\xc2\xa0", $model)[0];
        $model = str_replace($brand,"",$model);
        $model = str_replace("\xc2\xa0","", $model);

        return $model;
    }

    public function getDescription($crawler, $xpath)
    {
        $udstyr = '<h2>Udstyr</h2> <br/>'. $crawler->filterXpath('//p[contains(@id,"udstyr")]')->html(''). '<br/><br/>';

        $desc = $crawler->filterXpath('//'. $xpath)->each(function ($node) {
            $property = "";
            $value = "";
            if(!empty($node->filterXPath('//div[contains(@class,"rightspec")]')->text())){
                $property = $node->filterXPath('//div[contains(@class,"leftspec")]')->text();
                $value = $node->filterXPath('//div[contains(@class,"rightspec")]')->text();
            }
            return $property." ".$value;
        });
        $specs = '<h2>Specifikationer</h2> <br/>'. implode("<br />", $desc);
        return $udstyr . $specs;
    }

    public function getImages($crawler, $xpath)
    {
        $src_items = $crawler->filterXpath('//'. $xpath)->each(function($link) {
            return array(
                "item_no" => $link->attr('data-slide-index'),
                "href" => $link->attr('href')
            );
        });

        return $src_items;

    }

    public function getRefnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//'. $xpath)->text('');
        return cleanString($refnr);
    }
}
