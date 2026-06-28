<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('presences', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pegawai_id')->constrained('pegawais')->onDelete('cascade');
        $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade');
        $table->decimal('lat_absen', 10, 8);
        $table->decimal('lng_absen', 11, 8);
        $table->text('image_path');
        $table->timestamp('waktu_absen');
        $table->timestamp('waktu_sync')->useCurrent();
        $table->boolean('is_offline')->default(false);
        $table->enum('status_validasi', ['Approved', 'Pending', 'Rejected', 'Izin', 'Sakit'])->default('Pending');
        $table->string('keterangan')->nullable();
        $table->timestamps();
        $table->string('status_kehadiran', 50)->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presences');
    }
};
