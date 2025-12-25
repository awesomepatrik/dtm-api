<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->describe('Display an inspiring quote');

Artisan::command('testing', function () {
    set_time_limit(0);
    $reader = new XMLReader();
    if (!$reader->open("data.xml"))
    {
        die("Failed to open 'data.xml'");
    }
    while($reader->read())
    {
        $node = $reader->expand();
        // process $node...
    }
    $reader->close();
});
