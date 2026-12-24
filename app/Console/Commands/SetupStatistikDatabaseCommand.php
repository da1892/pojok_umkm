<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class SetupStatistikDatabaseCommand extends Command
{
    protected $signature = 'statistik:setup {--copy-usaha : Salin juga data pelaku_usaha, jumlah_investasi, dan tenaga_kerja dari schema statistik jika tersedia}';

    protected $description = 'Membuat schema terpisah statistik_pojok_umkm, menjalankan migrasi tabelnya, dan mengisi data master wilayah & kategori usaha';

    public function handle(): int
    {
        $schemaName = preg_replace('/[^a-zA-Z0-9_]/', '', (string) config('database.connections.statistik_pojok_umkm.search_path', 'statistik_pojok_umkm'));
        if ($schemaName === '') {
            $schemaName = 'statistik_pojok_umkm';
        }

        $this->info("1. Memastikan schema PostgreSQL '{$schemaName}' tersedia...");
        DB::connection('pgsql')->statement("CREATE SCHEMA IF NOT EXISTS \"{$schemaName}\"");

        $this->info("2. Menjalankan migrasi khusus pada koneksi 'statistik_pojok_umkm'...");
        Artisan::call('migrate', [
            '--database' => 'statistik_pojok_umkm',
            '--path' => 'database/migrations/statistik',
            '--force' => true,
        ]);
        $this->output->write(Artisan::output());

        $this->info("3. Mengisi data master (kategori_usaha, master_kecamatan, master_desa)...");
        $conn = DB::connection('statistik_pojok_umkm');

        // Default master kategori usaha jika kosong
        $defaultKategori = [
            ['kode_kategori' => 'U.Mik', 'nama_kategori' => 'Usaha Mikro', 'keterangan' => 'Modal usaha s.d. Rp1 miliar (tidak termasuk tanah & bangunan)'],
            ['kode_kategori' => 'U.K', 'nama_kategori' => 'Usaha Kecil', 'keterangan' => 'Modal usaha > Rp1 miliar s.d. Rp5 miliar'],
            ['kode_kategori' => 'U.M', 'nama_kategori' => 'Usaha Menengah', 'keterangan' => 'Modal usaha > Rp5 miliar s.d. Rp10 miliar'],
            ['kode_kategori' => 'U.B', 'nama_kategori' => 'Usaha Besar', 'keterangan' => 'Modal usaha > Rp10 miliar'],
        ];
        foreach ($defaultKategori as $kat) {
            $conn->table('kategori_usaha')->updateOrInsert(
                ['kode_kategori' => $kat['kode_kategori']],
                $kat
            );
        }

        // Cek apakah schema referensi 'statistik' tersedia di server untuk menyalin master kecamatan & desa Wonogiri
        $hasSourceStatistik = DB::connection('pgsql')->selectOne(
            "SELECT 1 FROM information_schema.schemata WHERE schema_name = 'statistik'"
        );

        if ($hasSourceStatistik) {
            DB::connection('pgsql')->statement("
                INSERT INTO \"{$schemaName}\".master_kecamatan (kode, nama, status, kode_kabupatenkota, kode_bps, kode_cmk, last_update)
                SELECT kode, nama, status, kode_kabupatenkota, kode_bps, kode_cmk, last_update
                FROM statistik.master_kecamatan
                ON CONFLICT (kode) DO NOTHING
            ");

            DB::connection('pgsql')->statement("
                INSERT INTO \"{$schemaName}\".master_desa (kode, nama, kode_kecamatan, status, kode_bps, kode_cmk, last_update)
                SELECT kode, nama, kode_kecamatan, status, kode_bps, kode_cmk, last_update
                FROM statistik.master_desa
                ON CONFLICT (kode) DO NOTHING
            ");

            if ($this->option('copy-usaha')) {
                $this->info("Menyalin data pelaku_usaha, jumlah_investasi, dan tenaga_kerja...");
                DB::connection('pgsql')->statement("
                    INSERT INTO \"{$schemaName}\".pelaku_usaha (nib, nama_pemilik, nama_perusahaan, alamat, kode_desa, kode_kecamatan, kbli, jenis_usaha, kode_kategori)
                    SELECT nib, nama_pemilik, nama_perusahaan, alamat, kode_desa, kode_kecamatan, kbli, jenis_usaha, kode_kategori
                    FROM statistik.pelaku_usaha
                    ON CONFLICT (nib) DO NOTHING
                ");

                if ((int) $conn->table('jumlah_investasi')->count() === 0) {
                    DB::connection('pgsql')->statement("
                        INSERT INTO \"{$schemaName}\".jumlah_investasi (nib, nilai_investasi, tahun_pencatatan)
                        SELECT nib, nilai_investasi, tahun_pencatatan
                        FROM statistik.jumlah_investasi
                    ");
                }

                if ((int) $conn->table('tenaga_kerja')->count() === 0) {
                    DB::connection('pgsql')->statement("
                        INSERT INTO \"{$schemaName}\".tenaga_kerja (nib, jumlah_tenaga_kerja, tahun_pencatatan)
                        SELECT nib, jumlah_tenaga_kerja, tahun_pencatatan
                        FROM statistik.tenaga_kerja
                    ");
                }
            }
        }

        $this->info("Selesai! Ringkasan isi schema '{$schemaName}':");
        foreach (['kategori_usaha', 'master_kecamatan', 'master_desa', 'pelaku_usaha', 'jumlah_investasi', 'tenaga_kerja'] as $tbl) {
            $count = $conn->table($tbl)->count();
            $this->line(" - {$schemaName}.{$tbl}: {$count} baris");
        }

        return self::SUCCESS;
    }
}
