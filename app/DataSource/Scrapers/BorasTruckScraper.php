<?php

namespace App\DataSource\Scrapers;

use Goutte\Client as Goutte;
use function GuzzleHttp\Psr7\str;

class BorasTruckScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;
        $crawler = $goutte->request('GET', $client->data_source_url);
        $this->save_url($crawler, '.featured-image > a', $client);

        return true;
    }

    public function getDescription($crawler, $xpath)
    {
        $desc = $crawler->filterXpath('//'. $xpath)->each(function ($node) {

            $property = "";
            $value = "";

            if(!empty($node->filterXPath('//div[contains(@class,"label")]')->text(''))){
                return $node->filterXPath('//div[contains(@class,"label")]')->text('') . ' - '. $node->filterXPath('//div[contains(@class,"value")]')->text('');
            }
            return $property." - ".$value;
        });

        return implode("<br />", $desc);
    }

    public function getRefnr($crawler, $xpath)
    {
        $refnr = $crawler->filterXpath('//'. $xpath)->text('');
        return cleanString($refnr);
    }

}
