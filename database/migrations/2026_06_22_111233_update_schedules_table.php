<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Hapus kolom shift_type lama
            $table->dropColumn('shift_type'); 
            
            // Tambah relasi ke tabel shifts (wajib taruh di bawah/after kolom tertentu kalau mau rapi, tapi gini aja udah cukup)
            $table->foreignId('shift_id')->nullable()->constrained('shifts')->onDelete('set null');
            
            // Tambah status untuk merge kotak di rekap
            $table->enum('status_kehadiran', ['Hadir', 'Sakit', 'Izin', 'Cuti', 'Libur', 'Alpha'])->default('Hadir');
        });
    }

    public function down()
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Drop foreign key dan kolom baru kalau di-rollback
            $table->dropForeign(['shift_id']);
            $table->dropColumn('shift_id');
            $table->dropColumn('status_kehadiran');
            
            // Balikin kolom lama
            $table->tinyInteger('shift_type')->default(1);
        });
    }
};
