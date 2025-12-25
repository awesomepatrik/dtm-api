<?php

namespace App\Console\Commands;

use App\Notifications\CategoriesNotification;
use Illuminate\Console\Command;
use Notification;

class TestSlack extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:slack';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Slack Notification';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try{
            Notification::route('slack',env('SLACK_HOOK'))
                ->notify(new CategoriesNotification('test','test'));
            dd('Successfuly test slack notification');
        }catch (\Exception $e){
            dd($e);
            return false;
        }
    }
}
