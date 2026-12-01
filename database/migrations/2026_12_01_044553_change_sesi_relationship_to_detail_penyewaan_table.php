<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sesi', function (Blueprint $table) {
            $table->dropForeign(['penyewaan_idpenyewaan']);
            $table->dropColumn('penyewaan_idpenyewaan');

            $table->unsignedBigInteger(
                'detail_penyewaan_iddetail_penyewaan'
            );

            $table->unique(
                'detail_penyewaan_iddetail_penyewaan'
            );

            $table->foreign(
                'detail_penyewaan_iddetail_penyewaan'
            )
                ->references('iddetail_penyewaan')
                ->on('detail_penyewaan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sesi', function (Blueprint $table) {
            $table->dropForeign([
                'detail_penyewaan_iddetail_penyewaan'
            ]);

            $table->dropUnique([
                'detail_penyewaan_iddetail_penyewaan'
            ]);

            $table->dropColumn(
                'detail_penyewaan_iddetail_penyewaan'
            );

            $table->unsignedBigInteger('penyewaan_idpenyewaan');

            $table->foreign('penyewaan_idpenyewaan')
                ->references('idpenyewaan')
                ->on('penyewaan')
                ->restrictOnDelete();
        });
    }
};
