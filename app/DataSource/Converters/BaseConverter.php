<?php

namespace App\DataSource\Converters;

use App\ClientItemBrand;
use App\ClientItemCategory;
use App\DataSource\Converter;
use App\Exports\MultipleMappingClientExport;
use App\LastbilbasenKategoriSynonymsCategory;
use App\LastbilbasenMaerkeSynonymsBrand;
use App\LastbilbasenOpbygningSynonymsSubcategory;
use App\Notifications\CategoriesNotification;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client as GuzzleHttpClient;
use App\Client;
use Maatwebsite\Excel\Facades\Excel;

class BaseConverter implements Converter
{
    protected $client = null;

    /**
     * instantiate the client object to convert
     */
    public function __construct(Client $client) {
        $this->client = $client;
    }

    /**
     * download the client's data source
     */
    public function download(bool $force = true)
    {
        $client = $this->client;

        $file = $client->slug;
        if (!Storage::disk('raw_data')->exists($file) || $force) {
            $url = urldecode(trim($client->data_source_url));

            Storage::disk('raw_data')->delete($file);

            $opts = [
                "http" => [
                    "method" => "GET",
                    "header" => "Accept-language: en\r\n" .
                        'User-Agent: '.$this->getUserAgent()."\r\n"
                ]
            ];

            $context = stream_context_create($opts);
            Storage::disk('raw_data')->put($file,file_get_contents($url,false,$context));

//            $guzzle = new GuzzleHttpClient();
//            $resource = fopen(Storage::disk('raw_data')->path($file), 'w');
//            $stream = \GuzzleHttp\Psr7\Utils::streamFor($resource);
//
//            $guzzle->get($url,
//                [
//                    'sink' => $stream, 'timeout' => 0,
//                    'headers' => [
//                        'User-Agent' => $this->getUserAgent(),
//                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8',
//                        'Accept-Encoding' =>'gzip, deflate',
//                        'Accept-Language'=>'en-GB,en-US;q=0.9,en;q=0.8',
//                        'Accept-Charset'=>'utf-8',
//                        'Dnt' => 1,
//                        'Upgrade-Insecure-Requests' => 1,
//                    ],
//                    'json'=>[]
//                ]
//            );

        }

        return $file;
    }

    /**
     * extract data from data source & save to db
     */
    public function process(string $path = null)
    {
        $this->client->items()->delete();

        // update client_item_categories, set count = 0
        $this->client->item_categories()->update(['count' => 0]);

        //reset client_item_brands, set count = 0
        $this->client->item_brands()->update(['count' => 0]);

    }

    public function send_messages(){
        $client = $this->client;
        if ($client->auto_map == 0) return;

        $categories = ClientItemCategory::where('client_id' , $client->id)->get();
        $brands = ClientItemBrand::where('client_id', $client->id)->get();

        $category_data  = array();
        $subcategory_data = array();
        $brand_data = array();

        $category_count = 1;
        $subcategory_count = 1;
        $brand_count = 1;
        foreach($categories as $item){
            $category = LastbilbasenKategoriSynonymsCategory::withoutTrashed()->where('category',$item->category)->first();

            if(isset($category)){
                $category_data[] = array(
                    'no' => $category_count,
                    'mapping' => $item->category
                );
                $category_count = $category_count +1;
            }

            $subcategory = LastbilbasenOpbygningSynonymsSubcategory::withoutTrashed()->where('subcategory',$item->category)->first();
            if(isset($subcategory)){
                $subcategory_data[] = array(
                    'no' => $subcategory_count,
                    'mapping' => $item->category
                );
                $subcategory_count = $subcategory_count +1;
            }

        }

        foreach ($brands as $item){
            $brand = LastbilbasenMaerkeSynonymsBrand::withoutTrashed()->where('brand', $item->brand)->first();

            if(isset($brand)){
                $brand_data[] = array(
                    'no' => $brand_count,
                    'mapping' => $item->brand
                );
                $brand_count = $brand_count + 1;
            }
        }

        //send to channel
        try{
            $data = array(
                'categories' => $category_data,
                'sub_categories' => $subcategory_data,
                'brands' => $brand_data
            );

            $current_date = date('Y-m-d');
            $subtracted_date = date('Ymd', strtotime('-1 day', strtotime($current_date)));
            $filepath = storage_path('app/public/excel/exports/'.$client->name.'_'.$subtracted_date.'.xlsx');

            if(File::exists($filepath)){
                File::delete($filepath);
            }
            Excel::store(new MultipleMappingClientExport($data) ,'public/excel/exports/'.$client->name.'_'.date('Ymd').'.xlsx');

            $category = new LastbilbasenKategoriSynonymsCategory();
            $category->notify(new CategoriesNotification("",$client->name,$data));

        }catch (\Exception $e){
            Log::channel('errors')->error("Error in sending to channel");
            Log::channel('errors')->error($e);
        }

    }

    private function getUserAgent()
    {
        $userAgents = array(
            "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (Windows NT 10.0) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (Macintosh; Intel Mac OS X 11_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.106 Safari/537.36",
            "Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/91.0.4472.80 Mobile/15E148 Safari/604.1",
            "Mozilla/5.0 (iPad; CPU OS 14_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/91.0.4472.80 Mobile/15E148 Safari/604.1",
            "Mozilla/5.0 (iPod; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/91.0.4472.80 Mobile/15E148 Safari/604.1",
            "Mozilla/5.0 (Linux; Android 10) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36",
            "Mozilla/5.0 (Linux; Android 10; SM-A205U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36",
            "Mozilla/5.0 (Linux; Android 10; SM-A102U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36",
            "Mozilla/5.0 (Linux; Android 10; SM-G960U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36",
            "Mozilla/5.0 (Linux; Android 10; SM-N960U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36"

        );
        $key = array_rand($userAgents, 1);
        return $userAgents[$key];
    }
}
