<?php

namespace Tests\Feature;

use App\Models\Statistik\PelakuUsaha;
use App\Models\User\UmkmProfile;
use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StatistikAndUploadPopupTest extends TestCase
{
    use RefreshDatabase;

    private function createStatistikSchemaInSqlite(): void
    {
        Cache::flush();

        Schema::create('kategori_usaha', function (Blueprint $table) {
            $table->string('kode_kategori', 10)->primary();
            $table->string('nama_kategori', 50);
            $table->string('keterangan', 255)->nullable();
        });

        Schema::create('master_kecamatan', function (Blueprint $table) {
            $table->string('kode', 10)->primary();
            $table->string('nama', 100);
            $table->boolean('status')->nullable();
            $table->string('kode_kabupatenkota', 10)->nullable();
            $table->string('kode_bps', 15)->nullable();
            $table->integer('kode_cmk')->nullable();
            $table->timestamp('last_update')->nullable();
        });

        Schema::create('master_desa', function (Blueprint $table) {
            $table->string('kode', 15)->primary();
            $table->string('nama', 100);
            $table->string('kode_kecamatan', 10);
            $table->boolean('status')->nullable();
            $table->string('kode_bps', 15)->nullable();
            $table->integer('kode_cmk')->nullable();
            $table->timestamp('last_update')->nullable();
        });

        Schema::create('pelaku_usaha', function (Blueprint $table) {
            $table->string('nib', 15)->primary();
            $table->string('nama_pemilik', 150)->nullable();
            $table->string('nama_perusahaan', 200);
            $table->text('alamat');
            $table->string('kode_desa', 15)->nullable();
            $table->string('kode_kecamatan', 10)->nullable();
            $table->string('kbli', 15);
            $table->text('jenis_usaha');
            $table->string('kode_kategori', 10);
        });

        Schema::create('jumlah_investasi', function (Blueprint $table) {
            $table->integer('id_investasi')->primary();
            $table->string('nib', 15);
            $table->bigInteger('nilai_investasi');
            $table->integer('tahun_pencatatan')->nullable();
        });

        Schema::create('tenaga_kerja', function (Blueprint $table) {
            $table->integer('id_tenaga_kerja')->primary();
            $table->string('nib', 15);
            $table->integer('jumlah_tenaga_kerja');
            $table->integer('tahun_pencatatan')->nullable();
        });

        DB::table('kategori_usaha')->insert([
            ['kode_kategori' => 'U.Mik', 'nama_kategori' => 'Usaha Mikro', 'keterangan' => 'Modal s.d. Rp1 miliar'],
            ['kode_kategori' => 'U.K', 'nama_kategori' => 'Usaha Kecil', 'keterangan' => 'Modal > Rp1 miliar s.d. Rp5 miliar'],
        ]);

        DB::table('master_kecamatan')->insert([
            ['kode' => '331212', 'nama' => 'Wonogiri', 'status' => true],
            ['kode' => '331213', 'nama' => 'Ngadirojo', 'status' => true],
        ]);

        DB::table('master_desa')->insert([
            ['kode' => '3312121001', 'nama' => 'Giriwono', 'kode_kecamatan' => '331212', 'status' => true],
            ['kode' => '3312132001', 'nama' => 'Kasihan', 'kode_kecamatan' => '331213', 'status' => true],
        ]);

        DB::table('pelaku_usaha')->insert([
            [
                'nib' => '9120001112223',
                'nama_pemilik' => 'Budi Santoso',
                'nama_perusahaan' => 'METE BERKAH WONOGIRI',
                'alamat' => 'Jl. Ahmad Yani No. 10',
                'kode_desa' => '3312121001',
                'kode_kecamatan' => '331212',
                'kbli' => '10794',
                'jenis_usaha' => 'Industri Kerupuk Dan Makanan Camilan',
                'kode_kategori' => 'U.Mik',
            ],
            [
                'nib' => '9120009998887',
                'nama_pemilik' => null,
                'nama_perusahaan' => 'CV BATIK NGADIROJO JAYA',
                'alamat' => 'Dusun Kasihan RT 02 RW 01',
                'kode_desa' => '3312132001',
                'kode_kecamatan' => '331213',
                'kbli' => '13134',
                'jenis_usaha' => 'Industri Batik Tradisional',
                'kode_kategori' => 'U.K',
            ],
        ]);

        DB::table('jumlah_investasi')->insert([
            ['id_investasi' => 1, 'nib' => '9120001112223', 'nilai_investasi' => 75000000, 'tahun_pencatatan' => 2026],
            ['id_investasi' => 2, 'nib' => '9120009998887', 'nilai_investasi' => 1500000000, 'tahun_pencatatan' => 2026],
        ]);

        DB::table('tenaga_kerja')->insert([
            ['id_tenaga_kerja' => 1, 'nib' => '9120001112223', 'jumlah_tenaga_kerja' => 4, 'tahun_pencatatan' => 2026],
            ['id_tenaga_kerja' => 2, 'nib' => '9120009998887', 'jumlah_tenaga_kerja' => 25, 'tahun_pencatatan' => 2026],
        ]);
    }

    public function test_statistik_page_displays_summary_relations_and_pelaku_usaha_data(): void
    {
        $this->createStatistikSchemaInSqlite();

        $model = PelakuUsaha::with(['kategoriUsaha', 'kecamatan', 'desa', 'investasi', 'tenagaKerja'])
            ->findOrFail('9120001112223');
        $this->assertSame('Usaha Mikro', $model->kategoriUsaha->nama_kategori);
        $this->assertSame('Wonogiri', $model->kecamatan->nama);
        $this->assertSame('Giriwono', $model->desa->nama);
        $this->assertSame(75000000, $model->investasi->first()->nilai_investasi);
        $this->assertSame(4, $model->tenagaKerja->first()->jumlah_tenaga_kerja);

        $response = $this->get(route('statistik'));

        $response->assertOk()
            ->assertSee('Statistik & Data Pelaku Usaha Kabupaten Wonogiri', false)
            ->assertSee('METE BERKAH WONOGIRI', false)
            ->assertSee('CV BATIK NGADIROJO JAYA', false)
            ->assertSee('9120001112223', false)
            ->assertSee('KBLI 10794', false)
            ->assertSee('Usaha Mikro', false)
            ->assertSee('Usaha Kecil', false)
            ->assertSee('Kec. Wonogiri', false)
            ->assertSee('Giriwono', false)
            ->assertSee('href="/statistik"', false);
    }

    public function test_statistik_page_filters_and_sorts_pelaku_usaha(): void
    {
        $this->createStatistikSchemaInSqlite();

        // Filter by kecamatan
        $resKec = $this->get(route('statistik', ['kecamatan' => '331213']));
        $resKec->assertOk()
            ->assertSee('CV BATIK NGADIROJO JAYA', false)
            ->assertDontSee('METE BERKAH WONOGIRI', false);

        // Filter by kategori
        $resKat = $this->get(route('statistik', ['kategori' => 'U.Mik']));
        $resKat->assertOk()
            ->assertSee('METE BERKAH WONOGIRI', false)
            ->assertDontSee('CV BATIK NGADIROJO JAYA', false);

        // Filter by keyword (KBLI / nama)
        $resSearch = $this->get(route('statistik', ['q' => '13134']));
        $resSearch->assertOk()
            ->assertSee('CV BATIK NGADIROJO JAYA', false)
            ->assertDontSee('METE BERKAH WONOGIRI', false);

        // Sort by investasi_desc puts CV BATIK NGADIROJO JAYA before METE BERKAH WONOGIRI
        $resSort = $this->get(route('statistik', ['sort' => 'investasi_desc']));
        $resSort->assertOk()->assertSeeInOrder([
            'CV BATIK NGADIROJO JAYA',
            'METE BERKAH WONOGIRI',
        ], false);
    }

    public function test_oversized_profile_photo_and_other_uploads_include_popup_guard_and_server_popup(): void
    {
        $user = User::create([
            'name' => 'Pelaku Test',
            'email' => 'pelaku.popup@wonogiri.id',
            'password' => Hash::make('Password123!'),
            'role' => 'umkm',
            'email_verified_at' => now(),
        ]);

        $umkm = UmkmProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Toko Test Popup',
            'owner_name' => 'Pelaku Test',
            'gender' => 'Laki-laki',
            'phone' => '081234567890',
            'district' => 'Wonogiri',
            'village' => 'Giriwono',
            'address' => 'Jl. Raya Wonogiri No. 1',
            'status' => 'verified',
        ]);

        // 1. Halaman profil toko memuat guard pop-up ukuran file client-side
        $profilePage = $this->actingAs($user)->get(route('toko.profile'));
        $profilePage->assertOk()
            ->assertSee('__pojokFileUploadSizeGuardInitialized', false)
            ->assertSee('Ukuran File Melebihi Batas!', false);

        // 2. Jika foto profil > 5MB dikirim ke server, validasi menolak & halaman redirect merender pop-up SweetAlert2
        $oversizedPhoto = UploadedFile::fake()->create('foto_profil_besar.jpg', 6000, 'image/jpeg');

        $updateResponse = $this->actingAs($user)
            ->from(route('toko.profile'))
            ->put(route('toko.profile.update'), [
                'business_name' => 'Toko Test Popup',
                'owner_name' => 'Pelaku Test',
                'gender' => 'Laki-laki',
                'phone' => '081234567890',
                'district' => 'Wonogiri',
                'village' => 'Giriwono',
                'address' => 'Jl. Raya Wonogiri No. 1',
                'image' => $oversizedPhoto,
            ]);

        $updateResponse->assertRedirect(route('toko.profile'))
            ->assertSessionHasErrors(['image']);

        $followed = $this->actingAs($user)->get(route('toko.profile'));
        $followed->assertOk()
            ->assertSee('Ukuran foto profil maksimal 5MB.', false)
            ->assertSee('const serverMessages =', false);

        // 3. Halaman Admin juga memuat guard pop-up ukuran file
        $admin = User::create([
            'name' => 'Admin Popup',
            'email' => 'admin.popup@wonogiri.id',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        $adminPage = $this->actingAs($admin)->get(route('admin.products.create'));
        $adminPage->assertOk()
            ->assertSee('__pojokFileUploadSizeGuardInitialized', false)
            ->assertSee('Ukuran File Melebihi Batas!', false);
    }
}
