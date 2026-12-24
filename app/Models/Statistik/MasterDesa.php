<?php

namespace App\Models\Statistik;

class MasterDesa extends StatistikModel
{
    protected string $statistikTable = 'master_desa';
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'nama',
        'kode_kecamatan',
        'status',
        'kode_bps',
        'kode_cmk',
        'last_update',
    ];

    protected $casts = [
        'status' => 'boolean',
        'last_update' => 'datetime',
    ];

    public function kecamatan()
    {
        return $this->belongsTo(MasterKecamatan::class, 'kode_kecamatan', 'kode');
    }

    public function pelakuUsaha()
    {
        return $this->hasMany(PelakuUsaha::class, 'kode_desa', 'kode');
    }
}
