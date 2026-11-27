<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriPc;

class KategoriPcSeeder extends Seeder
{
    // # MENAMBAHKAN DATA AWAL KATEGORI PC
    public function run(): void
    {
        $kategoriPcs = [
            'Standard',
            'Gaming',
            'High-End',
        ];

        // # MEMASTIKAN DATA TIDAK DUPLIKAT
        foreach ($kategoriPcs as $kategori) {
            KategoriPc::firstOrCreate([
                'nama_kategori' => $kategori,
            ]);
        }
    }
}
