<?php

namespace App\DataSource\Scrapers;

use App\ClientItemBrand;
use App\ClientItemCategory;
use App\Exports\MultipleMappingClientExport;
use App\LastbilbasenKategoriSynonymsCategory;
use App\LastbilbasenMaerkeSynonymsBrand;
use App\LastbilbasenOpbygningSynonymsSubcategory;
use App\Notifications\CategoriesNotification;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpClient\HttpClient;
use Illuminate\Support\Facades\Log;
use App\DataSource\Scraper;
use App\ScrapeUrl;
use Goutte\Client as Goutte;
use App\Client;

abstract class BaseScraper implements Scraper
{
    protected $client = null;

    /**
     * instantiate the client object to convert
     */
    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    abstract function scrapeUrls();

    /**
     * default function to scrape description
     * can be overridden in the child class
     */
    public function getDescription($crawler, $xpath)
    {
        return $crawler->filterXPath('//' . $xpath)->html('');
    }

    /**
     * default function to scrape description
     * can be overridden in the child class
     */
    public function getPrice($crawler, $xpath)
    {
        $price = str_replace(',', '', $crawler->filterXPath('//' . $xpath)->text(''));
        $price = str_replace('.00', '', $price);
        return $price;
    }

    /**
     * default function to scrape description
     * can be overridden in the child class
     */
    public function getModel($crawler, $xpath)
    {
        return $crawler->filterXPath('//' . $xpath)->text('');
    }

    /**
     * default function to scrape description
     * can be overridden in the child class
     */
    public function getImages($crawler, $xpath)
    {
        return $crawler->filterXPath('//' . $xpath)->text('');
    }

    public function getBrand($crawler, $xpath)
    {
        return $crawler->filterXPath('//' . $xpath)->text('');
    }

    public function getRefnr($crawler, $xpath)
    {
        return $crawler->filterXPath('//' . $xpath)->text('');
    }

    public function getRegnr($crawler, $xpath)
    {
        return $crawler->filterXPath('//' . $xpath)->text('');
    }

    public function getCategories($crawler, $xpath)
    {
        return $crawler->filterXPath('//' . $xpath)->each(function ($category) {
            return $category->text('');
        });
    }

    public function getSaelger($crawler, $xpath)
    {
        return array(
            "navn" => $crawler->filterXpath('//' . $xpath)->text(''),
            "email" => $crawler->filterXpath('//' . $xpath . '/@value')->text('')
        );
    }

    public function getEmneType($crawler, $xpath)
    {
        return $crawler->filterXPath('//' . $xpath)->text('');
    }

    /**
     * Filter links, save to db
     */
    public function save_url($crawler, $filter_text, $custom = false)
    {
        $client = $this->client;
        $links = $crawler->filter($filter_text)->each(function ($link) use ($client) {
            $client->item_page_urls()->save(ScrapeUrl::firstOrNew(['url' => $link->link()->getUri()]));
        });
        // add delay
        sleep(2);
    }

    /**
     * Scrape needed data from each Item page link
     * scrape with using xpath from DOMCrawler
     */
    public function scrapeData($url)
    {

        $client = $this->client;
        $item = [];

//        $goutte = new Goutte(HttpClient::create(array(
//            'timeout' => 600,
//            'headers' => array(
//                'user-agent' => $this->getUserAgent(), // will be forced using 'Symfony BrowserKit' in executing
//                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
//                'Content-Type'=> 'text/html; charset=utf-8',
//                'Accept-Language' => 'en-US,en;q=0.5',
//                'Referer' => 'https://dtm-api.com',
//                'Upgrade-Insecure-Requests' => '1',
//                'Save-Data' => 'on',
//                'Pragma' => 'no-cache',
//                'Cache-Control' => 'no-cache',
//            ),
//        )));

        $goutte = new Goutte(HttpClient::create([
            'timeout' => 600,
        ]));

        $goutte->setServerParameter('User-Agent', 'Mozilla/5.0 (iPhone; CPU iPhone OS 9_1 like Mac OS X) AppleWebKit/601.1.46 (KHTML, like Gecko) Version/9.0 Mobile/13B143 Safari/601.1 (compatible; AdsBot-Google-Mobile; +http://www.google.com/mobile/adsbot.html)');
        $crawler = $goutte->request('GET', $url);

        if ($client->template()->exists() && $client->template->allow_xml_tag_mapping) {
            $xpaths = $client->template->mapped_tags->toArray();
            foreach ($xpaths as $key => $path) {

                if ($path) {
                    if ($key == 'billeder' && $crawler->filterXPath('//' . $path)) {
                        $src_items = $crawler->filterXPath('//' . $path);
                        if ($src_items->matches('img')) {
                            $item[$key] = $src_items->each(function ($img) {
                                return $img->attr('src') ?? $img->attr('lazy-src');
                            });
                        } else {
                            $item[$key] = $this->getImages($crawler, $path);
                        }
                    } elseif ($key == 'beskrivelse' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getDescription($crawler, $path);
                    elseif ($key == 'pris' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getPrice($crawler, $path);
                    elseif ($key == 'model' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getModel($crawler, $path);
                    elseif ($key == 'maerke' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getBrand($crawler, $path);
                    elseif ($key == 'refnr' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getRefnr($crawler, $path);
                    elseif ($key == 'regnr' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getRegnr($crawler, $path);
                    elseif ($key == 'categories' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getCategories($crawler, $path);
                    elseif ($key == 'saelger' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getSaelger($crawler, $path);
                    elseif ($key == 'emnetype' && $crawler->filterXPath('//' . $path))
                        $item[$key] = $this->getEmneType($crawler, $path);
                    else
                        $item[$key] = $crawler->filterXPath('//' . $path)->text('');
                }
            }
            $item['deeplink'] = $crawler->getUri();
        }

        return $item;
    }

    private function getUserAgent()
    {
        $userAgents = array(
            "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (Windows NT 10.0) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (Macintosh; Intel Mac OS X 11_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/91.0.4472.80 Mobile/15E148 Safari/604.1",
            "Mozilla/5.0 (iPad; CPU OS 14_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/91.0.4472.80 Mobile/15E148 Safari/604.1",
            "Mozilla/5.0 (iPod; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/91.0.4472.80 Mobile/15E148 Safari/604.1",
            "Mozilla/5.0 (Linux; Android 10) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36",
            "Mozilla/5.0 (Linux; Android 10; SM-A205U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36",
            "Mozilla/5.0 (Linux; Android 10; SM-A102U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36",
            "Mozilla/5.0 (Linux; Android 10; SM-G960U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36",
            "Mozilla/5.0 (Linux; Android 10; SM-N960U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36"

        );
        $key = array_rand($userAgents, 1);
        return $userAgents[$key];
    }

    /**
     * get client's web url and all page item links
     * then scrape all item details from each item page link
     */
    public function process(string $path = null)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $client = $this->client;
        $links = $client->item_page_urls->toArray();

        $offset = $client->items()->count();

        $sliceArray = array_slice($links, $offset, 100);
        foreach ($sliceArray as $key => $link) {
            if (!isset($link["url"])) continue;
            $this->saveItem($this->scrapeData($link["url"]));

            if ($key % 10 == 0) {
                sleep(2);
            }
        }
//        $this->send_messages();
    }

    /**
     * save scraped data to db
     */
    public function saveItem($node)
    {
        $client = $this->client;

        // generate emneid if not provided by the client's item details
        if (empty($node->emneid))
            $id = hash_str_to_int(($node['emnetype'] ?? '') . ($node['maerke'] ?? '') . ($node['model'] ?? '') . ($node['beskrivelse'] ?? ''));
        else
            $id = $node['emneid'];

        // to fix out of range from max signed integer value
        while ($id > 2147483647) {
            $id = $id / 10;
        }

        // save to db
        $item = new $client->template->itemtype ?? new Item;
        $item->title = ($node->maerke ?? '') . ($node->model ?? '');
        $item->item_id = $id;
        $item->body = json_encode($node, JSON_NUMERIC_CHECK);
        $client->items()->save($item);
    }

    public function send_messages()
    {
        $client = $this->client;
        if ($client->auto_map == 0) return;

        $categories = ClientItemCategory::where('client_id', $client->id)->get();
        $brands = ClientItemBrand::where('client_id', $client->id)->get();

        $category_data = array();
        $subcategory_data = array();
        $brand_data = array();

        $category_count = 1;
        $subcategory_count = 1;
        $brand_count = 1;
        foreach ($categories as $item) {
            $category = LastbilbasenKategoriSynonymsCategory::withoutTrashed()->where('category', $item->category)->first();

            if (isset($category)) {
                $category_data[] = array(
                    'no' => $category_count,
                    'mapping' => $item->category
                );
                $category_count = $category_count + 1;
            }

            $subcategory = LastbilbasenOpbygningSynonymsSubcategory::withoutTrashed()->where('subcategory', $item->category)->first();
            if (isset($subcategory)) {
                $subcategory_data[] = array(
                    'no' => $subcategory_count,
                    'mapping' => $item->category
                );
                $subcategory_count = $subcategory_count + 1;
            }

        }

        foreach ($brands as $item) {
            $brand = LastbilbasenMaerkeSynonymsBrand::withoutTrashed()->where('brand', $item->brand)->first();

            if (isset($brand)) {
                $brand_data[] = array(
                    'no' => $brand_count,
                    'mapping' => $item->brand
                );
                $brand_count = $brand_count + 1;
            }
        }

        //send to channel
        try {
            $data = array(
                'categories' => $category_data,
                'sub_categories' => $subcategory_data,
                'brands' => $brand_data
            );

            $current_date = date('Y-m-d');
            $subtracted_date = date('Ymd', strtotime('-1 day', strtotime($current_date)));
            $filepath = storage_path('app/public/excel/exports/' . $client->name . '_' . $subtracted_date . '.xlsx');

            if (File::exists($filepath)) {
                File::delete($filepath);
            }
            Excel::store(new MultipleMappingClientExport($data), 'public/excel/exports/' . $client->name . '_' . date('Ymd') . '.xlsx');

            $category = new LastbilbasenKategoriSynonymsCategory();
            $category->notify(new CategoriesNotification("", $client->name, $data));

        } catch (\Exception $e) {
            Log::channel('errors')->error("Error in sending to channel");
            Log::channel('errors')->error($e);
        }

    }
}

