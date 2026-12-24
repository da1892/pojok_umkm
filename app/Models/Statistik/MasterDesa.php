<?php

namespace App\Models\Statistik;

use Illuminate\Database\Eloquent\Model;

class MasterDesa extends Model
{
    protected $connection = 'statistik_pojok_umkm';
    protected $table = 'master_desa';
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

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
