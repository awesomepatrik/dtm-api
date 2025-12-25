<?php

use Illuminate\Database\Seeder;
use App\LastbilbasenKategori;

class LastbilbasenKategorierTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $kategori = [
            'Lastbil',
            'Trækker',
            'Trailer/anhænger',
            'Anhænger',
            'Trailer',
            'Kran/trucks',
            'Kran',
            'Trucks',
            'Varebil/bus',
            'Varebil',
            'Land/skovbrug',
            'Bus',
            'Landbrug',
            'Skovbrug',
            'Entreprenør',
            'Reservedele',
            'Udstyr/diverse',
            'Udstyr',
            'Diverse'
        ];

        foreach($kategori as $k)
        {
            LastbilbasenKategori::create([ 'kategori' => $k ]);
        }
    }
}
