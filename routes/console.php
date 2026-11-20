<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Auto-delete pemagang yang telah selesai masa magang setiap hari tengah malam WIB
Schedule::command('interns:cleanup')->dailyAt('00:00')->timezone('Asia/Jakarta');
