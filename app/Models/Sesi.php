<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sesi extends Model
{
    protected $table = 'sesi';

    protected $primaryKey = 'idsesi';

    public $timestamps = false;

    protected $fillable = [
        'waktu_checkin',
        'waktu_checkout',
        'status_sesi',
        'checkout_oleh',
        'checkin_oleh',
        'detail_penyewaan_iddetail_penyewaan',
    ];

    protected $casts = [
        'waktu_checkin' => 'datetime',
        'waktu_checkout' => 'datetime',
    ];

    public function detailPenyewaan(): BelongsTo
    {
        return $this->belongsTo(
            DetailPenyewaan::class,
            'detail_penyewaan_iddetail_penyewaan',
            'iddetail_penyewaan'
        );
    }
}
