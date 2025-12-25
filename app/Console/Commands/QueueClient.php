<?php

namespace App\Console\Commands;

use App\Client;
use App\DataSource\Processor;
use App\Jobs\JobClientConvertToXml;
use App\Jobs\ProcessClient;
use App\ScrapeUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class QueueClient extends Command
{
    // use PrependsOutput, PrependsTimestamp;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:client
                                {id : The ID of the client.}
                                {--force=1 : Whether to force download the data source or not.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Queue client for conversion.';

    /**
     * Create a new command instance.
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

        if ($client = Client::find($this->argument('id'))) {

            if ($client->template->template_type == 'converter') {
                if ($this->option('force'))
                    ProcessClient::dispatch($client, 'Queue worker');
                else
                    ProcessClient::dispatch($client, 'Queue worker', false);

                Log::channel('dansket')->info("Queued \"{$client->name}\" for processing." . PHP_EOL);
            } else {

                //scraper
                resetClientData($client);

                if (!$client->item_page_urls()->exists()) {
                    //scrape url pages
                    $converter = new $client->template->data_source_converter($client,null);
                    $converter->scrapeUrls();
                }

                //scraped URLS
                $scrapeUrls = $client->item_page_urls->toArray();

                //fetch and save then process
                $jobs = [];
                if (count($scrapeUrls) > 0) {

                    foreach (array_chunk($scrapeUrls, 100) as $key => $chunkItem) {
                        $jobs[] = new ProcessClient($client, 'Queue worker', true);
                    }
                    Log::channel('dansket')->info("Queued \"{$client->name}\" for processing." . PHP_EOL);
                    //end process

                    $jobs[] = new JobClientConvertToXml($client);
                    Bus::dispatchChain($jobs);
                }

            }
        }
    }
}
