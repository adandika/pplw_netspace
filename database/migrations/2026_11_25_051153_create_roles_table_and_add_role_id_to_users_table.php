<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // # MEMBUAT TABEL ROLES DAN RELASI USERS
    public function up(): void
    {
        // Membuat tabel roles.
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_role')->unique();
            $table->timestamps();
        });

        // Menambahkan data role awal.
        DB::table('roles')->insert([
            [
                'nama_role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Mengambil ID setiap role.
        $roles = DB::table('roles')->pluck('id', 'nama_role');

        // Menambahkan role_id pada users.
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')
                ->nullable()
                ->constrained('roles')
                ->restrictOnDelete();
        });

        // Memindahkan role lama ke role_id.
        $users = DB::table('users')->select('id', 'role')->get();

        foreach ($users as $user) {
            $roleName = in_array($user->role, ['admin', 'customer'])
                ? $user->role
                : 'customer';

            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'role_id' => $roles[$roleName],
                ]);
        }

        // Menghapus kolom role lama.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        // Menetapkan role_id sebagai wajib diisi.
        DB::statement('ALTER TABLE users ALTER COLUMN role_id SET NOT NULL');
    }

    // # MEMBATALKAN MIGRATION
    public function down(): void
    {
        // Mengembalikan kolom role lama.
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer');
        });

        // Mengembalikan nama role berdasarkan role_id.
        DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->update([
                'role' => DB::raw('roles.nama_role'),
            ]);

        // Menghapus foreign key dan role_id.
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });

        // Menghapus tabel roles.
        Schema::dropIfExists('roles');
    }
};
