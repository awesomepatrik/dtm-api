<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TachinesCategorySynonyms extends Model
{
    //

    protected $table = 'tachines_categories_synonyms';

    protected $guarded = [];

    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model logging events
     * ----------------------------------------------------------------------------------------------------------------------------------
     * get Route for SHOW resource
     */
    function getShowRoute()
    {
        return route('synonyms.index');
    }

    public function tachines_category()
    {
        return $this->hasOne(TachinesCategories::class,'id','tachines_category_id')->withTrashed();
    }
}
