<?php

namespace App\DataSource\Scrapers;

use Goutte\Client as Goutte;

class CeptornScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;
        $goutte = new Goutte;
        $crawler = $goutte->request('GET', $client->data_source_url);
        $this->save_url($crawler, '.ellipsis', $client);

        return true;
    }
}
