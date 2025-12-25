<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class LastbilbasenMaerkeSynonymsBrand extends Model
{
    use Notifiable;
    use SoftDeletes;

    protected $guarded = [];
    protected $table = 'lastbilbasen_maerke_synonyms_brand';

    public function routeNotificationForSlack($notification){
        return env('SLACK_HOOK');
    }
}
