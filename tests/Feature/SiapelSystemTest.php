<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\ImportantDay;
use App\Models\User;
use App\Services\InternCleanupService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiapelSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Default Settings
        AppSetting::set('kantor_lat', '3.5952');
        AppSetting::set('kantor_lng', '98.6722');
        AppSetting::set('radius_maksimal', '50');
        AppSetting::set('jam_absen_harian_mulai', '08:00');
        AppSetting::set('jam_absen_harian_selesai', '09:00');
        AppSetting::set('apel_jam_mulai', '07:30');
        AppSetting::set('apel_jam_selesai', '08:00');
        AppSetting::set('kode_akses_pegawai', 'KOMINFO2026');
    }

    /**
     * Test: Login Multi-Identifier (Email, NIP, NIM).
     */
    public function test_multi_identifier_login(): void
    {
        $admin = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'bidang'   => 'Admin',
            'role'     => 'admin',
            'password' => Hash::make('secret123'),
        ]);

        $pegawai = User::create([
            'name'      => 'Pegawai Test',
            'nip'       => '199001012020011001',
            'bidang'    => 'Aptika',
            'role'      => 'user',
            'tipe_user' => 'pegawai',
            'password'  => Hash::make('secret123'),
        ]);

        $pemagang = User::create([
            'name'                    => 'Pemagang Test',
            'nim_nisn'                => 'NIM12345',
            'asal_sekolah'            => 'USU',
            'bidang'                  => 'IKP',
            'role'                    => 'user',
            'tipe_user'               => 'pemagang',
            'tanggal_mulai_magang'    => Carbon::today()->subDays(10),
            'tanggal_selesai_magang'  => Carbon::today()->addDays(20),
            'password'                => Hash::make('secret123'),
        ]);

        // Login Admin
        $resAdmin = $this->post('/login', ['login' => 'admin@test.com', 'password' => 'secret123']);
        $resAdmin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->post('/logout');

        // Login Pegawai dengan NIP
        $resPegawai = $this->post('/login', ['login' => '199001012020011001', 'password' => 'secret123']);
        $resPegawai->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($pegawai);
        $this->post('/logout');

        // Login Pemagang dengan NIM
        $resPemagang = $this->post('/login', ['login' => 'NIM12345', 'password' => 'secret123']);
        $resPemagang->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($pemagang);
    }

    /**
     * Test: Registrasi Pegawai menolak kode akses yang salah.
     */
    public function test_pegawai_registration_requires_valid_access_code(): void
    {
        // Kode salah
        $resWrong = $this->post('/register/pegawai', [
            'name'                  => 'ASN Baru',
            'nip'                   => '199202022022021002',
            'bidang'                => 'E-Government',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'kode_akses'            => 'KODE_SALAH',
        ]);
        $resWrong->assertSessionHasErrors('kode_akses');
        $this->assertDatabaseMissing('users', ['nip' => '199202022022021002']);

        // Kode benar
        $resSuccess = $this->post('/register/pegawai', [
            'name'                  => 'ASN Baru',
            'nip'                   => '199202022022021002',
            'bidang'                => 'E-Government',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'kode_akses'            => 'KOMINFO2026',
        ]);
        $resSuccess->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('users', [
            'nip'       => '199202022022021002',
            'tipe_user' => 'pegawai',
            'role'      => 'user',
        ]);
    }

    /**
     * Test: Pegawai tidak boleh melakukan absen harian.
     */
    public function test_pegawai_cannot_do_daily_attendance(): void
    {
        $pegawai = User::create([
            'name'      => 'ASN Aptika',
            'nip'       => '199101012021011001',
            'bidang'    => 'Aptika',
            'role'      => 'user',
            'tipe_user' => 'pegawai',
            'password'  => Hash::make('password'),
        ]);

        $this->actingAs($pegawai);

        $response = $this->postJson('/user/absen', [
            'jenis'     => 'harian',
            'latitude'  => 3.5952,
            'longitude' => 98.6722,
            'foto'      => 'data:image/webp;base64,UklGRkAAAABXRUJQVlA4IDQAAADwAQCdASoBAAEAAkA4JaQAA3AA/vuUAAA=',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('attendances', [
            'user_id' => $pegawai->id,
            'jenis'   => 'harian',
        ]);
    }

    /**
     * Test: Validasi Geofencing Haversine Backend menolak jika di luar radius.
     */
    public function test_geofencing_backend_rejects_out_of_radius(): void
    {
        // Set waktu simulasi hari Senin 07:45 WIB (waktu apel aktif)
        Carbon::setTestNow(Carbon::parse('next Monday 07:45:00', 'Asia/Jakarta'));

        $pegawai = User::create([
            'name'      => 'ASN Medan',
            'nip'       => '199303032023031003',
            'bidang'    => 'IKP',
            'role'      => 'user',
            'tipe_user' => 'pegawai',
            'password'  => Hash::make('password'),
        ]);

        $this->actingAs($pegawai);

        // Koordinat kantor: 3.5952, 98.6722
        // Koordinat user jauh: 3.6500, 98.7000 (> 5km)
        $response = $this->postJson('/user/absen', [
            'jenis'     => 'apel',
            'latitude'  => 3.6500,
            'longitude' => 98.7000,
            'foto'      => 'data:image/webp;base64,UklGRkAAAABXRUJQVlA4IDQAAADwAQCdASoBAAEAAkA4JaQAA3AA/vuUAAA=',
        ]);

        $response->assertStatus(422);
        $response->assertJsonFragment(['success' => false]);
        $this->assertDatabaseMissing('attendances', ['user_id' => $pegawai->id]);

        // Koordinat dalam radius (selisih sangat kecil ~5 meter)
        $responseValid = $this->postJson('/user/absen', [
            'jenis'     => 'apel',
            'latitude'  => 3.59521,
            'longitude' => 98.67221,
            'foto'      => 'data:image/webp;base64,UklGRkAAAABXRUJQVlA4IDQAAADwAQCdASoBAAEAAkA4JaQAA3AA/vuUAAA=',
        ]);

        $responseValid->assertStatus(200);
        $responseValid->assertJsonFragment(['success' => true]);
        $this->assertDatabaseHas('attendances', [
            'user_id' => $pegawai->id,
            'jenis'   => 'apel',
        ]);

        Carbon::setTestNow(); // reset
    }

    /**
     * Test: Auto-delete pemagang selesai masa magang.
     */
    public function test_expired_intern_cleanup(): void
    {
        Storage::fake('public');

        $internExpired = User::create([
            'name'                    => 'Intern Selesai',
            'nim_nisn'                => 'EXP001',
            'asal_sekolah'            => 'Politeknik',
            'bidang'                  => 'Aptika',
            'role'                    => 'user',
            'tipe_user'               => 'pemagang',
            'tanggal_mulai_magang'    => Carbon::today()->subMonths(3),
            'tanggal_selesai_magang'  => Carbon::today()->subDay(), // Kemarin (sudah selesai)
            'password'                => Hash::make('password'),
        ]);

        // Buat file foto fake
        $photoPath = "absensi/{$internExpired->id}/test_photo.webp";
        Storage::disk('public')->put($photoPath, 'fake image content');

        Attendance::create([
            'user_id'       => $internExpired->id,
            'jenis'         => 'harian',
            'tanggal'       => Carbon::yesterday(),
            'checked_in_at' => Carbon::yesterday()->setTime(8, 15),
            'foto_path'     => $photoPath,
            'latitude'      => 3.5952,
            'longitude'     => 98.6722,
            'jarak_meter'   => 10.0,
        ]);

        $this->assertTrue(Storage::disk('public')->exists($photoPath));

        // Jalankan cleanup
        $cleanupService = app(InternCleanupService::class);
        $deleted = $cleanupService->cleanup();

        $this->assertEquals(1, $deleted);
        $this->assertDatabaseMissing('users', ['id' => $internExpired->id]);
        $this->assertDatabaseMissing('attendances', ['user_id' => $internExpired->id]);
        $this->assertFalse(Storage::disk('public')->exists($photoPath));
    }

    /**
     * Test: Pengaturan sistem tema (dark/light) update.
     */
    public function test_admin_can_update_theme_setting(): void
    {
        $admin = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'bidang'   => 'Admin',
            'role'     => 'admin',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.pengaturan.update'), [
            'kantor_lat'               => '3.5952',
            'kantor_lng'               => '98.6722',
            'radius_maksimal'          => 50,
            'jam_absen_harian_mulai'   => '08:00',
            'jam_absen_harian_selesai' => '09:00',
            'apel_jam_mulai'           => '07:30',
            'apel_jam_selesai'         => '08:00',
            'kode_akses_pegawai'       => 'KOMINFO2026',
            'tema_sistem'              => 'light',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('light', AppSetting::get('tema_sistem'));

        // Test switch back to dark
        $this->actingAs($admin)->post(route('admin.pengaturan.update'), [
            'kantor_lat'               => '3.5952',
            'kantor_lng'               => '98.6722',
            'radius_maksimal'          => 50,
            'jam_absen_harian_mulai'   => '08:00',
            'jam_absen_harian_selesai' => '09:00',
            'apel_jam_mulai'           => '07:30',
            'apel_jam_selesai'         => '08:00',
            'kode_akses_pegawai'       => 'KOMINFO2026',
            'tema_sistem'              => 'dark',
        ]);

        $this->assertEquals('dark', AppSetting::get('tema_sistem'));
    }
}
