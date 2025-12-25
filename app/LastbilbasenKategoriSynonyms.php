<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class LastbilbasenKategoriSynonyms extends Model
{
    //
    use LogsActivity;

    protected static $logUnguarded = true;

    protected static $logName = 'Category Synonyms';

    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model logging events
     * ----------------------------------------------------------------------------------------------------------------------------------
     * get Route for SHOW resource
     */
    function getShowRoute()
    {
        return route('synonyms.index');
    }

    protected $guarded = [];

    protected $table = 'lastbilbasen_kategorier_synonyms';

    public function lastbilbasenkategori(){
        return $this->belongsTo(LastbilbasenKategori::class, 'lastbilbasen_kategorier_id');
    }


}
