<?php

namespace App\DataSource\Scrapers;

use Goutte\Client as Goutte;
use function GuzzleHttp\Psr7\str;

class FymasScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;
        $crawler = $goutte->request('GET', $client->data_source_url);

        $badges = $crawler->filter('ul.list-group > li.list-group-item > a > div.menu-text > span.badge')->each(function ($badge) use ($goutte, $client) {
            return intval($badge->text());
        });
        $totalItems = array_sum($badges);
        $crawler = $goutte->request('GET', $client->data_source_url.'Home/Listings?pageSize=' . $totalItems . '&pageIndex=0');
        $this->save_url($crawler, 'div.grid-item > a', $client);

        return true;
    }

    public function getPrice($crawler, $xpath)
    {
        $price = $crawler->filterXpath('//' . $xpath)->text('');
        $price = str_replace(".", "", $price);
        return $price;
    }

    public function getRefnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//'. $xpath)->text('');
        return cleanString($refnr);
    }

    public function getRegnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//' . $xpath)->text('');
        $refnr = str_replace("(", "", $refnr);
        $refnr = str_replace(")", "", $refnr);
        return $refnr;
    }

    public function getDescription($crawler, $xpath)
    {
        $detaljer = $crawler->filterXpath('//' . $xpath)->each(function ($node) {

            $propertyNode = $node->filterXPath('//td[contains(@class,"panel-heading")]//strong');
            $valueNode = $node->filterXPath('//td[contains(@class,"td-value")]');
            if (isset($propertyNode) && isset($valueNode) &&  $node->filterXPath('//td[contains(@class,"panel-heading")]//strong')->text('') !== 'Kategorier') {
                $property = $node->filterXPath('//td[contains(@class,"panel-heading")]//strong')->text('');
                $value = $node->filterXPath('//td[contains(@class,"td-value")]')->text('');

                return $property . " - " . $value;
            } else {
                return "";
            }

        });

        $details = implode("<br />", $detaljer);
        $additionInfoDesc = '<br/>Beskrivelse<br/>' . $crawler->filterXpath('//div[contains(@class,"description")]')->text('');

        $desc = '<br/><br> Klik for at se varen her: '. $crawler->getUri()  .'<br /> <br /> Varen sælges på http://www.fymasauctions.dk Den viste pris er startprisen på auktionen, salgsprisen kan bliver højere.<br />The item is sold at www. fymasauctions.dk The price shown is the starting price at the auction, the selling price might be higher. <br/>';
        return $details . $additionInfoDesc . $desc;
    }

    public function getImages($crawler, $xpath)
    {
        $src_items = $crawler->filterXpath('//' . $xpath)->each(function ($link, $index) {
            return array(
                "item_no" => $index + 1,
                "href" => 'https://www.fymasauctions.dk/' . $link->attr('href')
            );
        });

        if (count($src_items) > 0) {
            $result = $src_items;
        } else {
            $previewImage = 'https://www.fymasauctions.dk/' . $crawler->filterXpath('//img[contains(@id,"previewimg")]/@src')->text('');
            $result = array(
                array(
                    "item_no" => 1,
                    "href" => $previewImage
                )
            );
        }

        return $result;
    }

    public function getCategories($crawler, $xpath)
    {
        $items = $crawler->filterXPath('//'.$xpath)->each(function($category){
            return $category->text('');
        });

        $result= [];
        for ($i= 1; $i <= count($items) - 1; $i++){
            $result[] = $items[$i];
        }
        return $result;
    }
}
