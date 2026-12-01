<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_penyewaan', function (Blueprint $table) {
            $table->decimal('harga_per_jam', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('detail_penyewaan', function (Blueprint $table) {
            $table->dropColumn(['harga_per_jam', 'subtotal']);
        });
    }
};
