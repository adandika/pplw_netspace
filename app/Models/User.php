<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // # ATRIBUT MODEL
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
    ];

    // # ATRIBUT YANG DISEMBUNYIKAN
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // # CASTING ATRIBUT
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // # RELASI DENGAN ROLES
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}
