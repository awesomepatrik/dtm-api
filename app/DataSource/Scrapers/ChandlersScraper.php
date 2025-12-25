<?php

namespace App\DataSource\Scrapers;

use Goutte\Client as Goutte;

class ChandlersScraper extends BaseScraper
{
    public function scrapeUrls()
    {
        $client = $this->client;

        $goutte = new Goutte;
        $crawler = $goutte->request('GET', $client->data_source_url);
        $links = [];

        $page_num = $crawler->filter(".paginator > ul > li > a")->each(function ($link) use ($goutte, $crawler) {
            if(is_numeric($link->text())) {
                return $link->text();
            }
        });
        $page_num = array_filter($page_num);

        // emulate the form submission js code to click the paginator and open the page
        // scrape item_page_urls
        $form = $crawler->filter("#qsearch")->form();
        for($page = min($page_num); $page <= max($page_num); $page++)
        {
            $crawler = $goutte->submit($form, ['page' => $page]);
            $this->save_url($crawler, ".listingImage > a", $client);
        }

        return true;
    }
}
