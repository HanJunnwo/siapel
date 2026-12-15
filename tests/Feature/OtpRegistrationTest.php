<?php

namespace Tests\Feature;

use App\Mail\RegisterOtpMail;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OtpRegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        Schema::dropIfExists('app_settings');
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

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

    public function test_register_page_hides_phone_otp_and_shows_email_otp_by_default(): void
    {
        config(['services.otp.channel' => 'email']);

        $res = $this->get(route('register'));
        $res->assertOk()
            ->assertSee('Kode OTP Email')
            ->assertDontSee('Nomor HP (WhatsApp / SMS)');
    }

    public function test_email_otp_sends_mail_without_exposing_otp_and_registers_user(): void
    {
        config(['services.otp.channel' => 'email']);
        Mail::fake();

        $res = $this->postJson(route('register.send-otp'), [
            'email' => 'User.Test@Example.com',
        ]);

        $res->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonMissingPath('dev_otp');

        $normalizedEmail = 'user.test@example.com';
        $cachedOtp = Cache::get('otp_register_email_' . sha1($normalizedEmail));
        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $cachedOtp);

        Mail::assertSent(RegisterOtpMail::class, function (RegisterOtpMail $mail) use ($normalizedEmail, $cachedOtp) {
            return $mail->hasTo($normalizedEmail) && $mail->otp === $cachedOtp;
        });

        $registerRes = $this->post(route('register.pegawai'), [
            'tipe_user' => 'pegawai',
            'name' => 'Pegawai Email OTP',
            'nip' => '199501012025011002',
            'email' => 'User.Test@Example.com',
            'otp' => $cachedOtp,
            'bidang' => 'Bidang Sekretariat',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerRes->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('users', [
            'nip' => '199501012025011002',
            'email' => 'user.test@example.com',
        ]);
    }

    public function test_email_otp_rejects_already_registered_email(): void
    {
        config(['services.otp.channel' => 'email']);
        User::create([
            'name' => 'Existing User',
            'email' => 'taken@example.com',
            'bidang' => 'Bidang IKP',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'tipe_user' => 'pegawai',
        ]);

        $this->postJson(route('register.send-otp'), [
            'email' => 'taken@example.com',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['email']);
    }

    public function test_phone_otp_remains_working_when_channel_switched_to_phone(): void
    {
        config([
            'services.otp.channel' => 'phone',
            'services.otp.driver' => 'fonnte',
            'services.otp.url' => 'https://api.fonnte.com/send',
            'services.otp.token' => 'test-token-123',
        ]);

        $this->postJson(route('register.send-otp'), [
            'no_hp' => '0812345678', // hanya 8 digit setelah 08
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['no_hp']);

        Http::fake([
            'api.fonnte.com/*' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        $res = $this->postJson(route('register.send-otp'), [
            'no_hp' => '081234567890',
        ]);

        $res->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonMissingPath('dev_otp');

        $cachedOtp = Cache::get('otp_register_081234567890');
        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $cachedOtp);
    }
}
