<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class LastbilbasenMaerkeSynonyms extends Model
{
    //
    use LogsActivity;

    protected static $logUnguarded = true;

    protected static $logName = 'Brand Synonyms';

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
    protected $table = 'lastbilbasen_maerke_synonyms';

    public function lastbilbasenmaerke(){
        return $this->belongsTo(LastbilbasenMaerke::class, 'lastbilbasen_maerke_id');
    }
}
