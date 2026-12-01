<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenyewaan extends Model
{
    protected $table = 'detail_penyewaan';

    protected $primaryKey = 'iddetail_penyewaan';

    public $timestamps = false;

    protected $fillable = [
        'penyewaan_idpenyewaan',
        'pc_idpc',
        'harga_per_jam',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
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
}
