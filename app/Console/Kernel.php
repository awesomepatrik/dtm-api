<?php

namespace App\Console;

use App\Client;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
    ];

    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     */
    protected function schedule(Schedule $schedule)
    {
        foreach (Client::where(['cronjob' => 1, 'active' => 1])->get() as $client) {
            $schedule->command("queue:client {$client->id}")->cron($client->cron_frequency)->withoutOverlapping();
        }
        // $schedule->command("queue:work --stop-when-empty --daemon --timeout=0")->everyMinute()->withoutOverlapping();

        // // restart the queue worker periodically to prevent memory issues
         $schedule->command('queue:restart')
             ->hourly();

    }

    /**
     * Register the commands for the application.
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
