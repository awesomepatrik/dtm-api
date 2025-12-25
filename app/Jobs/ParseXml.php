<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\xml;
use Storage;

class ParseXml implements ShouldQueue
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
        // get the xml file
        // convert xml to json
        $xml = simplexml_load_file($this->xml->path);
        $json = json_encode($xml);
        // save json to storage -> /json
        $name = explode('.', $this->xml->name);
        Storage::put("public/json/{$name[0]}.json", $json);
        // convert json to formated xml
        // save xml to storage -> /formated
        Storage::put("public/formated/{$name[0]}.xml", $this->formatJsonToXml($json));

        // update the xml model meta data
        $this->xml->formatted_path = storage_path("app/public/formated/{$name[0]}.xml");
        $this->xml->json_path = storage_path("app/public/json/{$name[0]}.json");
        $this->xml->parse_status = 'finished';
        $this->xml->save();
    }

    public function failed()
    {
        // update parsing status
        $this->xml->parse_status = 'Parsing Failed';
        $this->xml->save();
    }

    public function formatJsonToXml($json)
    {
        // Decode JSon
        $j = json_decode($json);
        // loop throu each data
        $items = [];
        foreach ($j->AdvertData as $key => $value) {
            // Pictures
            $item['images'] = [];
            foreach ($value->Pictures->AdvertPictureData as $key2 => $pics) {
                array_push($item['images'], [
                    'url' => $pics->Url ?? ""
                ]);
            }
            // category
            $item['category'] = $value->SubCategory ?? "";

            // description
            $da = $value->Descriptions->AdvertDescriptionData->Description;
            $item['description'] = [
                'da' => is_string($da) ? $da : false,
                'dk' => false,
                'uk' => false,
                'de' => false,
                'se' => false,
            ];

            array_push($items, [
                'id' => $value->ADID,
                'maincategory' => $value->MainCategory,
                'make' => is_string($value->Brand) ? $value->Brand : "",
                'model' => $value->Model,
                'aksel' => '',
                'year' => $value->Year,
                'regdate' => '',
                'regnr' => '',
                'refnr' => is_string($value->Refno) ? $value->Refno : "",
                'price' => $value->Price,
                'created' => $value->DateCreate,
                'updated' => $value->DateUpdated,
                'saelger' => [
                    'name' => $value->ContactPerson,
                    'address' => $value->UserLocationAddress
                ],
                'category' => $item['category'],
                'images' => $item['images'],
                'beskrivelse' => $item['description'], // description
            ]);
        }
        // generate xml
        return view('templates/xml_template_array')->with('items', $items)->render();
    }
}
