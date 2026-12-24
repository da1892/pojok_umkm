<?php

namespace App\Models\Statistik;

class JumlahInvestasi extends StatistikModel
{
    protected string $statistikTable = 'jumlah_investasi';
    protected $primaryKey = 'id_investasi';

    protected $fillable = [
        'id_investasi',
        'nib',
        'nilai_investasi',
        'tahun_pencatatan',
    ];

    protected $casts = [
        'nilai_investasi' => 'integer',
        'tahun_pencatatan' => 'integer',
    ];

    public function pelakuUsaha()
    {
        return $this->belongsTo(PelakuUsaha::class, 'nib', 'nib');
    }
}
