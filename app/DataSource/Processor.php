<?php

namespace App\DataSource;

use App\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class Processor
{
    /**
     * download client's data source
     * process dowloaded data
     */
    public static function fetch(Client $client, $force = true, $from)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        /* @var Converter */


        $converter = new $client->template->data_source_converter($client);
        /**
         * execute only if the client's template uses the converter class
         * do not process the client if exception is thrown
         * */
        if ($client->template->template_type == 'converter') {
            try {
                $converter->download($force);
            } catch (\Exception $e) {
                Log::channel('errors')->error("[From \"{$from}\"] Error in downloading datasource for client: \"{$client->name}\".");
                Log::channel('errors')->error($e);
                return false;
            }
        }

        // do not proceed to the next process if exception is thrown
        try {
            $converter->process();
        } catch (\Exception $e) {
            Log::channel('errors')->error("[From \"{$from}\"] Error in processing data for client: \"{$client->name}\".");
            Log::channel('errors')->error($e);
            return false;
        }
        Log::channel('dansket')->info("[From \"{$from}\"] Fetched and saved data for client: \"{$client->name}\".");
        return true;
    }

    /**
     * convert saved items to xml
     */
    public static function convert(Client $client, $from)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        ini_set('display_errors', 1);

        $filename = $client->slug . '.xml';


        $items = $client->template()->exists() ? new $client->template->itemtype() : new Item();
        $items = $items->where('client_id', $client->id)->get();


        try {
            // do not convert if client has no items
            if (!$items->isEmpty()) {
                try {
                    $xml = view('templates.xml_template', compact('items'))->render();
                    $xml = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_COMPACT | LIBXML_PARSEHUGE);
                    Storage::disk('converted_data')->put($filename, $xml->asXML());
                    Log::channel('dansket')->info("[From \"{$from}\"] Generated xml for client: \"{$client->name}\" : \"{$filename}\"." . PHP_EOL);

                    return $filename;
                } catch (\Exception $e) {
                    Log::channel('errors')->error("[From \"{$from}\"] Error in converting data for client: " . $client->name);
                    Log::channel('errors')->error($e);
                }

            } else {
                Log::channel('dansket')->warning("[From \"{$from}\"] No items to convert for client: \"{$client->name}\"");
                return false;
            }
        } catch (\Exception $e) {
            Log::channel('errors')->error("[From \"{$from}\"] Error in converting data for client: " . $client->name);
            Log::channel('errors')->error($e);
            return false;
        }
    }


}
