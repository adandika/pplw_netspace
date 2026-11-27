<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    // # PASSWORD DEFAULT FACTORY
    protected static ?string $password;

    // # DATA DEFAULT PENGGUNA
    public function definition(): array
    {
        // Mengambil ID role Customer.
        $role = Role::where('nama_role', 'customer')->firstOrFail();

        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role_id' => $role->id,
            'remember_token' => Str::random(10),
        ];
    }

    // # MEMBUAT EMAIL BELUM TERVERIFIKASI
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
