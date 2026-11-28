<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaWarnet extends Model
{
    protected $table = 'area_warnets';
    protected $primaryKey = 'idarea_warnet';
    public $timestamps = true;

    protected $fillable = [
        'nama_area',
    ];

    public function pcs()
    {
        return $this->hasMany(PC::class, 'area_warnet_idarea_warnet', 'idarea_warnet');
    }
}