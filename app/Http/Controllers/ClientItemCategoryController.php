<?php

namespace App\Http\Controllers;

use App\LastbilbasenKategoriSynonyms;
use App\LastbilbasenKategoriSynonymsCategory;
use App\LastbilbasenOpbygningSynonyms;
use App\LastbilbasenOpbygningSynonymsSubcategory;
use App\TachinesCategorySynonyms;
use Illuminate\Http\Request;
use App\ClientItemCategoryMapping;
use App\LastbilbasenKategori;
use App\LastbilbasenOpbygning;
use App\ClientItemCategory;
use App\Client;

class ClientItemCategoryController extends Controller
{
    public function __construct ()
    {
        $this->middleware('auth');
    }

    /**
     * Delete or Map Categories
     */
    public function map_categories (Client $client)
    {
        $kategori = request('kategori');
        $opbygning = request('opbygning');
        $tachinesCategories = request('tachinescategory');
        $ids = request('id');

        // delete selected item_categories
        if(null != $ids)
        {
            $ids = array_keys($ids);
            foreach($ids as $id) {
                ClientItemCategory::find($id)->delete();
            }
            activity('item category mapping')
                ->on($client)
                ->by(auth()->user())
                ->log('deleted');

            return redirect()->to(route('clients.show', $client).'#categories')
                ->with('message', "Some item categories has been deleted for this client.");
        }
        // update
        else {
            if(!empty($kategori)) {
                foreach($kategori as $key => $val) {
                    if($val == NULL) continue;

                    ClientItemCategory::find($key)->update(['lastbilbasen_kategorier' => $val]);
                    $client_item_category = ClientItemCategory::where('id',$key)->first();

                    $synonyms = LastbilbasenKategoriSynonymsCategory::withoutTrashed()->where('category', $client_item_category->category)->first();
                    if(isset($synonyms)){
                        LastbilbasenKategoriSynonyms::updateOrCreate(
                            [   "category" => $client_item_category->category   ],
                            [
                                "lastbilbasen_kategorier_id" => $client_item_category->lastbilbasenkategori->id,
                                "category" => $client_item_category->category
                            ]
                        );
                        $synonyms->delete();
                    }
                }
            }


            if (!empty($opbygning)) {
                foreach($opbygning as $key => $val) {
                    if($val == NULL) continue;

                    ClientItemCategory::find($key)->update(['lastbilbasen_opbygning' => $val]);
                    $client_item_category = ClientItemCategory::where('id',$key)->first();

                    $synonyms = LastbilbasenOpbygningSynonymsSubcategory::withoutTrashed()->where('subcategory', $client_item_category->category)->first();
                    if(isset($synonyms)){
                        LastbilbasenOpbygningSynonyms::updateOrCreate(
                            [   "opbygning" => $client_item_category->category  ],
                            [
                                "lastbilbasen_opbygning_id" => $client_item_category->lastbilbasenopbygning->id,
                                "opbygning" => $client_item_category->category
                            ]
                        );
                        $synonyms->delete();
                    }

                }
            }

            if(!empty($tachinesCategories)){

                foreach ($tachinesCategories as $key => $val){
                    if($val == NULL) continue;

                    ClientItemCategory::find($key)->update(['tachines_category' => $val]);
                    $client_item_category = ClientItemCategory::where('id',$key)->first();
                    TachinesCategorySynonyms::updateOrCreate(
                        ['category' => $client_item_category->category],
                        [
                            'tachines_category_id' => $client_item_category->tachinescategories->id,
                            'category' => $client_item_category->category
                        ]
                    );
                }
            }

            activity('item category mapping')
                ->on($client)
                ->by(auth()->user())
                ->log('updated');

            return redirect()->to(route('clients.show', $client).'#categories')
                ->with('message', "This client's item categories has been updated!");
        }
    }

    /**
     * Per Item Category Mapping (from Items Page)
     */
    public function item_category_mapping ($id)
    {
        $client = Client::find($id);
        $item_id = request('item_id');
        $name = request('make') ?? '' . request('model') ?? '';
        $kategori = request('kategori') ?? null;
        $opbygning = request('opbygning') ?? null;

        ClientItemCategoryMapping::updateOrCreate(
            [ 'client_id' => $client->id, 'item_id' => $item_id ],
            [ 'lastbilbasen_kategorier' => $kategori, 'lastbilbasen_opbygning' => $opbygning ]
        );

        activity('per item category mapping')
            ->on($client)
            ->by(auth()->user())
            ->log('updated');

        return redirect()->route('items.index')
            ->with('message', 'Item "'. $name .'"\'s category has been changed!');
    }

    /**
     * Delete per Item Category Mapping
     */
    public function delete_perItemCategoryMapping(Client $client)
    {
        $ids = request('id');
        if(null != $ids)
        {
            $ids = array_keys($ids);
            foreach($ids as $id) {
                ClientItemCategoryMapping::find($id)->delete();
            }
            activity('per item category mapping')
                ->on($client)
                ->by(auth()->user())
                ->log('deleted');

            return redirect()->to(route('clients.show', $client).'#items')
                ->with('message', "Some mapped item categories has been deleted for this client.");
        }
    }
}