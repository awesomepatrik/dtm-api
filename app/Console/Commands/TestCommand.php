<?php

namespace App\Console\Commands;

use App\Client;
use App\DataSource\Processor;
use App\Jobs\ProcessClient;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $client = Client::find(7);
        try{
//            Processor::fetch($client,true, 'Queue Worker');

            ProcessClient::dispatch($client,'Queue worker');
            Log::channel('dansket')->info("[From Queue worker] Fetched and saved data for \"{$client->name}\".");
        } catch (\Exception $e) {
            Log::channel('errors')->error('[From Queue worker] Error in fetching data for client: '.$client->name);
            Log::channel('errors')->error($e);
            return false;
        }

        try {
            $filename = Processor::convert($client,'Queue worker');
            Log::channel('dansket')->info("[From Queue worker] Generated xml for \"{$client->name}\": ".$filename.PHP_EOL);
        } catch (\Exception $e) {
            Log::channel('errors')->error('[From Queue worker] Error in converting data for client: '.$client->name);
            Log::channel('errors')->error($e);
        }
    }
}
