<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Log;
use App\DansketLog;

// use Haruncpi\LaravelLogReader\LaravelLogReader;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // activity logs
        $activities = Activity::latest()->take(10)->get();

        // dansket logs
        $dansket_log = collect($this->getDailyLog('dansket'))->sortByDesc('time');
        $dansket_error_log = collect($this->getDailyLog('dansket-error'))->sortByDesc('time');

        return view('home', compact('activities', 'dansket_log', 'dansket_error_log'));
    }

    /**
     * Get daily log from dansket/dansket-error log files
     */
    public function getDailyLog($file, $date = null)
    {
        if (!$date){
            $date = date('Y-m-d');
        }
        $filepath = storage_path('logs/'.$file.'-'.$date.'.log');
        $logs = [];

        if(File::exists($filepath))
        {
            $file = fopen($filepath, 'r');
            $current = '';
            while (!feof($file)) {
                $line = fgets($file);

                if(preg_match('/(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2}):(\d{2})/', $line))
                    $logs[] = new DansketLog($line);
            }
        }
        return $logs;
    }


}
