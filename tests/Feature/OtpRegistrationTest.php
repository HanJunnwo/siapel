<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OtpRegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        Schema::dropIfExists('users');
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
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function test_send_otp_rejects_invalid_phone_numbers(): void
    {
        $this->postJson(route('register.send-otp'), [
            'no_hp' => '0812-3456-abc',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['no_hp']);

        $this->postJson(route('register.send-otp'), [
            'no_hp' => '07123456789',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['no_hp']);

        $this->postJson(route('register.send-otp'), [
            'no_hp' => '0812345678', // hanya 8 digit setelah 08
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['no_hp']);

        $this->postJson(route('register.send-otp'), [
            'no_hp' => '08123456789012', // 12 digit setelah 08 (melebihi 11)
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['no_hp']);
    }

    public function test_send_otp_returns_error_when_gateway_not_configured_and_never_exposes_otp(): void
    {
        config(['services.otp.driver' => 'fonnte', 'services.otp.token' => '']);

        $res = $this->postJson(route('register.send-otp'), [
            'no_hp' => '081234567890',
        ]);

        $res->assertStatus(503)
            ->assertJson(['success' => false])
            ->assertJsonMissingPath('dev_otp');

        $this->assertNull(Cache::get('otp_register_081234567890'));
        $this->assertFalse(Cache::has('otp_cooldown_081234567890'));
    }

    public function test_send_otp_sends_to_gateway_without_exposing_dev_otp_and_allows_registration(): void
    {
        config([
            'services.otp.driver' => 'fonnte',
            'services.otp.url' => 'https://api.fonnte.com/send',
            'services.otp.token' => 'test-token-123',
        ]);

        Http::fake([
            'api.fonnte.com/*' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        $res = $this->postJson(route('register.send-otp'), [
            'no_hp' => '081234567890',
        ]);

        $res->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonMissingPath('dev_otp');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->hasHeader('Authorization', 'test-token-123')
                && $request['target'] === '6281234567890'
                && str_contains($request['message'], 'Kode OTP registrasi SIAPEL');
        });

        $cachedOtp = Cache::get('otp_register_081234567890');
        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $cachedOtp);

        $registerRes = $this->post(route('register.pegawai'), [
            'tipe_user' => 'pegawai',
            'name' => 'Test Pegawai',
            'nip' => '199501012025011001',
            'email' => 'pegawai.otp@test.com',
            'no_hp' => '081234567890',
            'otp' => $cachedOtp,
            'bidang' => 'Bidang Sekretariat',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerRes->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('users', [
            'nip' => '199501012025011001',
            'no_hp' => '081234567890',
        ]);
    }

    public function test_send_otp_handles_gateway_failure_without_setting_cooldown(): void
    {
        config([
            'services.otp.driver' => 'fonnte',
            'services.otp.url' => 'https://api.fonnte.com/send',
            'services.otp.token' => 'bad-token',
        ]);

        Http::fake([
            'api.fonnte.com/*' => Http::response(['status' => false, 'reason' => 'invalid token'], 200),
        ]);

        $res = $this->postJson(route('register.send-otp'), [
            'no_hp' => '081299988877',
        ]);

        $res->assertStatus(502)
            ->assertJson(['success' => false]);

        $this->assertFalse(Cache::has('otp_cooldown_081299988877'));
    }
}
