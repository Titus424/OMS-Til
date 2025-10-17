<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('shopify:fetch-orders')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('orders:auto-assign')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('shopify:sync-statuses')->everyFiveMinutes()->withoutOverlapping();
        $schedule->command('orders:integrity-check')->dailyAt('02:00');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
