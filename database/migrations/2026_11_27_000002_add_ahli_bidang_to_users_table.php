<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'posisi_ahli')) {
                $table->string('posisi_ahli', 100)->nullable()->after('bidang');
            }
            if (!Schema::hasColumn('users', 'nomor_kontrak')) {
                $table->string('nomor_kontrak', 50)->nullable()->after('nim_nisn');
            }
            if (!Schema::hasColumn('users', 'instansi_asal')) {
                $table->string('instansi_asal', 100)->nullable()->after('asal_sekolah');
            }
        });

        // Pastikan kolom tipe_user bertipe VARCHAR agar fleksibel menerima 'ahli_bidang'
        DB::statement("ALTER TABLE users MODIFY COLUMN tipe_user VARCHAR(30) NULL DEFAULT 'pemagang'");
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['posisi_ahli', 'nomor_kontrak', 'instansi_asal']);
        });

        DB::statement("ALTER TABLE users MODIFY COLUMN tipe_user ENUM('pegawai', 'pemagang') NULL");
    }
};
