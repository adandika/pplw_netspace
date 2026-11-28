<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
