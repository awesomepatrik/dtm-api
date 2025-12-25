<?php

namespace App;

use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
class Template extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    protected static $logName = 'template';

    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model logging events
     * ----------------------------------------------------------------------------------------------------------------------------------
     * get Route for SHOW resource
     */
    function getShowRoute()
    {
        return route('templates.show', $this->name);
    }
    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model functions & relationships
     * ----------------------------------------------------------------------------------------------------------------------------------
     * override key name
     */
    public function getRouteKeyName()
    {
        return 'name';
    }
    /**
     * Each template belongs to a client
     */
    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    /**
     * a text-type data template may have text headings
     */
    public function text_changes ()
    {
        return $this->hasMany(TextChange::class);
    }

    /**
     * each template has list of tags to map from the data source
     */
    public function mapped_tags()
    {
        return $this->hasOne(XMLTagMapping::class);
    }

    /**
     * A template can have text headings to map item values from text-type data source
     */
    public function headings()
    {
        return $this->hasMany(TextHeading::class, 'template_id')->orderBy('id');
    }
}
