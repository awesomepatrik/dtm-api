<?php

namespace App\ItemModels;

use App\ClientItemBrand;
use App\LastbilbasenKategoriSynonyms;
use App\LastbilbasenKategoriSynonymsCategory;
use App\LastbilbasenMaerkeSynonyms;
use App\LastbilbasenMaerkeSynonymsBrand;
use App\LastbilbasenOpbygningSynonyms;
use App\LastbilbasenOpbygningSynonymsSubcategory;
use App\Notifications\BrandNotification;
use App\Notifications\CategoriesNotification;
use App\Notifications\SubCategoriesNotification;
use App\TachinesCategorySynonyms;
use Illuminate\Database\Eloquent\Model;
use App\ClientItemCategory;
use Illuminate\Support\Facades\Log;

class Item extends Model
{
    protected $guarded = [];
    protected $hidden = ['description'];
    protected $with = [];
    protected $table = 'items';


    /** ------------------------------------- R E L A T I O N S H I P S -----------------------------------------------
     *
     * An item has many category details
     */
    public function category_details()
    {
        return $this->belongsToMany('App\CategoryDetails', 'item_category_details', 'item_id', 'category_details_id')
            ->withPivot('value')
            ->withTimestamps();
    }

    /**
     * an item belongs to a client
     */
    public function client()
    {
        return $this->belongsTo('App\Client', 'client_id');
    }

    /** ------------------------------------- M O D E L   E V E N T S -----------------------------------------------
     *
     * before deleting items, delete first related category details
     */
    protected static function booted()
    {
        // on deleting items, delete also related category_details
        static::deleting(function ($item) {
            $item->category_details()->delete();
        });

        // get item category, store it in client_item_categories table
        static::created(function ($item) {
            $kategori = !empty($item->body['emnetype']) ? $item->body['emnetype'] : NULL;
            if (is_array($kategori)) {
                $kategori = implode(' ', $kategori);
            }

            $maerke = !empty($item->body['maerke']) ? $item->body['maerke'] : NULL;
            if (is_array($maerke)) {
                $maerke = implode(' ', $maerke);
            }

            $opbygning = !empty($item->body['opbygning']) ? $item->body['opbygning'] : NULL;
            if (is_array($maerke)) {
                $opbygning = implode(' ', $opbygning);
            }

            //auto mapping category and subcategory
            if ($item->client->auto_map == 1) {
                if ($kategori != null) {
                    self::map_category($kategori, $item);
                    self::map_subcategory($kategori, $item);

                    ClientItemCategory::where([
                        ['category', $kategori],
                        ['client_id', $item->client->id]
                    ])->first()->increment('count');

                }

                if ($opbygning != null) {
                    $opbygning = $kategori . ', ' . $opbygning;
                    self::map_tachines_category($opbygning, $item);
                    ClientItemCategory::where([
                        ['category', $opbygning],
                        ['client_id', $item->client->id]
                    ])->first()->increment('count');
                }

                //auto mapping maerke
                if ($maerke != null) {
                    self::map_maerke($maerke, $item);
                    ClientItemBrand::where([
                        ['brand', $maerke],
                        ['client_id', $item->client->id]
                    ])->first()->increment('count');
                }

            } else {
                if ($kategori != null) {
                    ClientItemCategory::updateOrCreate(
                        ['category' => $kategori, 'client_id' => $item->client->id],
                        ['client_id' => $item->client->id]
                    )->increment('count');
                }

                if ($maerke != null) {
                    ClientItemBrand::updateOrCreate(
                        ['brand' => $maerke, 'client_id' => $item->client->id],
                        ['client_id' => $item->client->id]
                    )->increment('count');
                }

                if ($opbygning != null) {
                    $opbygning = $kategori . ', ' . $opbygning;
                    self::map_tachines_category($opbygning, $item);
                    ClientItemCategory::where([
                        ['category', $opbygning],
                        ['client_id', $item->client->id]
                    ])->first()->increment('count');
                }
            }

        });
    }

    /**
     * ------------------------------------- C O M M O N  M E T H O D S -----------------------------------------------
     */

    static function map_category($kategori, $item)
    {
        $lastbilbasenkategorisynonym = LastbilbasenKategoriSynonyms::where('category', $kategori)->first();
        if (isset($lastbilbasenkategorisynonym)) {
            $data = [
                'client_id' => $item->client->id,
                'lastbilbasen_kategorier' => $lastbilbasenkategorisynonym->lastbilbasenkategori->kategori
            ];
        } else {
            $data = [
                'client_id' => $item->client->id,
            ];
        }

        $client_item_category = ClientItemCategory::updateOrCreate(
            ['category' => $kategori, 'client_id' => $item->client->id],
            $data
        );

        //check if synonym is already stored to database and sent kategori to channel
        if (!isset($lastbilbasenkategorisynonym) && $client_item_category->lastbilbasen_kategorier == NULL) {
            $categorysynonym = LastbilbasenKategoriSynonymsCategory::where('category', $kategori)
                ->first();

            if (!isset($categorysynonym)) {
                LastbilbasenKategoriSynonymsCategory::create([
                    "category" => $kategori,
                ]);
            }
        }
    }

    static function map_tachines_category($opbygning, $item)
    {
        $tachinescategorysynonyms = TachinesCategorySynonyms::where('category', $opbygning)->first();

        if (isset($tachinescategorysynonyms)) {
            $data = [
                'client_id' => $item->client->id,
                'tachines_category' => $tachinescategorysynonyms->tachines_category->category
            ];
        } else {
            $data = [
                'client_id' => $item->client->id,
                'tachines_category' => null
            ];
        }


        ClientItemCategory::updateOrCreate(
            ['category' => $opbygning, 'client_id' => $item->client->id],
            $data
        );

    }

    static function map_subcategory($kategori, $item)
    {
        $lastbilbasenopbygningsynonym = LastbilbasenOpbygningSynonyms::where('opbygning', $kategori)->first();
        if (isset($lastbilbasenopbygningsynonym)) {
            $data = [
                'client_id' => $item->client->id,
                'lastbilbasen_opbygning' => $lastbilbasenopbygningsynonym->lastbilbasenopbygning->opbygning
            ];
        } else {
            $data = [
                'client_id' => $item->client->id,
            ];
        }

        $client_item_category = ClientItemCategory::updateOrCreate(
            ['category' => $kategori, 'client_id' => $item->client->id],
            $data
        );

        if (!isset($lastbilbasenopbygningsynonym) && $client_item_category->lastbilbasen_opbygning == NULL) {
            $subcategorysynonym = LastbilbasenOpbygningSynonymsSubcategory::where('subcategory', $kategori)
                ->first();

            if (!isset($subcategorysynonym)) {
                LastbilbasenOpbygningSynonymsSubcategory::create([
                    "subcategory" => $kategori,
                ]);
            }
        }
    }

    static function map_maerke($maerke, $item)
    {
        $lastbilbasenmaerkesynonym = LastbilbasenMaerkeSynonyms::where('maerke', $maerke)->first();
        if (isset($lastbilbasenmaerkesynonym)) {
            $data = [
                'client_id' => $item->client->id,
                'lastbilbasen_maerke' => $lastbilbasenmaerkesynonym->lastbilbasenmaerke->maerke
            ];
        } else {
            $data = [
                'client_id' => $item->client->id,
            ];
        }

        $client_item_brand = ClientItemBrand::updateOrCreate(
            ['brand' => $maerke, 'client_id' => $item->client->id],
            $data
        );

        //check if synonym is already stored to database and sent kategori to channel
        if (!isset($lastbilbasenmaerkesynonym) && $client_item_brand->lastbilbasen_maerke == NULL) {
            $maerkesynonym = LastbilbasenMaerkeSynonymsBrand::where('brand', $maerke)
                ->first();

            if (!isset($maerkesynonym)) {
                LastbilbasenMaerkeSynonymsBrand::create([
                    "brand" => $maerke,
                ]);
            }
        }
    }

    function add_to_field($arr_data, $field)
    {
        foreach ($arr_data as $data) {
            $val = isset($this->{$data}) ? $this->{$data} : ($this->body[$data] ?? '');

            if ($val) {
                $field .= ucwords(str_replace('_', ' ', $data)) . ": " . $val . PHP_EOL;
            }
        }
        return $field;
    }

    function change_emnetype($emnetype)
    {
        $category = $this->client->item_category_mapping->where('item_id', $this->item_id)->first() ?? '';

        if ($category && $category->lastbilbasen_kategorier != '') {
            return $category->lastbilbasen_kategorier;
        } else {
            $category = $this->client->item_categories->where('category', $emnetype)->first() ?? '';
            if ($category && $category->lastbilbasen_kategorier != '') {
                return $category->lastbilbasen_kategorier;
            }
        }
    }

    function change_tachines_category($opbygning)
    {

        $category = $this->client->item_categories->where('category', $opbygning)->first() ?? '';
        if ($category && $category->tachines_category != '') {
            return $category->tachines_category;
        }

    }

    function change_opbygning($emnetype)
    {
        $category = $this->client->item_categories->where('category', $emnetype)->first() ?? '';

        if ($category && $category->lastbilbasen_opbygning != '') {
            return $category->lastbilbasen_opbygning;
        }
    }

    function change_maerke($maerke)
    {
        $brand = $this->client->item_brands->where('brand', $maerke)->first() ?? '';

        if ($brand && $brand->lastbilbasen_maerke != '') {
            return $brand->lastbilbasen_maerke;
        }
    }

    /** ------------------------------------- G E T T E R S  /  M U T A T O R S -----------------------------------------------
     * convert item body from json to array
     */
    function getBodyAttribute($value)
    {
        return json_decode($value, true);
    }

    /**
     * Get metadata
     */
    function getMetadataAttribute($value)
    {
        return json_decode(trim($value), true);
    }

    /**
     * get maerke & model as item name
     */
    function getNameAttribute()
    {
        $maerke = !is_array($this->maerke) ? ($this->maerke ?? '') : '';
        $model = !is_array($this->model) ? ($this->model ?? '') : '';

        return $maerke . ' ' . $model;
    }

    /**
     * Get emneid
     */
    function getEmneIdAttribute()
    {
        return !empty($this->item_id) ? $this->item_id : '';
    }

    /**
     * Get Emnetype (kategori/maincategory)
     */
    function getEmneTypeAttribute()
    {
        $emnetype = !empty($this->body['emnetype']) ? $this->body['emnetype'] : '';

        if (is_array($emnetype)) {
            $emnetype = implode(' ', $emnetype);
        }
        return $this->change_emnetype($emnetype) ?? $emnetype;
    }

    /**
     * Get Emnetype (kategori/maincategory)
     */
    function getTachinesCategoryAttribute()
    {
        $opbygning = !empty($this->body['opbygning']) ? $this->body['opbygning'] : '';
        $emne = !empty($this->body['emnetype']) ? $this->body['emnetype'] : '';

        if ($opbygning == '') {
            $opbygning = !empty($this->body['emne']) ? $this->body['emne'] : '';
        }else{
            $opbygning = $emne . ', '. $opbygning;
        }

        if (is_array($opbygning)) {
            $opbygning = implode(' ', $opbygning);
            $opbygning = $emne . ', '. $opbygning;
        }

        return $this->change_tachines_category($opbygning) ?? $opbygning;
    }

    function getRawEmnetypeAttribute()
    {
        return !empty($this->body['emnetype']) ? $this->body['emnetype'] : '';
    }

    /**
     * Get make
     */
    function getMaerkeAttribute()
    {
        $maerke = !empty($this->body['maerke']) && $this->body['maerke'] != '- - -' ? $this->body['maerke'] : '';
        return $this->change_maerke($maerke) ?? $maerke;
    }

    /**
     * Get model
     */
    function getModelAttribute()
    {
        return !empty($this->body['model']) ? $this->body['model'] : '';
    }

    /**
     * Get opbygning (structure/subcategory)
     */
    function getOpbygningAttribute()
    {
        $emnetype = !empty($this->body['emnetype']) ? $this->body['emnetype'] : '';
        $opbygning = !empty($this->body['opbygning']) ? $this->body['opbygning'] : '';

        return $this->change_opbygning($emnetype) ?? $opbygning;

    }

    /**
     * Get Aksel (dimension)
     */
    function getAkselAttribute()
    {
        return !empty($this->body['aksel']) ? $this->body['aksel'] : '';
    }

    /**
     * Get stand (status)
     */
    function getStandAttribute()
    {
        return (!empty($this->body['stand']) && $this->body['stand'] != 'blank') ? $this->body['stand'] : '';
    }

    /**
     * Get year
     */
    function getAargangAttribute()
    {
        return !empty($this->body['aargang']) ? $this->body['aargang'] : '';
    }

    /**
     * Get Registration date
     */
    function getRegdatoAttribute()
    {
        return !empty($this->body['regdato']) ? date('d-m-Y', strtotime(str_replace('/', '-', $this->body['regdato']))) : '';
    }

    /**
     * Get Registration number
     */
    function getRegnrAttribute()
    {
        return !empty($this->body['regnr']) ? $this->body['regnr'] : '';
    }

    /**
     * get Reference number
     */
    function getRefnrAttribute()
    {
        return !empty($this->body['refnr']) ? $this->body['refnr'] : $this->item_id;
    }

    /**
     * get price
     */
    function getPrisAttribute()
    {
        return !empty($this->body['pris']) ? str_to_number($this->body['pris']) : '';
    }

    /**
     * get published & changed date
     */
    function getDatoCreateAttribute()
    {
        return !empty($this->body['datoCreate']) ? date('d-m-Y H:i:s', strtotime($this->body['datoCreate'])) : '';
    }

    function getDatoLastEditAttribute()
    {
        return !empty($this->body['datoLastEdit']) ? date('d-m-Y H:i:s', strtotime($this->body['datoLastEdit'])) : '';
    }

    /**
     * Get Sysnet
     */
    function getSynetAttribute()
    {
        return !empty($this->body['synet']) ? $this->body['synet'] : '';
    }

    /**
     * Get Stelnr
     */
    function getStelnrAttribute()
    {
        return !empty($this->body['stelnr']) ? $this->body['stelnr'] : '';
    }

    /**
     * Get images
     */
    function getImagesAttribute()
    {
        $imgs = !empty($this->body['billeder']) ? (array)$this->body['billeder'] : [];
        natsort($imgs);

        return (array)$imgs;
    }

    function getBeskrivelseAttribute()
    {
        return !empty($this->body['beskrivelse']) ? $this->body['beskrivelse'] : '';
    }

    /**
     * Get seller info
     */
    function getSaelgerAttribute()
    {
        // $saelger = !empty($this->body['saelger']) ? $this->body['saelger'] : '';
        // return $saelger;

        $saelger = [
            'navn' => $this->body['saelger']['navn'] ?? '',
            'email' => $this->body['saelger']['email'] ?? ''
        ];

        return $saelger;
    }

    /**
     * get the item's title -- make model
     */
    function getTitleAttribute()
    {
        return !empty($this->body['title']) ? $this->body['title'] : $this->maerke . ' ' . $this->model;
    }

    /**
     * Get Categories
     */
    function getCategoriesAttribute()
    {
        $categories = !empty($this->body['categories']) ? $this->body['categories'] : '';

        return (array)$categories;
    }

    /**
     * Get weight
     */
    function getWeightAttribute()
    {
        return !empty($this->body['weight']) ? str_replace(',', '', $this->body['weight']) : '';
    }

    /**
     * Get km
     */
    function getKmAttribute()
    {
        return !empty($this->body['km']) ? str_replace(',', '', $this->body['km']) : '';
    }

    /**
     * Get km
     */
    function getNoteAttribute()
    {
        return !empty($this->body['note']) ? $this->body['note'] : '';
    }

    /**
     * Get hours
     */
    function getHoursAttribute()
    {
        return !empty($this->body['hours']) ? str_replace(',', '', $this->body['hours']) : '';
    }

    /**
     * Get hours
     */
    function getDeepLinkAttribute()
    {
        return !empty($this->body['deeplink']) ? $this->body['deeplink'] : '';
    }
}
