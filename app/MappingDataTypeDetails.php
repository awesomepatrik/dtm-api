<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MappingDataTypeDetails extends Model
{
    protected $table = 'mapping_datatype_details';

    public function datatype()
    {
        return $this->belongsTo(MappingDataType::class, 'type_id', 'id');
    }
}
