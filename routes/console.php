<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Scheduled Tasks
/*Schedule::command('health:calculate')->dailyAt('02:00')->withoutOverlapping();
Schedule::command('commitments:check-deadlines --type=overdue')->hourly()->withoutOverlapping();
Schedule::command('commitments:check-deadlines --type=upcoming')->everyFourHours()->withoutOverlapping();
Schedule::command('clients:check-inactive')->daily()->withoutOverlapping();
Schedule::command('digest:send')->dailyAt('09:00')->withoutOverlapping();*/

Schedule::command('health:calculate')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('commitments:check-deadlines --type=overdue')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('commitments:check-deadlines --type=upcoming')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('clients:check-inactive')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('digest:send')->everyFiveMinutes()->withoutOverlapping();