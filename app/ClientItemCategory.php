<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClientItemCategory extends Model
{
    protected $guarded = [];

    /**----------------------------------------------------------------------------------------------------------------------------------
     * Model logging events
     * ----------------------------------------------------------------------------------------------------------------------------------
     * get Route for SHOW resource
     */
    function getShowRoute()
    {
        return route('clients.show', $this->client->slug)."#categories";
    }
    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model functions & relationships
     * ----------------------------------------------------------------------------------------------------------------------------------
     * Each client_item_category belongs to a client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function lastbilbasenkategori(){
        return $this->belongsTo(LastbilbasenKategori::class,'lastbilbasen_kategorier','kategori');
    }

    public function lastbilbasenopbygning(){
        return $this->belongsTo(LastbilbasenOpbygning::class,'lastbilbasen_opbygning','opbygning');
    }

    public function lastbilbasenkategorysynonynmscategory(){
        return $this->belongsto(LastbilbasenKategoriSynonymsCategory::class,'category','category');
    }

    public function lastbilbasenopbygningnonynmssubcategory(){
        return $this->belongsto(LastbilbasenOpbygningSynonymsSubcategory::class,'category','subcategory');
    }

    public function tachinescategories(){
        return $this->belongsto(TachinesCategories::class,'tachines_category','category')->withTrashed();
    }
}
