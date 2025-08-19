<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('leaves:reject-pending')->dailyAt('00:00');
Schedule::command('leaves:curr-prev-leave-update')->yearlyOn(1, 1,'00:00');
Schedule::command('leaves:prev-leave-update')->yearlyOn(3, 31,'00:00');

Schedule::command('checkin:deduct-leave')->dailyAt('10:00')->withoutOverlapping();