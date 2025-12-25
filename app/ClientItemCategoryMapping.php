<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClientItemCategoryMapping extends Model
{
    protected $table    = 'client_item_category_mapping';

    protected $guarded  = [];

    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model logging events
     * ----------------------------------------------------------------------------------------------------------------------------------
     * get Route for SHOW resource
     */
    function getShowRoute()
    {
        return route('clients.show', $this->client->slug)."#items"  ;
    }
    /** ----------------------------------------------------------------------------------------------------------------------------------
     * Model functions & relationships
     * ----------------------------------------------------------------------------------------------------------------------------------
     **/
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
