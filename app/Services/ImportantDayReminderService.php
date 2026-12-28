<?php

namespace App\Services;

use App\Mail\ImportantDayReminderMail;
use App\Models\ImportantDay;
use App\Models\ImportantDayReminder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ImportantDayReminderService
{
    /**
     * Ambil seluruh user non-admin yang berhak menerima pengingat acara & punya email valid.
     *
     * @return Collection<int, User>
     */
    public function eligibleUsers(ImportantDay $event): Collection
    {
        $eventDate = $event->tanggal->toDateString();

        $query = User::where('role', '!=', 'admin')
            ->whereNotNull('email')
            ->where('email', '!=', '');

        if ($event->target_user === 'pegawai_saja') {
            $query->where('tipe_user', 'pegawai');
        } else {
            $query->where(function ($q) {
                $q->whereIn('tipe_user', ['pegawai', 'pemagang', 'ahli_bidang'])
                    ->orWhereNull('tipe_user');
            });
        }

        // Jangan kirim ke pemagang/ahli bidang yang kontraknya sudah selesai sebelum tanggal acara
        $query->where(function ($q) use ($eventDate) {
            $q->whereNull('tanggal_selesai_magang')
                ->orWhereDate('tanggal_selesai_magang', '>=', $eventDate);
        });

        return $query->orderBy('name')->get();
    }

    /**
     * Kirim semua pengingat acara yang jatuh tempo hari ini (H-1, H-2, dst).
     *
     * @return array{events_checked: int, events_matched: int, sent: int, skipped: int, failed: int}
     */
    public function sendDueReminders(?Carbon $today = null, ?int $onlyEventId = null, bool $dryRun = false): array
    {
        $todayDate = ($today ? $today->copy() : Carbon::today('Asia/Jakarta'))->startOfDay();

        $query = ImportantDay::whereDate('tanggal', '>=', $todayDate->toDateString())
            ->orderBy('tanggal', 'asc');

        if ($onlyEventId !== null) {
            $query->where('id', $onlyEventId);
        }

        $events = $query->get();

        $totals = [
            'events_checked' => $events->count(),
            'events_matched' => 0,
            'sent' => 0,
            'skipped' => 0,
            'failed' => 0,
        ];

        foreach ($events as $event) {
            $daysBefore = (int) $todayDate->diffInDays($event->tanggal->copy()->startOfDay(), false);

            if ($daysBefore <= 0 || !in_array($daysBefore, $event->reminder_days_list, true)) {
                continue;
            }

            $totals['events_matched']++;
            $result = $this->sendForEvent($event, $daysBefore, $dryRun);
            $totals['sent'] += $result['sent'];
            $totals['skipped'] += $result['skipped'];
            $totals['failed'] += $result['failed'];
        }

        return $totals;
    }

    /**
     * Kirim pengingat manual dari dashboard Admin untuk sebuah acara mendatang.
     *
     * @return array{sent: int, skipped: int, failed: int, days_before: int}
     */
    public function sendManualNow(ImportantDay $event): array
    {
        $todayDate = Carbon::today('Asia/Jakarta')->startOfDay();
        $daysBefore = max(0, (int) $todayDate->diffInDays($event->tanggal->copy()->startOfDay(), false));

        $result = $this->sendForEvent($event, $daysBefore, false);
        $result['days_before'] = $daysBefore;

        return $result;
    }

    /**
     * Kirim email pengingat untuk satu acara & satu offset H-N, mencegah duplikasi via tabel important_day_reminders.
     *
     * @return array{sent: int, skipped: int, failed: int}
     */
    public function sendForEvent(ImportantDay $event, int $daysBefore, bool $dryRun = false): array
    {
        $users = $this->eligibleUsers($event);
        $alreadySentUserIds = ImportantDayReminder::where('important_day_id', $event->id)
            ->where('days_before', $daysBefore)
            ->pluck('user_id')
            ->all();
        $sentLookup = array_flip($alreadySentUserIds);

        $sent = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($users as $user) {
            if (isset($sentLookup[$user->id])) {
                $skipped++;
                continue;
            }

            if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            if ($dryRun) {
                $sent++;
                continue;
            }

            try {
                Mail::to($user->email)->send(new ImportantDayReminderMail($event, $user, $daysBefore));

                ImportantDayReminder::create([
                    'important_day_id' => $event->id,
                    'user_id' => $user->id,
                    'days_before' => $daysBefore,
                    'sent_at' => now('Asia/Jakarta'),
                ]);

                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                Log::warning("Gagal kirim pengingat acara #{$event->id} ke {$user->email}: " . $e->getMessage());
            }
        }

        return [
            'sent' => $sent,
            'skipped' => $skipped,
            'failed' => $failed,
        ];
    }
}
