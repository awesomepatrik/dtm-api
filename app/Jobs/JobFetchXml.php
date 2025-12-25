<?php

namespace App\Jobs;

use App\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class JobFetchXml implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 3600;


    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $retryAfter = 3600;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 5;


    /**
     * The client ID to be processed
     *
     * @var int
     */
    protected $client;

    /**
     * If client's data source is to be downloaded or not. Default is TRUE.
     * @var bool
     */
    protected $force;

    /**
     * Use for logging, if the process was done by the worker or by the user
     */
    protected $from;

    /**
     * Create a new job instance.
     */
    public function __construct(Client $client, $from, $force = true)
    {
        $this->client = $client;
        $this->from = $from;
        $this->force  = $force;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //

        /* @var Converter */
        $this->client->items()->delete();

        $converter = new $this->client->template->data_source_converter($this->client);

        try {
            $converter->process();
        }
        catch (\Exception $e) {
            Log::channel('errors')->error("[From \"{$this->from}\"] Error in processing data for client: \"{$this->client->name}\".");
            Log::channel('errors')->error($e);
        }
        Log::channel('dansket')->info("[From \"{$this->from}\"] Fetched and saved data for client: \"{$this->client->name}\".");
    }

}
