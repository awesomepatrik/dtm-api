<?php

namespace App\Http\Controllers;

use App\Client;
use App\ClientItemBrand;
use App\LastbilbasenMaerkeSynonyms;
use App\LastbilbasenMaerkeSynonymsBrand;

class ClientItemBrandController extends Controller
{
    //
    public function __construct ()
    {
        $this->middleware('auth');
    }

    public function map_brands(Client $client){
        $brand = request('brand');
        $ids = request('id');

        // delete selected item_categories
        if(null != $ids) {
            $ids = array_keys($ids);
            foreach($ids as $id) {
                ClientItemBrand::find($id)->delete();
            }
            activity('item brand mapping')
                ->on($client)
                ->by(auth()->user())
                ->log('deleted');

            return redirect()->to(route('clients.show', $client).'#maerke')
                ->with('message', "Some item brands has been deleted for this client.");
        }
        // update
        else {
            if (!empty($brand)) {
                foreach ($brand as $key => $val) {
                    if ($val == NULL) continue;

                    ClientItemBrand::find($key)->update(['lastbilbasen_maerke' => $val]);
                    $client_item_brand = ClientItemBrand::where('id',$key)->first();

                    $synonyms = LastbilbasenMaerkeSynonymsBrand::withoutTrashed()->where('brand', $client_item_brand->brand)->first();
                    if(isset($synonyms)){
                        LastbilbasenMaerkeSynonyms::updateOrCreate(
                            [   "maerke" => $client_item_brand->brand   ],
                            [
                                "lastbilbasen_maerke_id" => $client_item_brand->lastbilbasenmaerke->id,
                                "maerke" => $client_item_brand->brand
                            ]
                        );
                        $synonyms->delete();
                    }

                }
            }
            activity('item brand mapping')
                ->on($client)
                ->by(auth()->user())
                ->log('updated');
        }


        return redirect()->to(route('clients.show', $client).'#maerke')
            ->with('message', "This client's item maerke has been updated!");

    }
}
