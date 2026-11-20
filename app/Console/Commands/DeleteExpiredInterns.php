<?php

namespace App\Console\Commands;

use App\Services\InternCleanupService;
use Illuminate\Console\Command;

class DeleteExpiredInterns extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'interns:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Hapus data pemagang yang masa magangnya sudah berakhir beserta foto absensinya';

    public function __construct(private InternCleanupService $cleanupService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Memeriksa pemagang yang telah selesai masa magangnya...');

        $deleted = $this->cleanupService->cleanup();

        if ($deleted > 0) {
            $this->info("Berhasil menghapus {$deleted} data pemagang yang telah berakhir masa magangnya.");
        } else {
            $this->info('Tidak ada pemagang yang perlu dihapus.');
        }

        return Command::SUCCESS;
    }
}
