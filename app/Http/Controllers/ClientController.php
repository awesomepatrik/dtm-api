<?php

namespace App\Http\Controllers;

use App\LastbilbasenMaerke;
use App\TachinesCategories;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\DataSource\Processor;
use App\LastbilbasenKategori;
use App\LastbilbasenOpbygning;
use App\ItemModels\Item;
use App\Template;
use App\Client;
use DataTables;


class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Ajax response to get all clients for datatables.
     */
    public function getClients()
    {
//        $clients = Client::with('template:id,name')
//                        ->join('view_client_items_count', 'clients.id', '=', 'view_client_items_count.id');

        $clients = Client::with('template:id,name');

        return DataTables::eloquent($clients)
                        ->editColumn('template.name', function ($client) {
                            return $client->template['name'] ? $client->template['name'] : '<strong class="text-danger">NO TEMPLATE!</strong>';
                        })
                        ->editColumn('cronjob', function ($client) {
                            return $client->cronjob ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>';
                        })
                        ->editColumn('cron_frequency', function ($client) {
                            return isset($this->frequencies()[$client->cron_frequency]) ? $this->frequencies()[$client->cron_frequency] : '';
                        })
                        ->editColumn('active', function ($client) {
                            return $client->active ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>';
                        })
                        ->addColumn('action', function ($client) {
                            return '<a class="btn btn-success btn-sm" href="'.route('clients.show', $client).'"><i class="fa fa-eye"></i> View</a>';
                        })
                        ->rawColumns(['template.name', 'cronjob', 'active', 'action'])
                        ->make(true);
    }

    /**
     * Display list of clients.
     */
    public function index()
    {
        return view('pages.clients.index');
    }

    private function frequencies()
    {
        return [
            '*/30 * * * *' => 'Every 30 minutes',
            '0 */1 * * *' => 'Hourly',
            '0 0 * * *' => 'Daily',
        ];
    }

    /**
     * Create new client record.
     */
    public function create()
    {
        $templates = Template::select('id', 'name')->orderBy('name')->get();
        $frequencies = $this->frequencies();

        return view('pages.clients.create', compact('templates', 'frequencies'));
    }

    /**
     * Store new client.
     */
    public function store()
    {
        $client = $this->validateClient();
        Client::create($client);

        return redirect()->route('clients.index')->with('message', 'A new client has been successfully added!');
    }

    /**
     * Disply selected client info.
     */
    public function show(Client $client)
    {
        $disabled = true;
        $templates = Template::orderBy('name')->get();
        $files = Storage::disk('raw_data')->files();

        $kategori = LastbilbasenKategori::orderBy('kategori')->get();
        $opbygning = LastbilbasenOpbygning::orderBy('opbygning')->get();
        $tachinescategory = TachinesCategories::orderBy('category')->get();
        $categories = $client->item_categories->where('count' , '>' , 0);
        $brands = $client->item_brands;
        $mappedItems = DB::table('items')
                    ->join('client_item_category_mapping', 'items.item_id', '=', 'client_item_category_mapping.item_id')
                    ->where('items.client_id', $client->id)
                    ->select(['items.item_id', 'items.body', 'client_item_category_mapping.*'])
                    ->get();

        $maerke = LastbilbasenMaerke::orderBy('maerke')->get();

        $frequencies = $this->frequencies();

        return view('pages.clients.show',
                    compact('client', 'disabled', 'templates', 'files', 'categories', 'brands', 'kategori', 'opbygning','maerke', 'mappedItems', 'frequencies', 'tachinescategory'));
    }

    /**
     * Edit selected client.
     */
    public function edit(Client $client)
    {
        $disabled = false;
        $templates = Template::all();
        $frequencies = $this->frequencies();

        return view('pages.clients.edit', compact('client', 'disabled', 'templates', 'frequencies'));
    }

    /**
     * Update client.
     */
    public function update(Client $client)
    {
        $updated = $this->validateClient();
        $client->update($updated);

        return redirect()->route('clients.show', $client)->with('message', 'This client has been updated!');
    }

    /**
     * to save new or update existing client.
     */
    public function validateClient()
    {
        request()->validate(['name' => 'required', 'cron_frequency' => 'required']);
        $client = [
            'name'              => request('name'),
            'template_id'       => request('template'),
            'data_source_url'   => request('data_source_url'),
            'force_upload_url'  => request('force_upload_url'),
            'cron_frequency'    => request('cron_frequency'),
            'cronjob'           => (null != request('cronjob') && 'on' == request('cronjob')) ? 1 : 0,
            'active'            => (null != request('active') && 'on' == request('active')) ? 1 : 0,
            'cron_frequency'    => request('cron_frequency'),
            'auto_map'          => (null != request('automap') && 'on' == request('automap')) ? 1 : 0,
        ];

        return $client;
    }

    /**
     * fetch data source & save to database.
     */
    public function fetch_and_save(Client $client, $force=true)
    {

        $converter = new $client->template->data_source_converter($client);
        if($client->template->template_type == 'converter') {

            if (Processor::fetch($client, $force, 'Web'))
                return redirect()->route('clients.show', ['client' => $client])->with('message', 'Data has been sanitized and saved to database!');
            else
                return redirect()->route('clients.show', ['client' => $client])->with('error', 'Error: An error occured!');
        }else{

            //scraper
            try{
                resetClientData($client);

                if (!$client->item_page_urls()->exists()) {
                    //scrape url pages
                    $converter->scrapeUrls();
                }

                //scraped URLS
                $scrapeUrls = $client->item_page_urls->toArray();

                //fetch and save then process
                if (count($scrapeUrls) > 0) {

                    foreach (array_chunk($scrapeUrls, 100) as $key => $chunkItem) {
                        Processor::fetch($client, $force, 'Web');
                    }
                }
                return redirect()->route('clients.show', ['client' => $client])->with('message', 'Data has been sanitized and saved to database!');
            }catch (\Exception $e){
                return redirect()->route('clients.show', ['client' => $client])->with('error', $e);
            }
        }
    }

    /**
     * Convert xml/text data source to XML.
     */
    public function convert(Client $client)
    {
        $file = Processor::convert($client, 'Web');
        if($file)
            return redirect()->route('clients.show', ['client' => $client])
                            ->with('message', 'Data source has been converted to XML!')
                            ->with('link', Storage::url('converted_data/'.$file))
                            ->with('filename', $file);
        else
            return redirect()->route('clients.show', ['client' => $client])->with('error', 'Error: An error occured!');
    }
}
