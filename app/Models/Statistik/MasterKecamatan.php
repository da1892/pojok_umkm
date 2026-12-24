<?php

namespace App\Models\Statistik;

class MasterKecamatan extends StatistikModel
{
    protected string $statistikTable = 'master_kecamatan';
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'nama',
        'status',
        'kode_kabupatenkota',
        'kode_bps',
        'kode_cmk',
        'last_update',
    ];

    protected $casts = [
        'status' => 'boolean',
        'last_update' => 'datetime',
    ];

    public function desa()
    {
        return $this->hasMany(MasterDesa::class, 'kode_kecamatan', 'kode');
    }

    public function pelakuUsaha()
    {
        return $this->hasMany(PelakuUsaha::class, 'kode_kecamatan', 'kode');
    }
}
