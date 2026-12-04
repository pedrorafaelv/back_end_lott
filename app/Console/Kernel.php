<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
          $schedule->command('bcv:update-rate')
        ->dailyAt('17:00')
        ->timezone('America/Caracas')
        ->withoutOverlapping()
        ->onFailure(function () {
            \Log::error('BCV: Falló la actualización programada de tasa');
        });
        Schedule::command('raffle:scheduler-run')
        ->everyMinute()
        ->withoutOverlapping()
        ->runInBackground();
        $schedule->job(new \App\Jobs\StartScheduledEvents)->everyMinute();
        $schedule->job(new \App\Jobs\FinalizeEventsIfDone)->everyMinute();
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
