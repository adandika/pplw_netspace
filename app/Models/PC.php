<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PC extends Model
{
    protected $table = 'p_c_s';
    protected $primaryKey = 'idpc';
    public $timestamps = true;

    protected $fillable = [
        'nama_pc', 'spesifikasi', 'harga_per_jam', 'status', 'kategori_pc_idkategori_pc', 'area_warnet_idarea_warnet',
    ];
    protected $casts = ['harga_per_jam' => 'decimal:2',];

    public function kategori()
    {
        return $this->belongsTo(KategoriPc::class, 'kategori_pc_idkategori_pc', 'idkategori_pc');
    }

    public function area()
    {
        return $this->belongsTo(AreaWarnet::class, 'area_warnet_idarea_warnet', 'idarea_warnet');
    }
}
