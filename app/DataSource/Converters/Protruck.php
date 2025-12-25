<?php

namespace App\DataSource\Converters;

use App\ItemModels\Item;
use Illuminate\Support\Facades\Storage;

class Protruck extends BaseConverter
{
    public function process(?string $path = null)
    {
        $client = $this->client;
        parent::process();

        $file = $client->slug;
        $headings_en = $client->template->headings->pluck('name')->toArray();

        // get images from local storage, sort using natural order
        // not all text-type data source has images stored on our server
        $imageFiles = Storage::disk('public')->files('images/protruck');
        natsort($imageFiles);

        $filestr = Storage::disk('raw_data')->get($file);
        $items = explode(PHP_EOL, trim($filestr));

        // delete all items & categories
        $client->items()->delete();

        foreach($items as $item)
        {
            $item = explode("|", $item);

            $c = array_combine($headings_en, $item);
            $c = collect($c);

            // get corresponding image from local storage
            $search_id = 'UTS'.str_pad($c['id'], 6, '0', STR_PAD_LEFT);
            $images = array_filter($imageFiles, function($v) use ($search_id) {
                return preg_match("/\b$search_id\b/", $v);
            });

            $imgs = [];
            foreach($images as $image) {
                $imgs[] = config('app.url').Storage::url($image);
            }

            $c["billeder"] = $imgs;

            $item = new $client->template->itemtype ?? new Item();

            $item->item_id = $c['id'];
            $item->body = json_encode($c, JSON_NUMERIC_CHECK);
            $client->items()->save($item);
        }
    }
}
