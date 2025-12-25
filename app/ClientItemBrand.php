<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClientItemBrand extends Model
{
    //
    protected $guarded = [];
    protected $table = 'client_item_brands';

    public function lastbilbasenmaerkesynonynmsbrand(){
        return $this->belongsTo(LastbilbasenMaerkeSynonymsBrand::class,'brand','brand');
    }

    public function lastbilbasenmaerke(){
        return $this->belongsTo(LastbilbasenMaerke::class,'lastbilbasen_maerke','maerke');
    }
}
