<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    // # MENJALANKAN SEEDER DATABASE
    public function run(): void
    {
        // Membuat role Admin.
        $admin = Role::firstOrCreate([
            'nama_role' => 'admin',
        ]);

        // Membuat role Customer.
        $customer = Role::firstOrCreate([
            'nama_role' => 'customer',
        ]);

        // Membuat akun Admin.
        User::updateOrCreate(
            [
                'email' => 'admin@netspace.test',
            ],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role_id' => $admin->id,
                'email_verified_at' => now(),
            ]
        );

        // Membuat akun Customer.
        User::updateOrCreate(
            [
                'email' => 'customer@netspace.test',
            ],
            [
                'name' => 'Customer NetSpace',
                'username' => 'customer',
                'password' => Hash::make('customer123'),
                'role_id' => $customer->id,
                'email_verified_at' => now(),
            ]
        );

        // # MENJALANKAN SEEDER KATEGORI PC, AREA WARNET, DAN PC
        $this->call([
            AreaWarnetSeeder::class,
            KategoriPcSeeder::class,
            PCSeeder::class,
        ]);
    }
}
