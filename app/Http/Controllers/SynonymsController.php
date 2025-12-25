<?php

namespace App\Http\Controllers;

use App\ClientItemBrand;
use App\ClientItemCategory;
use App\LastbilbasenKategori;
use App\LastbilbasenKategoriSynonyms;
use App\LastbilbasenMaerke;
use App\LastbilbasenMaerkeSynonyms;
use App\LastbilbasenOpbygning;
use App\LastbilbasenOpbygningSynonyms;
use App\TachinesCategories;
use App\TachinesCategorySynonyms;
use DataTables;
use Illuminate\Support\Facades\Request;

class SynonymsController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * ajax response to get all Kategorier synonyms for datatables.
     */
    public function getKategoriSynonyms()
    {
        $kategori = LastbilbasenKategoriSynonyms::select('lastbilbasen_kategorier_synonyms.id',
                'lastbilbasen_kategorier_synonyms.category',
                'lastbilbasen_kategorier.kategori',
                'lastbilbasen_kategorier_synonyms.lastbilbasen_kategorier_id')
            ->orderBy('category')
            ->join('lastbilbasen_kategorier', 'lastbilbasen_kategorier.id', '=','lastbilbasen_kategorier_synonyms.lastbilbasen_kategorier_id')
            ->get();

        return DataTables::of($kategori)
            ->addColumn('action', function($item) {
                $edit = '<a href="#" class="btn btn-primary btn-sm" data-toggle="modal" id="btnEditCategory" data-target="#addEditCategory"><i class="fa fa-map"></i> Edit</a>';
                return $edit;
            })
            ->setRowAttr([
                'data-category_id' => function ($item) { return $item->id; },
                'data-lastbilbasen_kategorier_id' => function ($item) { return $item->lastbilbasen_kategorier_id; },
            ])
            ->make(true);
    }

    /**
     * ajax response to get all Opbygning synonyms for datatables.
     */
    public function getOpbygningSynonyms()
    {
        $opbygning = LastbilbasenOpbygningSynonyms::select('lastbilbasen_opbygning_synonyms.id','lastbilbasen_opbygning_synonyms.opbygning as subcategory', 'lastbilbasen_opbygning.opbygning', 'lastbilbasen_opbygning_synonyms.lastbilbasen_opbygning_id' )
            ->orderBy('lastbilbasen_opbygning_synonyms.opbygning')
            ->join('lastbilbasen_opbygning', 'lastbilbasen_opbygning.id', '=','lastbilbasen_opbygning_synonyms.lastbilbasen_opbygning_id')
            ->get();

        return DataTables::of($opbygning)
            ->addColumn('action', function($item) {
                $edit = '<a href="#" class="btn btn-primary btn-sm" data-toggle="modal" id="btnEditSubCategory" data-target="#addEditSubCategory"><i class="fa fa-map"></i> Edit</a>';
                return $edit;
            })
            ->setRowAttr([
                'data-subcategory_id' => function ($item) { return $item->id; },
                'data-lastbilbasen_opbygning_id' => function ($item) { return $item->lastbilbasen_opbygning_id; }
            ])
            ->make(true);
    }

    /**
     * ajax response to get all Brand synonyms for datatables.
     */
    public function getBrandSynonyms(){
        $brand = LastbilbasenMaerkeSynonyms::select('lastbilbasen_maerke_synonyms.id','lastbilbasen_maerke_synonyms.maerke as brand', 'lastbilbasen_maerke.maerke', 'lastbilbasen_maerke_synonyms.lastbilbasen_maerke_id' )
            ->orderBy('lastbilbasen_maerke_synonyms.maerke')
            ->join('lastbilbasen_maerke', 'lastbilbasen_maerke.id', '=','lastbilbasen_maerke_synonyms.lastbilbasen_maerke_id')
            ->get();

        return DataTables::of($brand)
            ->addColumn('action', function($item) {
                $data = '<a href="#" class="btn btn-primary btn-sm" data-toggle="modal" id="btnEditBrand" data-target="#addEditBrand"><i class="fa fa-map"></i> Edit</a> &nbsp;'.
                        '<a href="#" class="btn btn-danger btn-sm" data-toggle="modal" id="deleteBrandButton" data-target="#deleteItemBrand"><i class="fa fa-window-close"></i> Delete</a>';;
                return $data;
            })
            ->setRowAttr([
                'data-maerke_id' => function ($item) { return $item->id; },
                'data-lastbilbasen_maerke_id' => function ($item) { return $item->lastbilbasen_maerke_id; }
            ])
            ->make(true);
    }


    /**
     * Disply selected synonym listings.
     */
    public function index()
    {
        $categories = LastbilbasenKategori::select('id','kategori')->orderBy('kategori')->get();
        $sub_cat = LastbilbasenOpbygning::select('id','opbygning')->orderBy('opbygning')->get();
        $brands = LastbilbasenMaerke::select('id','maerke')->orderBy('maerke')->get();
        $tachines_categories = TachinesCategories::select('id','category')->orderBy('category')->get();
        return view('pages.synonyms.index',
            compact('categories','sub_cat', 'brands', 'tachines_categories'));
    }

    public function saveCategory(){

        try{

            $category = LastbilbasenKategoriSynonyms::updateOrCreate(
                ['id' => request('inputCategoryId') ],
                [
                    'category' => request('inputCategory'),
                    'lastbilbasen_kategorier_id' => request('inputKategori')
                ]
            );
            $kategori = LastbilbasenKategori::where('id', request('inputKategori'))->first();
            ClientItemCategory::where('category', '=', request('inputCategory') )->update(['lastbilbasen_kategorier' => $kategori->kategori]);

            if($category->wasRecentlyCreated)
                $action = 'added';
            else
                $action = 'updated';

            activity('item category synonyms mapping')
                ->on($category)
                ->by(auth()->user())
                ->log($action);

            return redirect()->to(route('synonyms.index').'#categories')->with('message', 'Category mapping has been saved');

        }catch (\Exception $e){
            return redirect()->to(route('synonyms.index').'#categories')->with('error', $e);
        }
    }

    public function saveSubCategory(){
        try{
            $subcategory = LastbilbasenOpbygningSynonyms::updateOrCreate(
                ['opbygning' => request('inputSubCategory') ],
                ['lastbilbasen_opbygning_id' => request('inputOpbygning')]
            );

            $opbygning = LastbilbasenOpbygning::where('id', request('inputOpbygning'))->first();
            ClientItemCategory::where('category',request('inputSubCategory'))->update(['lastbilbasen_opbygning' => $opbygning->opbygning]);

            if($subcategory->wasRecentlyCreated)
                $action = 'added';
            else
                $action = 'updated';

            activity('item sub-category synonyms mapping')
                ->on($subcategory)
                ->by(auth()->user())
                ->log($action);

            return redirect()->to(route('synonyms.index').'#subcategories')->with('message', 'Sub-category mapping has been saved');
        }catch (\Exception $e){
            return redirect()->to(route('synonyms.index').'#subcategories')->with('error', $e);
        }
    }

    public function saveBrand(){
        try{
            $brand = LastbilbasenMaerkeSynonyms::updateOrCreate(
                ['maerke' => request('inputBrand') ],
                ['lastbilbasen_maerke_id' => request('inputMaerke')]
            );

            $maerke = LastbilbasenMaerke::where('id', request('inputMaerke'))->first();
            ClientItemBrand::where('brand',request('inputBrand') )->update(['lastbilbasen_maerke' => $maerke->maerke]);

            if($brand->wasRecentlyCreated)
                $action = 'added';
            else
                $action = 'updated';

            activity('item brand synonyms mapping')
                ->on($brand)
                ->by(auth()->user())
                ->log($action);

            return redirect()->to(route('synonyms.index').'#brands')->with('message', 'Brand mapping has been saved');
        }catch (\Exception $e){
            return redirect()->to(route('synonyms.index').'#brands')->with('error', $e);
        }
    }

    public function deleteBrand(Request $request){
        try{
            $maerke = LastbilbasenMaerkeSynonyms::find(request('inputDelete'));
            $maerke->delete();

            return redirect()->to(route('synonyms.index').'#brands')->with('message', 'Brand mapping has been deleted');
        }catch (\Exception $e){
            return redirect()->to(route('synonyms.index').'#brands')->with('error', $e);
        }

    }


}
