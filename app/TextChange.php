<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class TextChange extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    protected static $logName = 'text changes';

     /**----------------------------------------------------------------------------------------------------------------------------------
     * Model logging events
     * ----------------------------------------------------------------------------------------------------------------------------------
     * get Route for SHOW resource
     */
    function getShowRoute()
    {
        return route('templates.show', $this->template->name)."#text_changes";
    }
    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model functions & relationships
     * ----------------------------------------------------------------------------------------------------------------------------------
     **/

    public function scopeOf($query, $scope)
    {
        return $query->where('scope', $scope);
    }

    public function template ()
    {
        return $this->belongsTo(Template::class);
    }
}
