<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use App\Models\ImportantDay;
use App\Models\User;
use Carbon\Carbon;

echo "=== CURRENT TIME ===\n";
echo "Now: " . Carbon::now('Asia/Jakarta')->toDateTimeString() . "\n";
echo "Today: " . Carbon::today('Asia/Jakarta')->toDateString() . "\n";

echo "\n=== USERS (Last 5) ===\n";
$users = User::orderBy('id', 'desc')->take(5)->get();
foreach ($users as $u) {
    echo "ID: {$u->id} | Name: {$u->name} | Email: {$u->email} | Tipe: {$u->tipe_user} | Mulai: " . ($u->tanggal_mulai_magang ? $u->tanggal_mulai_magang->toDateString() : '-') . "\n";
}

echo "\n=== IMPORTANT DAYS ===\n";
$hps = ImportantDay::all();
foreach ($hps as $hp) {
    echo "ID: {$hp->id} | Acara: {$hp->nama_acara} | Tgl: {$hp->tanggal} | Jam: {$hp->jam_mulai} - {$hp->jam_selesai} | Target: {$hp->target_user}\n";
}
