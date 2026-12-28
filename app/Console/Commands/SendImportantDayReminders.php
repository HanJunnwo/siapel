<?php

namespace App\Console\Commands;

use App\Services\ImportantDayReminderService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendImportantDayReminders extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'events:send-reminders
                            {--date= : Simulasi tanggal hari ini (YYYY-MM-DD)}
                            {--event= : Hanya proses ID acara hari penting tertentu}
                            {--dry-run : Simulasi tanpa benar-benar mengirim email}';

    /**
     * The console command description.
     */
    protected $description = 'Kirim email pengingat otomatis H-1 / H-2 kepada peserta untuk jadwal acara hari penting';

    /**
     * Execute the console command.
     */
    public function handle(ImportantDayReminderService $reminderService): int
    {
        $dateOption = $this->option('date');
        $today = $dateOption
            ? Carbon::parse((string) $dateOption, 'Asia/Jakarta')->startOfDay()
            : Carbon::today('Asia/Jakarta');

        $eventId = $this->option('event') ? (int) $this->option('event') : null;
        $dryRun = (bool) $this->option('dry-run');

        $result = $reminderService->sendDueReminders($today, $eventId, $dryRun);

        $prefix = $dryRun ? '[DRY-RUN] ' : '';
        $this->info(sprintf(
            '%sTanggal acuan: %s | Acara dicek: %d | Cocok jadwal H-N: %d | Terkirim: %d | Dilewati: %d | Gagal: %d',
            $prefix,
            $today->toDateString(),
            $result['events_checked'],
            $result['events_matched'],
            $result['sent'],
            $result['skipped'],
            $result['failed']
        ));

        return $result['failed'] > 0 ? Command::FAILURE : Command::SUCCESS;
    }
}
