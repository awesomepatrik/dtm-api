<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MappingDataType extends Model
{
    protected $table = 'mapping_datatypes';

    public function details()
    {
        return $this->hasMany(MappingDataTypeDetails::class, 'type_id', 'id');
    }

    public function ofTypeScope ($query, $type) {
        return $query->where('type', $type);
    }
}
