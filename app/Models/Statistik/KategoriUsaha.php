<?php

namespace App\Models\Statistik;

class KategoriUsaha extends StatistikModel
{
    protected string $statistikTable = 'kategori_usaha';
    protected $primaryKey = 'kode_kategori';
    public $incrementing = false;
    protected $keyType = 'string';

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
