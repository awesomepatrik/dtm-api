<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class MappingClientExport implements FromCollection, WithMapping, WithTitle, WithHeadings
{
    private $collection;
    private $title;
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($collection, $title)
    {
        $this->collection = collect($collection);
        $this->title = $title;
    }

    public function collection()
    {
        //
        return $this->collection;
    }

    public function map($item):array
    {
        return [
            $item["no"],
            $item["mapping"]
        ];
    }

    public function headings():array
    {
        return[
            'No',
            'Name'
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return $this->title;
    }
}
