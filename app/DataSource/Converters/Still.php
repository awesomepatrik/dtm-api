<?php

namespace App\DataSource\Converters;

use ZipArchive;
use Illuminate\Support\Facades\Storage;

class Still extends BaseConverter
{
    public function download(bool $force = true)
    {
        $client = $this->client;
        $file = $client->slug;
        if (!Storage::disk('raw_data')->exists($file) || $force) {

            parent::download($force);

            $path = "images/{$client->slug}";
            Storage::disk('public')->makeDirectory($path);
            $zip = new ZipArchive();
            $res = $zip->open(Storage::disk('raw_data')->path($file));
            if ($res === true)
            {
                $zip->extractTo(Storage::disk('public')->path($path));
                $zip->close();
            }
        }

        return $file;
    }

    public function process($path = null)
    {
        $client = $this->client;
        $file = "images/{$client->slug}/item.csv";
        if (Storage::disk('public')->exists($file))
        {
            $file = Storage::disk('public')->path($file);
            $converter = new Csv($client);
            $converter->process($file);
        }
    }
}
