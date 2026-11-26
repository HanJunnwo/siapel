<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->index('user_id', 'attendances_user_id_index');
            $table->dropUnique('attendances_user_id_jenis_tanggal_unique');
            $table->unique(['user_id', 'jenis', 'tanggal', 'important_day_id'], 'attendances_user_jenis_tanggal_hp_unique');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->unique(['user_id', 'jenis', 'tanggal'], 'attendances_user_id_jenis_tanggal_unique');
            $table->dropUnique('attendances_user_jenis_tanggal_hp_unique');
            $table->dropIndex('attendances_user_id_index');
        });
    }
};
