<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class LastbilbasenOpbygningSynonyms extends Model
{
    //
    use LogsActivity;

    protected static $logUnguarded = true;

    protected static $logName = 'Sub Category Synonyms';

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
    protected $table = 'lastbilbasen_opbygning_synonyms';

    public function lastbilbasenopbygning(){
        return $this->belongsTo(LastbilbasenOpbygning::class, 'lastbilbasen_opbygning_id');
    }
}
