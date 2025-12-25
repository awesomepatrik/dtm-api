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

class updateXml implements ShouldQueue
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
        // back-up old file
        if(Storage::exists($this->storage_loc)) {
            // back-up old file
            Storage::move($this->storage_loc, $this->storage_loc.'.old');
            // Delete Old file first before getting new one
            Storage::delete($this->storage_loc);
        }

        $this->xml->parse_status = 'updating';
        $this->xml->save();

        // get file from URL
        $client = new Client();
        // save file to storage
        $response = $client->request('GET', $this->xml->url, ['sink' => $this->xml->path]);

        SanitizeXml::dispatch($this->xml);

        // Update Meta Data
        $this->xml->size = $this->formatSizeUnits(Storage::size($this->storage_loc));
        $this->xml->parse_status = 'pending';
        $this->xml->save();

        Storage::delete($this->storage_loc.'.old');
    }

    public function failed()
    {
        // delete somewhat new file if exist
        Storage::delete($this->storage_loc);

        // restore backup if exist 
        if(Storage::exists($this->storage_loc.'.old')){
            Storage::move($this->storage_loc.'.old', $this->storage_loc);
        }
        
        // record File size if exist
        if(Storage::exists($this->storage_loc)){
            $this->xml->size = $this->formatSizeUnits(Storage::size($this->storage_loc));
        } else {
            $this->xml->size = 'Error';
        }
        $this->xml->parse_status = 'Error while updating file';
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

    /**
     * str_replace_with_sed($search, $replace, $file_in, $file_out=null)
     * 
     * Search for the fixed string `$search` inside the file `$file_in`
     * and replace it with `$replace`. The replace occurs in-place unless
     * `$file_out` is defined: in that case the resulting file is written
     * into `$file_out`
     *
     * Return: sed return status (0 means success, any other integer failure)
     */
    function str_replace_with_sed($search, $replace, $file_in, $file_out=null)
    {
        $cmd_opts = '';
        if (! $file_out) 
        {
            // replace inline in $file_in
            $cmd_opts .= ' -i';
        }

        // We will use Basic Regular Expressions (BRE). This means that in the 
        // search pattern we must escape
        // $.*[\]^
        //
        // The replacement string must have these characters escaped
        // \ & 
        //
        // In both cases we must escape the separator character too ( usually / )
        // 
        // Since we run the command trough the shell we We must escape the string
        // too (yai!). We're delimiting the string with single quotes (') and we'll
        // escape them with '\'' (close string, write a single quote, reopen string)    

        // Replace all the backslashes as first thing. If we do it in the following
        // batch replace we would end up with bogus results
        $search_pattern = str_replace('\\', '\\\\', $search);

        $search_pattern = str_replace(array('$', '.', '*', '[', ']', '^'),
                                    array('\\$', '\\.', '\\*', '\\[', '\\]', '\\^'),
                                    $search_pattern);

        $replace_string = str_replace(array('\\', '&'),
                                    array('\\\\', '\\&'),
                                    $replace);

        $output_suffix = $file_out ? " > '$file_out' " : '';
        $cmd = sprintf("sed ".$cmd_opts." -e 's/%s/%s/g' \"%s\" ".$output_suffix,
                        str_replace('/','\\/', # escape the regexp separator
                        str_replace("'", "'\''", $search_pattern) // sh string escape
                        ),
                        str_replace('/','\\/', # escape the regexp separator
                        str_replace("'", "'\''", $replace_string) // sh string escape
                        ),
                        $file_in
                    );

        passthru($cmd, $status);

        return $status;
    }
}
