<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class LastbilbasenOpbygningSynonymsSubcategory extends Model
{
    //
    use Notifiable;
    use SoftDeletes;

    protected $guarded = [];
    protected $table = 'lastbilbasen_opbygning_synonyms_subcategory';

    public function routeNotificationForSlack($notification){
        return env('SLACK_HOOK');
    }
}
