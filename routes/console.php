<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
Artisan::command('blog:daily-report', function () {
    $this->call(\App\Console\Commands\SendDailyBlogReport::class);
});
Schedule::command('blog:daily-report')->dailyAt('00:00');