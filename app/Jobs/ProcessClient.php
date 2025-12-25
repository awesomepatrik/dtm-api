<?php

namespace App\Jobs;

use Throwable;
use App\Client;
use App\DataSource\Processor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessClient implements ShouldQueue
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

    protected $offset;

    public function __construct(Client $client, $from, $force = true)
    {
        $this->client = $client;
        $this->from = $from;
        $this->force  = $force;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {

        // run convert if fetch is successful
        if(Processor::fetch($this->client, $this->force, $this->from))
        {
            if($this->client->template->template_type == 'converter'){
                try {
                    $filename = Processor::convert($this->client, $this->from);
                } catch (\Exception $e) {
                    Log::channel('errors')->error("[From \"{$this->from}\"] Error in converting data for client: \"{$this->client->name}\".");
                    Log::channel('errors')->error($e);
                }
            }
        }
    }

    /**
     * Handle a job failure.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function failed(Throwable $exception)
    {
        Log::channel('errors')->error("[From \"{$this->from}\"] Job Failed for client: \"{$this->client->name}\".".PHP_EOL);
        Log::channel('errors')->error($exception);
    }
}
