<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('nama_shift'); // Contoh: "Shift 1", "Shift 2", "Non-Shift"
            $table->time('jam_masuk'); // Contoh: "07:30"
            $table->time('jam_pulang'); // Contoh: "16:00"
            $table->integer('toleransi_telat_masuk')->default(30); // Dalam menit
            $table->integer('toleransi_pulang_cepat')->default(15); // Dalam menit
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('shifts');
    }
};
