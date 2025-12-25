<?php

namespace App\Console\Commands;

use App\Client;
use App\Jobs\JobDownloadXml;
use App\Jobs\JobFetchXml;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class FetchAndDownload extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'downloadandfetch:xml
                                {id : The ID of the client.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Download And Fetch';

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
     * @return int
     */
    public function handle()
    {
        if($client = Client::find($this->argument('id'))){

            JobDownloadXml::withChain([
                new JobFetchXml($client,'Queue worker')
            ])->dispatch($client,'Queue worker');

            Log::channel('dansket')->info("Queued \"{$client->name}\" for processing.".PHP_EOL);
        }



    }
}
