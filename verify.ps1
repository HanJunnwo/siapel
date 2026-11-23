Set-Location d:\siapel
php artisan tinker --execute="echo App\Models\AppSetting::where('key','radius_maksimal')->value('value').' | '.App\Models\AppSetting::where('key','jam_absen_harian_mulai')->value('value').' - '.App\Models\AppSetting::where('key','jam_absen_harian_selesai')->value('value');"
