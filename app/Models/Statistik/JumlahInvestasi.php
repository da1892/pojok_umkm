<?php

namespace App\Models\Statistik;

use Illuminate\Database\Eloquent\Model;

class JumlahInvestasi extends Model
{
    protected $connection = 'statistik_pojok_umkm';
    protected $table = 'jumlah_investasi';
    protected $primaryKey = 'id_investasi';
    public $timestamps = false;

    protected $fillable = [
        'nib',
        'nilai_investasi',
        'tahun_pencatatan',
    ];

    public function pelakuUsaha()
    {
        return $this->belongsTo(PelakuUsaha::class, 'nib', 'nib');
    }
}
