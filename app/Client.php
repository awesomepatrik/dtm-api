<?php

namespace App;

use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Str;

class Client extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    protected static $logName = 'client';

    protected $appends = ['count'];

    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model logging events
     * ----------------------------------------------------------------------------------------------------------------------------------
     * get Route for SHOW resource
     */
    function getShowRoute()
    {
        return route('clients.show', $this->slug);
    }
    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model functions & relationships
     * ----------------------------------------------------------------------------------------------------------------------------------
     *
     * override key name
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
    /**
     * Each client has 1 template
     */
    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    /**
     * A client has many items
     */
    public function items()
    {
        return $this->hasMany("App\ItemModels\Item");
    }

    /**
     * return only clients with field cronjob == true
     */
    public function scopeCronjob($query)
    {
        return $query->where('cronjob', true);
    }

    /**
     * return only active clients
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * each client's data source hasMany client_item_categories
     */
    public function item_categories()
    {
        return $this->hasMany(ClientItemCategory::class, 'client_id')->orderBy('category');
    }

    /**
     * each client's data source hasMany client_item_brands
     */
    public function item_brands()
    {
        return $this->hasMany(ClientItemBrand::class, 'client_id')->where('count', '>', 0)->orderBy('brand');
    }

    /**
     * stores the list of client items that needs individual category mapping
     */
    public function item_category_mapping()
    {
        return $this->hasMany(ClientItemCategoryMapping::class, 'client_id');
    }

    /**
     * Client's item page URLs for web scraper (to replace the manual data entry)
     * For clients without live data/xml feed
     */
    public function item_page_urls()
    {
        return $this->hasMany(ScrapeUrl::class);
    }

    /** ------------------------------------ SETTER / GETTER / MUTATOR METHODS -------------------------------------------------
     * create a slug for each client --> on add/update
     */
    function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    function getCountAttribute(){
        $count = Client::where('clients.id', $this->getAttributeValue('id'))
            ->leftJoin('items', 'clients.id', '=', 'items.client_id')
            ->groupBy('clients.id', 'clients.name')
            ->count();

        return $count;
    }
}
