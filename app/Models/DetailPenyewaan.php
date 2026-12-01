<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetailPenyewaan extends Model
{
    protected $table = 'detail_penyewaan';

    protected $primaryKey = 'iddetail_penyewaan';

    public $timestamps = false;

    protected $fillable = [
        'penyewaan_idpenyewaan',
        'pc_idpc',
        'waktu_mulai',
        'durasi',
        'harga_per_jam',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'durasi' => 'integer',
            'harga_per_jam' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(
            Penyewaan::class,
            'penyewaan_idpenyewaan',
            'idpenyewaan'
        );
    }

    public function pc(): BelongsTo
    {
        return $this->belongsTo(
            PC::class,
            'pc_idpc',
            'idpc'
        );
    }

    public function sesi(): HasOne
    {
        return $this->hasOne(
            Sesi::class,
            'detail_penyewaan_iddetail_penyewaan',
            'iddetail_penyewaan'
        );
    }

    public function perpanjangan(): HasMany
    {
        return $this->hasMany(
            Perpanjangan::class,
            'detail_penyewaan_iddetail_penyewaan',
            'iddetail_penyewaan'
        );
    }
}
