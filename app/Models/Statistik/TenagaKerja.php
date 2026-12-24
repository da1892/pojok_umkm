<?php

namespace App\Models\Statistik;

class TenagaKerja extends StatistikModel
{
    protected string $statistikTable = 'tenaga_kerja';
    protected $primaryKey = 'id_tenaga_kerja';

    protected $fillable = [
        'id_tenaga_kerja',
        'nib',
        'jumlah_tenaga_kerja',
        'tahun_pencatatan',
    ];

    protected $casts = [
        'jumlah_tenaga_kerja' => 'integer',
        'tahun_pencatatan' => 'integer',
    ];

    public function pelakuUsaha()
    {
        return $this->belongsTo(PelakuUsaha::class, 'nib', 'nib');
    }
}
