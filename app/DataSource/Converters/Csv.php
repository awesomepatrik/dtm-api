<?php

namespace App\DataSource\Converters;

use App\ItemModels\Item;
use Illuminate\Support\Facades\Storage;

class Csv extends BaseConverter
{
    public function process($path = null)
    {
        $client = $this->client;
        parent::process();

        $file = $client->slug;
        if (Storage::disk('raw_data')->exists($file))
        {
            $template = $client->template;
            $mapped_keys = $template->mapped_tags->toArray();

            $file = Storage::disk('raw_data')->path($file);
            if (($handle = fopen($path ?? $file, 'r')) !== false) {
                // get the main heading of the csv file
                $heading = fgetcsv($handle, filesize($file), ';');
                while (($data = fgetcsv($handle, filesize($file), ';')) !== false) {
                    $item = array_combine($heading, $data);
                    // map keys using xml_tags_mapping
                    if ($template->allow_xml_tag_mapping) {
                        $item = $this->mapKeys($mapped_keys, $item, $template->delete_replaced_tags);
                    }
                    // save item to DB as json
                    $item = new Item([
                                    'item_id'   => $item['emneid'],
                                    'body'      => json_encode($item),
                                ]);
                    $client->items()->save($item);
                }
                fclose($handle);
            }
        }
    }

    /**
     * Map CSV heading to target XML tags.
     */
    private function mapKeys($keys, $item, $delete_keys)
    {
        foreach ($keys as $k => $key) {
            if ($key) {
                $item[$k] = $item[$key];
            }

            if ($delete_keys) {
                unset($item[$key]);
            }
        }

        return $item;
    }
}
