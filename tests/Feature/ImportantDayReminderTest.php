<?php

namespace Tests\Feature;

use App\Mail\ImportantDayReminderMail;
use App\Models\ImportantDay;
use App\Models\ImportantDayReminder;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ImportantDayReminderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('important_day_reminders');
        Schema::dropIfExists('important_days');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('users');

        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('no_hp', 20)->nullable();
            $table->string('nip')->nullable()->unique();
            $table->string('nim_nisn')->nullable();
            $table->string('nomor_kontrak', 50)->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->string('instansi_asal', 100)->nullable();
            $table->string('bidang');
            $table->string('posisi_ahli', 100)->nullable();
            $table->string('role')->default('user');
            $table->string('tipe_user', 30)->nullable();
            $table->date('tanggal_mulai_magang')->nullable();
            $table->date('tanggal_selesai_magang')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('important_days', function (Blueprint $table) {
            $table->id();
            $table->string('nama_acara');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('target_user')->default('semua');
            $table->text('keterangan')->nullable();
            $table->string('reminder_days', 20)->nullable()->default('1');
            $table->timestamps();
        });

        Schema::create('important_day_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('important_day_id')->constrained('important_days')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('days_before')->default(1);
            $table->timestamp('sent_at');
            $table->timestamps();
            $table->unique(['important_day_id', 'user_id', 'days_before'], 'important_day_user_days_unique');
        });
    }

    public function test_scheduler_sends_h2_and_h1_reminders_without_duplicates(): void
    {
        Mail::fake();

        User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@kominfo.go.id',
            'bidang' => 'Admin',
            'role' => 'admin',
            'password' => Hash::make('secret'),
        ]);

        $pegawai = User::create([
            'name' => 'Pegawai ASN',
            'email' => 'pegawai@test.com',
            'nip' => '199001012020011001',
            'bidang' => 'Aptika',
            'role' => 'user',
            'tipe_user' => 'pegawai',
            'password' => Hash::make('secret'),
        ]);

        $pemagangAktif = User::create([
            'name' => 'Pemagang Aktif',
            'email' => 'magang@test.com',
            'nim_nisn' => '123456',
            'bidang' => 'IKP',
            'role' => 'user',
            'tipe_user' => 'pemagang',
            'tanggal_mulai_magang' => '2026-10-01',
            'tanggal_selesai_magang' => '2026-12-01',
            'password' => Hash::make('secret'),
        ]);

        User::create([
            'name' => 'Pemagang Selesai',
            'email' => 'expired@test.com',
            'nim_nisn' => '654321',
            'bidang' => 'IKP',
            'role' => 'user',
            'tipe_user' => 'pemagang',
            'tanggal_mulai_magang' => '2026-09-01',
            'tanggal_selesai_magang' => '2026-11-05', // selesai sebelum 10 Nov
            'password' => Hash::make('secret'),
        ]);

        User::create([
            'name' => 'Pegawai Tanpa Email',
            'email' => null,
            'nip' => '199001012020011099',
            'bidang' => 'Sekretariat',
            'role' => 'user',
            'tipe_user' => 'pegawai',
            'password' => Hash::make('secret'),
        ]);

        $event = ImportantDay::create([
            'nama_acara' => 'Upacara Hari Pahlawan',
            'tanggal' => '2026-11-10',
            'jam_mulai' => '07:30',
            'jam_selesai' => '08:30',
            'target_user' => 'semua',
            'keterangan' => 'Pakaian KORPRI Lengkap',
            'reminder_days' => '2,1',
        ]);

        // Tanggal 8 November 2026 -> H-2
        $this->artisan('events:send-reminders', ['--date' => '2026-11-08'])->assertSuccessful();

        Mail::assertSent(ImportantDayReminderMail::class, 2);
        Mail::assertSent(ImportantDayReminderMail::class, fn ($mail) => $mail->hasTo($pegawai->email) && $mail->daysBefore === 2);
        Mail::assertSent(ImportantDayReminderMail::class, fn ($mail) => $mail->hasTo($pemagangAktif->email) && $mail->daysBefore === 2);

        // Jalankan ulang di tanggal 8 -> tidak boleh mengirim dobel
        $this->artisan('events:send-reminders', ['--date' => '2026-11-08'])->assertSuccessful();
        Mail::assertSent(ImportantDayReminderMail::class, 2);

        // Tanggal 9 November 2026 -> H-1
        $this->artisan('events:send-reminders', ['--date' => '2026-11-09'])->assertSuccessful();
        Mail::assertSent(ImportantDayReminderMail::class, 4);
        Mail::assertSent(ImportantDayReminderMail::class, fn ($mail) => $mail->hasTo($pegawai->email) && $mail->daysBefore === 1);
        Mail::assertSent(ImportantDayReminderMail::class, fn ($mail) => $mail->hasTo($pemagangAktif->email) && $mail->daysBefore === 1);

        $this->assertEquals(4, ImportantDayReminder::where('important_day_id', $event->id)->count());
    }

    public function test_pegawai_only_event_and_manual_admin_send_reminder(): void
    {
        Mail::fake();

        $admin = User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@kominfo.go.id',
            'bidang' => 'Admin',
            'role' => 'admin',
            'password' => Hash::make('secret'),
        ]);

        $pegawai = User::create([
            'name' => 'Pegawai ASN',
            'email' => 'asn@test.com',
            'nip' => '199001012020011002',
            'bidang' => 'Aptika',
            'role' => 'user',
            'tipe_user' => 'pegawai',
            'password' => Hash::make('secret'),
        ]);

        $pemagang = User::create([
            'name' => 'Pemagang',
            'email' => 'magang2@test.com',
            'nim_nisn' => '998877',
            'bidang' => 'IKP',
            'role' => 'user',
            'tipe_user' => 'pemagang',
            'tanggal_mulai_magang' => '2026-01-01',
            'tanggal_selesai_magang' => '2027-01-01',
            'password' => Hash::make('secret'),
        ]);

        $event = ImportantDay::create([
            'nama_acara' => 'Rapat Dinas Khusus ASN',
            'tanggal' => now('Asia/Jakarta')->addDays(1)->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:00',
            'target_user' => 'pegawai_saja',
            'reminder_days' => '1',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.hari-penting.send-reminder', $event->id))
            ->assertRedirect(route('admin.hari-penting.index'));

        Mail::assertSent(ImportantDayReminderMail::class, 1);
        Mail::assertSent(ImportantDayReminderMail::class, fn ($mail) => $mail->hasTo($pegawai->email));
        Mail::assertNotSent(ImportantDayReminderMail::class, fn ($mail) => $mail->hasTo($pemagang->email));
    }
}
