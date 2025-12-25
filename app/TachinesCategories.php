<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TachinesCategories extends Model
{
    //
    use SoftDeletes;
    protected $table = 'tachines_categories';

    protected $guarded = [];

}
