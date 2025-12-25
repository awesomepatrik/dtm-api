<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LastbilbasenMaerke extends Model
{
    //
    protected $table = 'lastbilbasen_maerke';

    /**
     * list of lastbilbasen category synonyms from data source category
     */
    public function lastbilbasenmaerkesynonyms()
    {
        return $this->hasMany(LastbilbasenMaerkeSynonyms::class, 'lastbilbasen_maerke_id');
    }
}
