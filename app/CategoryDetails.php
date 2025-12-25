<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategoryDetails extends Model
{
    protected $guarded = [];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function items () {
        return $this->belongsToMany(ItemModels\Item::class, 'item_category_details')
                    ->withPivot('value')
                    ->withTimestamps();;
    }
}
