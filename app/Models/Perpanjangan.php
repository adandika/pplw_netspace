<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perpanjangan extends Model
{
    protected $table = 'perpanjangan';

    protected $primaryKey = 'idperpanjangan';

    public $timestamps = false;

    protected $fillable = [
        'tgl_perpanjangan',
        'tambah_durasi',
        'biaya_tambahan',
        'status_perpanjangan',
        'diajukan_oleh',
        'diproses_oleh',
        'waktu_pengajuan',
        'waktu_proses',
        'catatan_admin',
        'detail_penyewaan_iddetail_penyewaan',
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
