<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('presences', function (Blueprint $table) {
            $table->string('ip_address')->nullable()->after('status_kehadiran');
            $table->text('user_agent')->nullable()->after('ip_address');
            $table->decimal('lat_pulang', 10, 8)->nullable()->after('lng_absen');
            $table->decimal('lng_pulang', 11, 8)->nullable()->after('lat_pulang');
        });
    }

    public function down()
    {
        Schema::table('presences', function (Blueprint $table) {
            $table->dropColumn(['ip_address', 'user_agent', 'lat_pulang', 'lng_pulang']);
        });
    }
};