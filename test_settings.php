<?php
// Script sementara untuk mode testing
use App\Models\AppSetting;
AppSetting::where('key','jam_absen_harian_mulai')->update(['value'=>'00:01']);
AppSetting::where('key','jam_absen_harian_selesai')->update(['value'=>'23:59']);
AppSetting::where('key','radius_maksimal')->update(['value'=>'99999']);
echo "Settings updated for TESTING mode!\n";
$rows = DB::table('app_settings')->whereIn('key',['jam_absen_harian_mulai','jam_absen_harian_selesai','radius_maksimal'])->get();
foreach($rows as $r) {
    echo $r->key . ' = ' . $r->value . "\n";
}
