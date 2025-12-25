<?php

namespace App\DataSource;

interface Scraper {

    public function scrapeUrls();

    public function scrapeData(string $url);
}
