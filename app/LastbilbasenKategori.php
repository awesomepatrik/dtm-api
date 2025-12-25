<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LastbilbasenKategori extends Model
{

    protected $table = 'lastbilbasen_kategorier';

    protected $guarded = [];

    /**
     * list of lastbilbasen category synonyms from data source category
     */
    public function lastbilbasenkategorisynonyms()
    {
        return $this->hasMany(LastbilbasenKategoriSynonyms::class, 'lastbilbasen_kategorier_id');
    }
}
