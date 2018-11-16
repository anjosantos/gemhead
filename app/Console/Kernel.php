<?php

namespace App\Console;

use Config;
use App\Listing;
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
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            $expiredlistings = Listing::where('expired_on', '<=', date('Y-m-d'))->get();
            foreach ($expiredlistings as $listing) {
                $listing->status = Config::get('constants.activity_status.INACTIVE');
                $listing->save();
            }
        });
        //->daily();

        $schedule->command('queue:work --tries=3')
            ->cron('* * * * *')
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
