<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\DataSource\Scrapers\Scraper;
use Illuminate\Support\Facades\Log;
use App\Client;

class ScraperTestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scrape:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scrape item details from Stallex AS website.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $client = Client::find(20);

        // add missing url
        $missing = [
            "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/verdelli-pdi10r/7866d7ce-dc6a-472d-ab7d-2fcdaf71bfa5.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/verachtert/1ae8f69e-732c-46ba-bc37-ae390f3a5771.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/speedypipe-sp71-1450/36e5632c-178d-408d-afa7-c8dae17a44bc.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/socomec-dms-50/373c2b49-2310-4779-a0e2-3c4ce66f70ea.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/socomec-dms-50/8c0d1932-49ea-4706-b078-ac98a2286e77.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/rammer-s56/a609f2cd-6b97-49a4-afc5-81f37b11eed2.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/rammer-g90/77921548-f0a1-4f07-a772-d74348a6a000.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/krupp-hm-90/f5c51899-612b-485f-9af4-9ee642023b10.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/krupp-hm-600/87196d2e-4423-4e82-a313-5b10afef9bf1.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/krupp-hm-42/bf7a7f58-f429-4d04-aa07-7b3e28519255.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/krupp-hm-400/b6439810-743b-4a8b-9894-f443f27beac0.html",
	        "http://maskiner.stallex.dk/stallex/entreprenor/hydraulik-hamre-sortergrabbe-smasher-sakse/krupp-hm-301/102d18ac-797a-43b1-9059-9cc8a0247d61.html",
        ];
        foreach($missing as $m)
        {
            $client->item_page_urls()->save(\App\ItemPageUrl::firstOrNew(['url' => $m]));
        }

        Scraper::process($client);
        Log::channel('dansket')->info("Successfully scraped web data from client: \"{$client->name}\".");
    }
}
