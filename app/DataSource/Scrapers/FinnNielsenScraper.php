<?php

namespace App\DataSource\Scrapers;

use Goutte\Client as Goutte;

class FinnNielsenScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;
        $crawler = $goutte->request('GET', $client->data_source_url);
        $this->save_url($crawler, '.result-image > a', $client);

        return true;
    }

    /**
     * scrape description
     */
    public function getDescription($crawler, $xpath)
    {
        $desc = $crawler->filterXpath('//'. $xpath)->each(function ($node) {
            $header = $node->filterXPath('//td[1]')->text('');
            if ($header == "Generel tilstand (1-5), 1=dårligst - 5=bedst")
                $data = $node->filterXPath('//td[2]//input[@checked="checked"]/following-sibling::label[1]')->text('');
            else
                $data = $node->filterXPath('//td[2]')->text('');

            return $header.": ".$data;
        });
        return implode("<br />", $desc);
    }
}
