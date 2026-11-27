<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    // # ATRIBUT MODEL
    protected $table = 'pembayaran';

    protected $primaryKey = 'idpembayaran';

    public $timestamps = false;

    // # ATRIBUT YANG DAPAT DIISI
    protected $fillable = [
        'penyewaan_idpenyewaan',
        'tgl_pembayaran',
        'jumlah_bayar',
        'status_pembayaran',
        'diverifikasi_oleh',
        'waktu_verifikasi',
        'alasan_penolakan',
    ];

    // # KONVERSI TIPE DATA
    protected function casts(): array
    {
        return [
            'tgl_pembayaran' => 'datetime',
            'jumlah_bayar' => 'decimal:2',
            'waktu_verifikasi' => 'datetime',
        ];
    }

    // # RELASI KE PENYEWAAN
    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(
            Penyewaan::class,
            'penyewaan_idpenyewaan',
            'idpenyewaan'
        );
    }

    // # RELASI KE ADMIN YANG MEMVERIFIKASI
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'diverifikasi_oleh'
        );
    }
}
