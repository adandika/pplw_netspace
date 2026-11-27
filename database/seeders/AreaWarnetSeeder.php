<?php

namespace Database\Seeders;

use App\Models\AreaWarnet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AreaWarnetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $areas = [
            ['nama_area' => 'Regular Zone (Lantai 1)'],
            ['nama_area' => 'VIP Room (Lantai 2)'],
            ['nama_area' => 'Smoking Area'],
        ];

        foreach ($areas as $area) {
            AreaWarnet::create($area);
        }
    }
}
