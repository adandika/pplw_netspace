<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PC;

class PCSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataPC = [
            [
                'nama_pc'                   => 'PC-REG-01',
                'spesifikasi'               => 'Intel Core i5-12400F, RAM 16GB, RTX 3060 12GB, Monitor 144Hz',
                'harga_per_jam'             => 8000.00,
                'status'                    => '1',
                'kategori_pc_idkategori_pc' => 2,
                'area_warnet_idarea_warnet' => 1,
            ],
            [
                'nama_pc'                   => 'PC-REG-02',
                'spesifikasi'               => 'Intel Core i5-12400F, RAM 16GB, RTX 3060 12GB, Monitor 144Hz',
                'harga_per_jam'             => 8000.00,
                'status'                    => '1',
                'kategori_pc_idkategori_pc' => 2,
                'area_warnet_idarea_warnet' => 1,
            ],
            [
                'nama_pc'                   => 'PC-VIP-01',
                'spesifikasi'               => 'Intel Core i7-13700K, RAM 32GB, RTX 4070 Ti, Monitor 240Hz',
                'harga_per_jam'             => 15000.00,
                'status'                    => '1',
                'kategori_pc_idkategori_pc' => 3,
                'area_warnet_idarea_warnet' => 2,
            ],
        ];

        foreach ($dataPC as $pc) {
            PC::create($pc);
        }
    }
}
