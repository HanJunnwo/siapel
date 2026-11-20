<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class InternCleanupService
{
    /**
     * Hapus pemagang yang masa magangnya sudah berakhir.
     * Menghapus foto absensi dari storage dan records dari database.
     *
     * @return int jumlah pemagang yang dihapus
     */
    public function cleanup(): int
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();

        $expiredInterns = User::where('tipe_user', 'pemagang')
            ->whereNotNull('tanggal_selesai_magang')
            ->whereDate('tanggal_selesai_magang', '<', $today)
            ->get();

        if ($expiredInterns->isEmpty()) {
            return 0;
        }

        $count = 0;

        foreach ($expiredInterns as $intern) {
            try {
                // Hapus foto absensi dari storage
                $this->deleteInternPhotos($intern);

                $internName = $intern->name;
                $internId   = $intern->id;

                // Hapus user (cascade akan hapus attendances)
                $intern->delete();

                Log::info("InternCleanupService: Pemagang dihapus", [
                    'id'                     => $internId,
                    'name'                   => $internName,
                    'tanggal_selesai_magang' => $intern->tanggal_selesai_magang,
                ]);

                $count++;
            } catch (\Throwable $e) {
                Log::error("InternCleanupService: Gagal menghapus pemagang ID {$intern->id}", [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $count;
    }

    /**
     * Hapus semua foto absensi milik seorang pemagang dari storage.
     */
    private function deleteInternPhotos(User $intern): void
    {
        $attendances = $intern->attendances()->whereNotNull('foto_path')->get();

        foreach ($attendances as $attendance) {
            if ($attendance->foto_path && Storage::disk('public')->exists($attendance->foto_path)) {
                Storage::disk('public')->delete($attendance->foto_path);
            }
        }

        // Hapus folder jika ada
        $folderPath = "absensi/{$intern->id}";
        if (Storage::disk('public')->exists($folderPath)) {
            Storage::disk('public')->deleteDirectory($folderPath);
        }
    }
}
