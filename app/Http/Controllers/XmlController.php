<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Jobs\ParseXml;
use App\Jobs\Getxml;
use App\Jobs\updateXml;
use App\xml;
use Str;
use Storage;
use DB;

class XmlController extends Controller
{
    //

    public function index(Request $request)
    {
        $fd = $request->query('fd', false);
        if($fd){
            $f = xml::find($fd);
            $xml = xml::where('url', $f->url)->where('size', $f->size)->get();
        } else {
            // get all xml
            $xml = Xml::all();
        }
        // possible duplicates via md5
        $urls = Xml::groupBy(['url', 'size'])->select('url', DB::raw('count(*) as count_by_group'))->get()->pluck('count_by_group', 'url');

        // select *, count(*) as count_by_group from `xml` group by `md5`
        return view('pages.xml')
                ->with('xml', $xml)
                ->with('urls', $urls)
                ->with('filter', $fd);
    }

    public function getxml(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        $parse_url = parse_url($request->url);
        $ou = parse_url(url()->current());

        // check if url is in our doamin
        if ($parse_url['host'] == $ou['host']) {
            return redirect()->back()
                ->with('message', "ERROR: You can't download items that are already on the server")
                ->with('alert_color', 'alert-danger');
        }

        // check if url already exist in our records
        $x = xml::where('url', $request->url)->first();
        if ($x) {
            // Dispatch a job that will update an XML
            updateXml::dispatch($x);
            return redirect()->back()
                ->with('message', "WARNING: This URL has already been generated before, we instead updated that file.")
                ->with('alert_color', 'alert-warning');
        }

        // get domain name
        $domain = str_replace('.','-',$parse_url['host']);
        // get timestamp
        $uid = uniqid();
        // create full name
        $name = "$domain-$uid.xml";
        $path = storage_path('app/public/xml/').$name;

        // save xml meta data to database
        $xml = new xml;
        $xml->url = $request->url;
        $xml->path = $path;
        $xml->name = $name;
        $xml->size = 'pending';
        $xml->parse_status = 'Getting file from URL';
        $xml->save();
        
        // Dispatch a job that will get the file
        Getxml::dispatch($xml);

        return redirect()->back()
            ->with('message', "$request->url has been saved to storage and is ready for parsing");
    }

    public function updateXml($id)
    {
        $xml = xml::findOrFail($id);

        updateXml::dispatch($xml);

        return redirect()->back()
            ->with('message', "$xml->name is now being updated");
    }

    public function deleteXml($id)
    {
        $xml = xml::find($id);

        $message = "$xml->name has been successfully deleted"; 
        
        Storage::delete('public/xml/'.$xml->name);

        $xml->delete();

        return redirect()->back()
            ->with('message', $message);
    }

    public function read($id)
    {
        $xml = xml::find($id);

        return response()->json($xml);
    }

    public function parseXml($id)
    {
        // find the xml
        $xml = xml::find($id);

        // update xml parse_status field
        $xml->parse_status = 'running';
        $xml->save();

        // queue a job to parse the xml
        ParseXml::dispatch($xml);

        return redirect()->back()
            ->with('message', "Parsing for file $xml->name has started");
    } 
}
