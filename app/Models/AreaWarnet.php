<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaWarnet extends Model
{
    protected $table = 'area_warnet';
    protected $primaryKey = 'idarea_warnet';
    public $timestamps = false;
    protected $fillable = [
        'nama_area',
    ];

    public function pcs()
    {
        return $this->belongsTo(PC::class, 'area_warnet_idarea_warnet', 'idarea_warnet');
    }
}
