<?php

namespace App\Models\Statistik;

use Illuminate\Database\Eloquent\Model;

class TenagaKerja extends Model
{
    protected $connection = 'statistik_pojok_umkm';
    protected $table = 'tenaga_kerja';
    protected $primaryKey = 'id_tenaga_kerja';
    public $timestamps = false;

    protected $fillable = [
        'nib',
        'jumlah_tenaga_kerja',
        'tahun_pencatatan',
    ];

    public function pelakuUsaha()
    {
        return $this->belongsTo(PelakuUsaha::class, 'nib', 'nib');
    }
}
