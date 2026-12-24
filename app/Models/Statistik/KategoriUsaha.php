<?php

namespace App\Models\Statistik;

use Illuminate\Database\Eloquent\Model;

class KategoriUsaha extends Model
{
    protected $connection = 'statistik_pojok_umkm';
    protected $table = 'kategori_usaha';
    protected $primaryKey = 'kode_kategori';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'keterangan',
    ];

    public function pelakuUsaha()
    {
        return $this->hasMany(PelakuUsaha::class, 'kode_kategori', 'kode_kategori');
    }
}
