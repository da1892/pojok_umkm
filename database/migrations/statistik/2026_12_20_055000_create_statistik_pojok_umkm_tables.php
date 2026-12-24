<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Koneksi database khusus schema statistik_pojok_umkm yang terpisah dari schema utama.
     */
    protected $connection = 'statistik_pojok_umkm';

    public function up(): void
    {
        $schema = Schema::connection($this->connection);

        if (!$schema->hasTable('kategori_usaha')) {
            $schema->create('kategori_usaha', function (Blueprint $table) {
                $table->string('kode_kategori', 10)->primary();
                $table->string('nama_kategori', 50);
                $table->string('keterangan', 255)->nullable();
            });
        }

        if (!$schema->hasTable('master_kecamatan')) {
            $schema->create('master_kecamatan', function (Blueprint $table) {
                $table->string('kode', 10)->primary();
                $table->string('nama', 100);
                $table->boolean('status')->nullable()->default(true);
                $table->string('kode_kabupatenkota', 10)->nullable();
                $table->string('kode_bps', 15)->nullable();
                $table->integer('kode_cmk')->nullable();
                $table->timestamp('last_update')->nullable();
            });
        }

        if (!$schema->hasTable('master_desa')) {
            $schema->create('master_desa', function (Blueprint $table) {
                $table->string('kode', 15)->primary();
                $table->string('nama', 100);
                $table->string('kode_kecamatan', 10);
                $table->boolean('status')->nullable()->default(true);
                $table->string('kode_bps', 15)->nullable();
                $table->integer('kode_cmk')->nullable();
                $table->timestamp('last_update')->nullable();

                $table->foreign('kode_kecamatan')
                    ->references('kode')
                    ->on('master_kecamatan')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            });
        }

        if (!$schema->hasTable('pelaku_usaha')) {
            $schema->create('pelaku_usaha', function (Blueprint $table) {
                $table->string('nib', 15)->primary();
                $table->string('nama_pemilik', 150)->nullable();
                $table->string('nama_perusahaan', 200);
                $table->text('alamat');
                $table->string('kode_desa', 15)->nullable();
                $table->string('kode_kecamatan', 10)->nullable();
                $table->string('kbli', 15);
                $table->text('jenis_usaha');
                $table->string('kode_kategori', 10);

                $table->foreign('kode_desa')
                    ->references('kode')
                    ->on('master_desa')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();

                $table->foreign('kode_kecamatan')
                    ->references('kode')
                    ->on('master_kecamatan')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();

                $table->foreign('kode_kategori')
                    ->references('kode_kategori')
                    ->on('kategori_usaha')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            });
        }

        if (!$schema->hasTable('jumlah_investasi')) {
            $schema->create('jumlah_investasi', function (Blueprint $table) {
                $table->increments('id_investasi');
                $table->string('nib', 15);
                $table->bigInteger('nilai_investasi');
                $table->integer('tahun_pencatatan')->nullable()->default(2026);

                $table->foreign('nib')
                    ->references('nib')
                    ->on('pelaku_usaha')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
            });
        }

        if (!$schema->hasTable('tenaga_kerja')) {
            $schema->create('tenaga_kerja', function (Blueprint $table) {
                $table->increments('id_tenaga_kerja');
                $table->string('nib', 15);
                $table->integer('jumlah_tenaga_kerja');
                $table->integer('tahun_pencatatan')->nullable()->default(2026);

                $table->foreign('nib')
                    ->references('nib')
                    ->on('pelaku_usaha')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        $schema = Schema::connection($this->connection);
        $schema->dropIfExists('tenaga_kerja');
        $schema->dropIfExists('jumlah_investasi');
        $schema->dropIfExists('pelaku_usaha');
        $schema->dropIfExists('master_desa');
        $schema->dropIfExists('master_kecamatan');
        $schema->dropIfExists('kategori_usaha');
    }
};
