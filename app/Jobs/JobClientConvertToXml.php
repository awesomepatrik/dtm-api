<?php

namespace App\Jobs;

use App\Client;
use App\DataSource\Processor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class JobClientConvertToXml implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 0;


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
    public $tries = 1;

    /**
     * The client ID to be processed
     *
     * @var int
     */
    protected $client;


    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        //convert to xml
        try {
            $filename = Processor::convert($this->client, 'Queue Worker');
        } catch (\Exception $e) {
            Log::channel('errors')->error("[From \"Queue Worker\"] Error in converting data for client: \"{$this->client->name}\".");
            Log::channel('errors')->error($e);
        }
        //conversion
    }
}
