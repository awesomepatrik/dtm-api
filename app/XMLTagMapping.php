<?php

namespace App;

use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class XMLTagMapping extends Model
{
    use LogsActivity;

    protected $table = 'xml_tags_mapping';

    protected $guarded = [];

    protected $hidden = ['emne', 'id', 'template_id', 'created_at', 'updated_at'];

    protected static $logUnguarded = true;

    protected static $logName = 'XML tag mapping';

     /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model logging events
     * ----------------------------------------------------------------------------------------------------------------------------------
     * get Route for SHOW resource
     */
    function getShowRoute()
    {
        return route('templates.show', $this->template->name)."#tag_mapping";
    }
    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model functions & relationships
     * ----------------------------------------------------------------------------------------------------------------------------------
     **/
    public function template ()
    {
        return $this->belongsTo(Template::class);
    }
}
