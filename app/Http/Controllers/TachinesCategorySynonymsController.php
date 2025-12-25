<?php

namespace App\Http\Controllers;

use App\ClientItemCategory;
use App\TachinesCategories;
use App\TachinesCategorySynonyms;
use Illuminate\Http\Request;
use DataTables;

class TachinesCategorySynonymsController extends Controller
{

    /**
     * ajax response to get all Tachines categories synonyms for datatables.
     */
    public function getTachinesCategories()
    {

        $kategori = TachinesCategorySynonyms::select(
            'tachines_categories_synonyms.id',
            'tachines_categories_synonyms.category as synonym_category',
            'tachines_categories_synonyms.tachines_category_id',
            'tachines_categories.category'
            )
            ->join('tachines_categories', 'tachines_categories.id', '=', 'tachines_categories_synonyms.tachines_category_id')
//            ->whereNull('category_level')
            ->orderBy('id')
            ->get();


        return DataTables::of($kategori)
            ->addColumn('action', function($item) {
                $edit = '<a href="#" class="btn btn-primary btn-sm" data-toggle="modal" id="btnEditCategoryTachines" data-target="#addEditCategoryTachines"><i class="fa fa-map"></i> Edit</a>';
                return $edit;
            })
            ->setRowAttr([
                'data-category_id' => function ($item) { return $item->id; },
                'data-tachines_category_id' => function ($item) { return $item->tachines_category_id; },
            ])
            ->make(true);
    }

    /**
     * ajax response to get all Tachines categories synonyms for datatables.
     */
    public function getTachinesCategories2()
    {

        $kategori = TachinesCategorySynonyms::select(
            'tachines_categories_synonyms.id',
            'tachines_categories_synonyms.category as synonym_category',
            'tachines_categories_synonyms.tachines_category_id',
            'tachines_categories.category'
        )
            ->join('tachines_categories', 'tachines_categories.id', '=', 'tachines_categories_synonyms.tachines_category_id')
            ->where('category_level',1)
            ->orderBy('id')
            ->get();


        return DataTables::of($kategori)
            ->addColumn('action', function($item) {
                $edit = '<a href="#" class="btn btn-primary btn-sm" data-toggle="modal" id="btnEditCategoryTachines2" data-target="#addEditCategoryTachines2"><i class="fa fa-map"></i> Edit</a>';
                return $edit;
            })
            ->setRowAttr([
                'data-category_id' => function ($item) { return $item->id; },
                'data-tachines_category_id' => function ($item) { return $item->tachines_category_id; },
            ])
            ->make(true);
    }

    /**
     * ajax response to get all Tachines categories synonyms for datatables.
     */
    public function getTachinesCategories3()
    {

        $kategori = TachinesCategorySynonyms::select(
            'tachines_categories_synonyms.id',
            'tachines_categories_synonyms.category as synonym_category',
            'tachines_categories_synonyms.tachines_category_id',
            'tachines_categories.category'
        )
            ->join('tachines_categories', 'tachines_categories.id', '=', 'tachines_categories_synonyms.tachines_category_id')
            ->where('category_level',2)
            ->orderBy('id')
            ->get();


        return DataTables::of($kategori)
            ->addColumn('action', function($item) {
                $edit = '<a href="#" class="btn btn-primary btn-sm" data-toggle="modal" id="btnEditCategoryTachines3" data-target="#addEditCategoryTachines3"><i class="fa fa-map"></i> Edit</a>';
                return $edit;
            })
            ->setRowAttr([
                'data-category_id' => function ($item) { return $item->id; },
                'data-tachines_category_id' => function ($item) { return $item->tachines_category_id; },
            ])
            ->make(true);
    }

    /**
     * ajax response to get all Tachines categories synonyms for datatables.
     */
    public function getTachinesCategories4()
    {

        $kategori = TachinesCategorySynonyms::select(
            'tachines_categories_synonyms.id',
            'tachines_categories_synonyms.category as synonym_category',
            'tachines_categories_synonyms.tachines_category_id',
            'tachines_categories.category'
        )
            ->join('tachines_categories', 'tachines_categories.id', '=', 'tachines_categories_synonyms.tachines_category_id')
            ->where('category_level',3)
            ->orderBy('id')
            ->get();


        return DataTables::of($kategori)
            ->addColumn('action', function($item) {
                $edit = '<a href="#" class="btn btn-primary btn-sm" data-toggle="modal" id="btnEditCategoryTachines4" data-target="#addEditCategoryTachines4"><i class="fa fa-map"></i> Edit</a>';
                return $edit;
            })
            ->setRowAttr([
                'data-category_id' => function ($item) { return $item->id; },
                'data-tachines_category_id' => function ($item) { return $item->tachines_category_id; },
            ])
            ->make(true);
    }


    public function saveCategory(){

        try{

            if(request('inputOtherCheck')){
                $tachinesCategory = TachinesCategories::updateOrCreate(
                    ['category' => request('inputOther') ],
                    ['category' => request('inputOther') ]
                );
            }else{
                $tachinesCategory = TachinesCategories::where('id', request('inputTachinesCat'))->first();
            }

            $category = TachinesCategorySynonyms::updateOrCreate(
                ['id' => request('inputTachinesCategoryId') ],
                [
                    'category' => request('inputCategoryTachines'),
                    'category_level' =>  request('inputCategoryLevel') == "" ? null : request('inputCategoryLevel') ,
                    'tachines_category_id' => $tachinesCategory->id
                ]
            );

            ClientItemCategory::where('category', '=', request('inputCategoryTachines') )->update(['tachines_category' => $tachinesCategory->category]);

            if($category->wasRecentlyCreated)
                $action = 'added';
            else
                $action = 'updated';

            activity('item category synonyms mapping')
                ->on($category)
                ->by(auth()->user())
                ->log($action);

            return redirect()->to(route('synonyms.index').'#tachines_categories')->with('message', 'Category mapping has been saved');

        }catch (\Exception $e){
            return redirect()->to(route('synonyms.index').'#tachines_categories')->with('error', $e);
        }
    }
}
