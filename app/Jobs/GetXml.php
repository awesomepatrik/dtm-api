<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use GuzzleHttp\Client;
use App\xml;
use Storage;
use Exception;

class GetXml implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $xml;
    protected $storage_loc; 

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(xml $xml)
    {
        $this->xml = $xml;
        $this->storage_loc = 'public/xml/'.$this->xml->name;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // get file from URL
        $client = new Client();
        // save file to storage
        $response = $client->request('GET', $this->xml->url, ['sink' => $this->xml->path, 'synchronous' => true]);

        // get the xml and replace all text of &Oslash; & &oslash;
        SanitizeXml::dispatch($this->xml);

        $this->xml->size = $this->formatSizeUnits(Storage::size($this->storage_loc));
        $this->xml->parse_status = 'pending';
        $this->xml->save();
    }

    public function failed(Exception $exception)
    {
        // check if file exist in the storage
        Storage::delete($this->storage_loc);
        
        // set meta data
        $this->xml->size = 'error';
        $this->xml->parse_status = 'Error while getting file';
        $this->xml->save();
    }

    public function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824)
        {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        }
        elseif ($bytes >= 1048576)
        {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        }
        elseif ($bytes >= 1024)
        {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        }
        elseif ($bytes > 1)
        {
            $bytes = $bytes . ' bytes';
        }
        elseif ($bytes == 1)
        {
            $bytes = $bytes . ' byte';
        }
        else
        {
            $bytes = '0 bytes';
        }

        return $bytes;
    }
}
