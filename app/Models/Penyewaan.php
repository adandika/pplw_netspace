<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyewaan extends Model
{
    // # ATRIBUT MODEL
    protected $table = 'penyewaan';

    protected $primaryKey = 'idpenyewaan';

    public $timestamps = false;

    // # ATRIBUT YANG DAPAT DIISI
    protected $fillable = [
        'kode_penyewaan',
        'tgl_penyewaan',
        'waktu_mulai',
        'durasi',
        'total_biaya',
        'status_penyewaan',
        'user_iduser',
    ];

    // # KONVERSI TIPE DATA
    protected function casts(): array
    {
        return [
            'tgl_penyewaan' => 'datetime',
            'waktu_mulai' => 'datetime',
            'durasi' => 'integer',
            'total_biaya' => 'decimal:2',
        ];
    }

    // # RELASI KE USER
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_iduser'
        );
    }

    // # RELASI KE PEMBAYARAN
    public function pembayaran(): HasOne
    {
        return $this->hasOne(
            Pembayaran::class,
            'penyewaan_idpenyewaan',
            'idpenyewaan'
        );
    }
    // # RELASI KE DETAIL PENYEWAAN
public function detailPenyewaan(): HasMany
{
    return $this->hasMany(
        DetailPenyewaan::class,
        'penyewaan_idpenyewaan',
        'idpenyewaan'
    );
}
}
