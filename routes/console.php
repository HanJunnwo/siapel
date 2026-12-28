<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Auto-delete pemagang yang telah selesai masa magang setiap hari tengah malam WIB
Schedule::command('interns:cleanup')->dailyAt('00:00')->timezone('Asia/Jakarta');

// Auto-delete hari penting yang sudah lewat dari hari ini / sudah berakhir jamnya
Schedule::command('events:cleanup')->everyMinute()->timezone('Asia/Jakarta');

// Kirim email pengingat otomatis H-1 / H-2 acara hari penting setiap jam 07:00 - 20:00 WIB (deduplikasi di database)
Schedule::command('events:send-reminders')->hourly()->between('07:00', '20:00')->timezone('Asia/Jakarta');
