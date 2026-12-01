<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // # MENAMBAHKAN WAKTU MULAI SETIAP PC
    public function up(): void
    {
        Schema::table('detail_penyewaan', function (Blueprint $table) {
            $table->timestamp('waktu_mulai')->nullable();
        });
    }

    // # MENGHAPUS WAKTU MULAI SETIAP PC
    public function down(): void
    {
        Schema::table('detail_penyewaan', function (Blueprint $table) {
            $table->dropColumn('waktu_mulai');
        });
    }
};
