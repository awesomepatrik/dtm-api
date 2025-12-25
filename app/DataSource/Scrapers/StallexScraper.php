<?php

namespace App\DataSource\Scrapers;

use Symfony\Component\HttpClient\HttpClient;
use Goutte\Client as Goutte;
use App\Client;

class StallexScraper extends BaseScraper
{
    /**
     * Get each item page link
     */
    public function scrapeUrls()
    {
        $goutte = new Goutte;

        $client = $this->client;
        $url = $client->data_source_url;
        $crawler = $goutte->request('GET', $url);

        $cat_links = $crawler->filter('.category_icon_link')->each(function ($cat_link) use ($goutte, $client)
        {
            $crawler = $goutte->request('GET', $cat_link->link()->getUri());
            $this->save_url($crawler, '.item > .cell1 > .field_image > a', $client);

            // page links in the paginator
            $page_links = $crawler->filter(".pager_below .pager_pages > a")->each(function ($link) use ($goutte, $client)
            {
                // get item page link for each page in the paginator
                $crawler = $goutte->request('GET', $link->link()->getUri());
                $this->save_url($crawler, '.item > .cell1 > .field_image > a', $client);
            });
        });
        return true;
    }

    /**
     * scrape description
     */
    public function getDescription($crawler, $xpath)
    {
        $desc = $crawler->filterXpath('//'. $xpath)->each(function ($node) {
            $header = $node->filterXPath('//td[1]')->text('');
            $data = $node->filterXPath('//td[2]')->text('');

            return $header.": ".$data;
        });
        return implode("<br />", $desc);
    }
}
