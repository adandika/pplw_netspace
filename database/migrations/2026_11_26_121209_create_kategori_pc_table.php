<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // # MEMBUAT TABEL KATEGORI PC
    public function up(): void
    {
        Schema::create('kategori_pc', function (Blueprint $table) {
            $table->id('idkategori_pc');
            $table->string('nama_kategori', 45)->unique();
        });
    }

    // # MENGHAPUS TABEL KATEGORI PC
    public function down(): void
    {
        Schema::dropIfExists('kategori_pc');
    }
};
