<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MultipleMappingClientExport implements WithMultipleSheets
{
    use Exportable;
    /**
    * @return \Illuminate\Support\Collection
    */

    private $collection;

    public function __construct($collection)
    {
        $this->collection = $collection;
    }

    public function sheets():array
    {
        $sheets = [];
        foreach ($this->collection as $key => $value){
            $sheets[] = new MappingClientExport($value, $key);
        }
        return $sheets;
    }
}
