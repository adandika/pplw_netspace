<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // # MEMBUAT TABEL PENYEWAAN
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id('idpenyewaan');

            $table->string('kode_penyewaan', 30)->unique();

            $table->timestamp('tgl_penyewaan')->useCurrent();

            $table->timestamp('waktu_mulai');

            $table->unsignedInteger('durasi');

            $table->decimal('total_biaya', 12, 2);

            $table->string('status_penyewaan', 20)
                ->default('menunggu_pembayaran');

            $table->foreignId('user_iduser')
                ->constrained('users')
                ->restrictOnDelete();
        });
    }

    // # MENGHAPUS TABEL PENYEWAAN
    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
