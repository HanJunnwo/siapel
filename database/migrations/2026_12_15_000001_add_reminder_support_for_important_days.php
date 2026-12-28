<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('important_days', 'reminder_days')) {
            Schema::table('important_days', function (Blueprint $table) {
                $table->string('reminder_days', 20)->nullable()->default('1')->after('keterangan');
            });
        }

        if (!Schema::hasTable('important_day_reminders')) {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('important_day_reminders');

        if (Schema::hasColumn('important_days', 'reminder_days')) {
            Schema::table('important_days', function (Blueprint $table) {
                $table->dropColumn('reminder_days');
            });
        }
    }
};
