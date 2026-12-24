<?php

namespace App\Models\Statistik;

use App\Models\User\UmkmProfile;
use Illuminate\Database\Eloquent\Model;

class PelakuUsaha extends Model
{
    protected $connection = 'statistik_pojok_umkm';
    protected $table = 'pelaku_usaha';
    protected $primaryKey = 'nib';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'nib',
        'nama_pemilik',
        'nama_perusahaan',
        'alamat',
        'kode_desa',
        'kode_kecamatan',
        'kbli',
        'jenis_usaha',
        'kode_kategori',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriUsaha::class, 'kode_kategori', 'kode_kategori');
    }

    public function kecamatan()
    {
        return $this->belongsTo(MasterKecamatan::class, 'kode_kecamatan', 'kode');
    }

    public function desa()
    {
        return $this->belongsTo(MasterDesa::class, 'kode_desa', 'kode');
    }

    public function investasi()
    {
        return $this->hasMany(JumlahInvestasi::class, 'nib', 'nib');
    }

    public function tenagaKerja()
    {
        return $this->hasMany(TenagaKerja::class, 'nib', 'nib');
    }

    /**
     * Penghubung ke tabel umkm_profiles di database utama Pojok UMKM melalui NIB.
     */
    public function umkmProfile()
    {
        return $this->hasOne(UmkmProfile::class, 'nib', 'nib');
    }
}
