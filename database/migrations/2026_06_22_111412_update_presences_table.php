<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('presences', function (Blueprint $table) {
            // Tambah kolom buat ngebedain absen masuk atau pulang
            $table->enum('jenis_absen', ['Masuk', 'Pulang'])->after('schedule_id');
        });
    }

    public function down()
    {
        Schema::table('presences', function (Blueprint $table) {
            $table->dropColumn('jenis_absen');
        });
    }
};
