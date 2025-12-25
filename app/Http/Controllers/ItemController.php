<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LastbilbasenKategori;
use App\LastbilbasenOpbygning;
use App\ItemModels\Item;
use App\Client;
use DataTables;

class ItemController extends Controller
{
    public function __construct ()
    {
        $this->middleware('auth');
    }

    /**
     * Ajax response for datatables
     */
    public function getItems()
    {
        $items = Item::with('client:id,name')
                    ->select([  'items.id',
                                'item_id',
                                'client_id',
                                'body->emnetype as category',
                                'body->opbygning as subcategory',
                                'body->maerke as make',
                                'body->model as mowdel',
                                'body->refnr as referenceno'
                                ])
                    ->orderBy('items.created_at', 'desc');

        return DataTables::eloquent($items)
                        ->addColumn('action', function($item) {
                            $view = '<a href="'. route('items.show', $item) .'" role="button" class="btn btn-success btn-sm" title="View Item"><i class="fa fa-eye"></i> View</a>';
                            $map = '<a href="#" class="btn btn-danger btn-sm" data-toggle="modal" id="btnMapItem" data-target="#addItemMapping"><i class="fa fa-map"></i> Map Kategori</a>';

                            return $view.' '.$map;
                        })
                        ->setRowAttr([
                            'data-client_id' => function ($item) { return $item->client_id; },
                            'data-emnetype' => function ($item) { return $item->emnetype; }
                        ])
                        ->make(true);
    }

    /**
     * Show all items, 15 per page
     */
    public function index()
    {
        $categories = LastbilbasenKategori::select('kategori')->orderBy('kategori')->get();
        $sub_cat = LastbilbasenOpbygning::select('opbygning')->orderBy('opbygning')->get();

        return view('pages.items.index', compact('categories', 'sub_cat'));
    }

    /**
     * Create item manually
     * if client don't have an existing data source file
     */
    public function create()
    {
        $disabled = false;
        $clients = Client::select('id', 'name')->get();
        $categories = LastbilbasenKategori::select('kategori')->get();
        $sub_cat = LastbilbasenOpbygning::select('opbygning')->orderBy('opbygning')->get();

        return view('pages.items.create', compact('clients', 'categories', 'sub_cat'));
    }

    /**
     * Save new item
     */
    public function store ()
    {
        $item = $this->validateItem();

        if (empty(request('emneid')))
        {
            $id = hash_str_to_int((request('emnetype') ?? '').(request('maerke') ?? '').
                                    (request('model') ?? '').(request('description') ?? ''));
             // to fix out of range from max signed integer value
            while ($id > 2147483647) {
                $id = $id / 10;
            }
        }
        Item::create([
            'item_id'   => request('emneid') ?? $id,
            'body'      => json_encode($item),
            'client_id' => request('client'),
        ]);

        return redirect()->route('items.index')->with('message', 'New item has been added!');
    }
    /**
     * show item with
     * @param $item
     */
    public function show (Item $item)
    {
        // get itemtype to access the functions specific on that item type
        if($item->client->template()->exists())
        {
            $itemtype = $item->client->template->itemtype;
            $item1 = new $itemtype;
            $item = $item1->where('id', $item->id)->first();
        }

        $disabled = true;
        $categories = LastbilbasenKategori::select('kategori')->get();
        $clients = Client::select('id', 'name')->get();
        $sub_cat = LastbilbasenOpbygning::select('opbygning')->orderBy('opbygning')->get();

        return view('pages.items.show', compact('item', 'disabled', 'clients', 'categories', 'sub_cat'));
    }

    /**
     * Edit item with
     * @param $item
     */
    public function edit(Item $item)
    {
        $disabled = false;
        $clients = Client::all();
        $categories = LastbilbasenKategori::select('kategori')->get();
        $sub_cat = LastbilbasenOpbygning::select('opbygning')->orderBy('opbygning')->get();

        return view('pages.items.edit', compact('item', 'disabled', 'clients', 'categories', 'sub_cat'));
    }

    /**
     * Update selected item
     */
    public function update (Item $item)
    {
        $fields = $this->validateItem();

        $item->update([
            'item_id'   => request('emneid'),
            'body'      => json_encode($fields),
            'client_id' => request('client'),
        ]);

        return redirect()->route('items.show', $item)->with('message', 'This item has been updated!');
    }

    public function validateItem()
    {
        request()->validate([
            'client'        => 'required',
            'emnetype'      => 'required',
            'aargang'       => 'integer|nullable',
            'regdato'       => 'date|nullable',
        ]);

        $saelger_name = request('saelger_name') ? request('saelger_name') : '';
        $saelger_email = request('saelger_email') ? request('saelger_email') : '';
        $saelger = ($saelger_email || $saelger_name) ? ['navn' => $saelger_name, 'email' => $saelger_email] : '';

        $item = [
            'item_id'   => request('emneid'),
            'emnetype'  => request('emnetype'),
            'maerke'    => request('maerke'),
            'model'     => request('model'),
            'opbygning' => request('opbygning'),
            'aksel'     => request('aksel'),
            'stand'     => request('stand'),
            'aargang'   => request('aargang'),
            'regdato'   => request('regdato') ? date('d-m-Y', strtotime(request('regdato'))) : '',
            'regnr'     => request('regnr'),
            'synet'     => request('synet'),
            'stelnr'    => request('stelnr'),
            'refnr'     => request('refnr'),
            'pris'      => str_to_number(request('pris')),
            'saelger'   => $saelger,
            'beskrivelse'   => request('beskrivelse'),
            'datoCreate'    => date('d-m-Y H:i:s'),
            'datoLastEdit'  => date('d-m-Y H:i:s'),
            'billeder'      => request('billeder') ? array_filter(request('billeder')) : ''
        ];

        return $item;
    }
}
