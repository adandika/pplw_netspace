<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('detail_penyewaan', function (Blueprint $table) {
        $table->id('iddetail_penyewaan');

        $table->unsignedBigInteger('penyewaan_idpenyewaan');
        $table->unsignedInteger('pc_idpc');

        $table->foreign('penyewaan_idpenyewaan')
            ->references('idpenyewaan')
            ->on('penyewaan')
            ->restrictOnDelete();

        $table->foreign('pc_idpc')
            ->references('idpc')
            ->on('p_c_s')
            ->restrictOnDelete();

        $table->unique([
            'penyewaan_idpenyewaan',
            'pc_idpc'
        ]);
    });
}

public function down(): void
{
    Schema::dropIfExists('detail_penyewaan');
}
};
