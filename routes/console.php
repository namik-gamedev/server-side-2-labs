<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$stats = Schedule::command('svr:send-daily-stats')->withoutOverlapping();

if (config('svr.stats_every_minute')) {
    $stats->everyMinute();
} else {
    $stats->dailyAt('23:59');
}
