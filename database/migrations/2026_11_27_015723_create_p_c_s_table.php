<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('p_c_s', function (Blueprint $table) {
            $table->increments('idpc');
            $table->string('nama_pc', 45);
            $table->string('spesifikasi', 200);
            $table->decimal('harga_per_jam', 10, 2);
            $table->char('status', 1)->default('1');
            $table->timestamps();

            $table->unsignedBigInteger('kategori_pc_idkategori_pc');
            $table->unsignedInteger('area_warnet_idarea_warnet');

            $table->foreign('kategori_pc_idkategori_pc')
                ->references('idkategori_pc')->on('kategori_pc')
                ->onDelete('cascade');

            $table->foreign('area_warnet_idarea_warnet')
                ->references('idarea_warnet')->on('area_warnets')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p_c_s');
    }
};
