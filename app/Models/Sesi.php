<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'penyewaan_idpenyewaan',
    ];

    public function penyewaan()
    {
        return $this->belongsTo(
            Penyewaan::class,
            'penyewaan_idpenyewaan',
            'idpenyewaan'
        );
    }
}
