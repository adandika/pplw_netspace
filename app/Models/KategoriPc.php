<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPc extends Model
{
    // # ATRIBUT MODEL
    protected $table = 'kategori_pc';

    protected $primaryKey = 'idkategori_pc';

    public $timestamps = false;

    // # ATRIBUT YANG DAPAT DIISI
    protected $fillable = [
        'nama_kategori',
    ];

    public function pcs()
    {
        return $this->hasMany(PC::class, 'kategori_pc_idkategori_pc', 'idkategori_pc');
    }
}
