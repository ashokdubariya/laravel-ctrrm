<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Calculate health scores daily at 2 AM
        $schedule->job(new \App\Jobs\CalculateDailyHealthScoresJob)
            ->dailyAt('02:00')
            ->name('calculate-daily-health-scores')
            ->withoutOverlapping();

        // Check for overdue commitments every hour
        $schedule->job(new \App\Jobs\CheckOverdueCommitmentsJob)
            ->hourly()
            ->name('check-overdue-commitments')
            ->withoutOverlapping();

        // Check for upcoming commitments daily at 8 AM
        $schedule->job(new \App\Jobs\CheckUpcomingCommitmentsJob)
            ->dailyAt('08:00')
            ->name('check-upcoming-commitments')
            ->withoutOverlapping();

        // Check for health score drops daily at 3 AM
        $schedule->job(new \App\Jobs\CheckHealthScoreDropsJob)
            ->dailyAt('03:00')
            ->name('check-health-score-drops')
            ->withoutOverlapping();

        // Check for inactive clients daily at 9 AM
        $schedule->job(new \App\Jobs\CheckInactiveClientsJob)
            ->dailyAt('09:00')
            ->name('check-inactive-clients')
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
