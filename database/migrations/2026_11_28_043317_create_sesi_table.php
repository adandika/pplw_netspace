<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi', function (Blueprint $table) {
            $table->id('idsesi');
            $table->timestamp('waktu_checkin');
            $table->timestamp('waktu_checkout')->nullable();
            $table->string('status_sesi', 20)->default('aktif');

            $table->foreignId('checkout_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('checkin_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->unsignedBigInteger('penyewaan_idpenyewaan');

            $table->foreign('penyewaan_idpenyewaan')
                ->references('idpenyewaan')
                ->on('penyewaan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi');
    }
};
