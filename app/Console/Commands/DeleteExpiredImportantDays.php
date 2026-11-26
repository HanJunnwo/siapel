<?php

namespace App\Console\Commands;

use App\Models\ImportantDay;
use Illuminate\Console\Command;

class DeleteExpiredImportantDays extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'events:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Hapus otomatis seluruh jadwal hari penting yang sudah lewat dari hari ini atau sudah berakhir jamnya';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Memeriksa jadwal hari penting yang sudah lewat dari hari ini...');

        $deleted = ImportantDay::purgePastEvents();

        if ($deleted > 0) {
            $this->info("Berhasil menghapus {$deleted} jadwal hari penting yang sudah lewat/berakhir.");
        } else {
            $this->info('Tidak ada jadwal hari penting kedaluwarsa yang perlu dihapus.');
        }

        return Command::SUCCESS;
    }
}
