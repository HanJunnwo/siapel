<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('jenis', ['apel', 'hari_penting', 'harian']);
            $table->date('tanggal');
            $table->timestamp('checked_in_at');
            $table->string('foto_path')->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('jarak_meter', 8, 2);
            $table->foreignId('important_day_id')->nullable()->constrained('important_days')->onDelete('set null');
            $table->timestamps();
            $table->unique(['user_id', 'jenis', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
