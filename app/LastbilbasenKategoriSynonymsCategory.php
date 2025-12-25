<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class LastbilbasenKategoriSynonymsCategory extends Model
{
    //
    use Notifiable;
    use SoftDeletes;

    protected $guarded = [];

    protected $table = 'lastbilbasen_kategorier_synonyms_category';

    public function routeNotificationForSlack($notification)
    {
        return env('SLACK_HOOK');
    }
}
