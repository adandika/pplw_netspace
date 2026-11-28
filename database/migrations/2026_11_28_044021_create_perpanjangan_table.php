<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perpanjangan', function (Blueprint $table) {
            $table->id('idperpanjangan');
            $table->date('tgl_perpanjangan');
            $table->unsignedInteger('tambah_durasi');
            $table->decimal('biaya_tambahan', 12, 2);
            $table->string('status_perpanjangan', 20)->default('menunggu');

            $table->foreignId('diajukan_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('diproses_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('waktu_pengajuan')->useCurrent();
            $table->timestamp('waktu_proses')->nullable();
            $table->string('catatan_admin', 255)->nullable();

            $table->unsignedBigInteger('penyewaan_idpenyewaan');

            $table->foreign('penyewaan_idpenyewaan')
                ->references('idpenyewaan')
                ->on('penyewaan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perpanjangan');
    }
};
