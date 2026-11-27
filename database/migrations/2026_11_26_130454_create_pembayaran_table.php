<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // # MEMBUAT TABEL PEMBAYARAN
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('idpembayaran');

            $table->unsignedBigInteger('penyewaan_idpenyewaan')->unique();

            $table->foreign('penyewaan_idpenyewaan')
                ->references('idpenyewaan')
                ->on('penyewaan')
                ->restrictOnDelete();

            $table->timestamp('tgl_pembayaran')->nullable();

            $table->decimal('jumlah_bayar', 12, 2);

            $table->string('status_pembayaran', 20)
                ->default('menunggu');

            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('waktu_verifikasi')->nullable();
        });
    }

    // # MENGHAPUS TABEL PEMBAYARAN
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
