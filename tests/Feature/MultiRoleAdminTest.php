<?php

namespace Tests\Feature;

use App\Models\User\Product;
use App\Models\User\UmkmProfile;
use App\Models\User\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiRoleAdminTest extends TestCase
{
    use RefreshDatabase;

    private function createPrimaryAdmin(): User
    {
        return User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@pojokumkm.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);
    }

    public function test_admin_can_create_new_admin_account_and_it_appears_in_admin_list(): void
    {
        $admin = $this->createPrimaryAdmin();

        $response = $this->actingAs($admin)->post(route('admin.users.admin.store'), [
            'admin_mode' => 'new',
            'name' => 'Ginus Pandhu',
            'email' => 'ginus@wonogirikab.go.id',
            'password' => 'AdminWonogiri2026!',
        ]);

        $response->assertRedirect(route('admin.users.index', ['role' => 'admin']));
        $response->assertSessionHas('success');

        $created = User::where('email', 'ginus@wonogirikab.go.id')->first();
        $this->assertNotNull($created);
        $this->assertTrue($created->isAdmin());
        $this->assertSame('admin', $created->role);
        $this->assertTrue(Gate::forUser($created)->allows('admin'));

        $this->actingAs($created)->get(route('admin.users.index', ['role' => 'admin']))
            ->assertStatus(200)
            ->assertSee('ginus@wonogirikab.go.id');
    }

    public function test_existing_umkm_user_can_be_promoted_via_modal_and_keeps_store_and_multi_role(): void
    {
        $admin = $this->createPrimaryAdmin();

        $umkmOwner = User::create([
            'name' => 'Nur Pitri',
            'email' => 'npitri83@gmail.com',
            'password' => Hash::make('RahasiaUmkm1!'),
            'role' => 'umkm',
            'is_admin' => false,
        ]);

        $profile = UmkmProfile::create([
            'user_id' => $umkmOwner->id,
            'business_name' => 'Batik Wonogiri Pitri',
            'owner_name' => 'Nur Pitri',
            'gender' => 'Perempuan',
            'phone' => '081234567890',
            'district' => 'Wonogiri',
            'village' => 'Giritirto',
            'address' => 'Jl. Jenderal Sudirman',
            'status' => 'verified',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.admin.store'), [
            'admin_mode' => 'new',
            'name' => 'Nur Pitri',
            'email' => 'npitri83@gmail.com',
            'password' => 'AdminWonogiri2026!',
        ]);

        $response->assertRedirect(route('admin.users.index', ['role' => 'admin']));
        $response->assertSessionHas('success', "Email 'npitri83@gmail.com' sudah terdaftar sebagai admin.");

        $umkmOwner->refresh();
        $this->assertTrue($umkmOwner->isAdmin());
        $this->assertSame('umkm', $umkmOwner->role);
        $this->assertTrue(Hash::check('RahasiaUmkm1!', $umkmOwner->password));
        $this->assertFalse($profile->fresh()->is_binaan_dinas);

        // Multi-role user can access Admin pages & Store Dashboard
        $this->actingAs($umkmOwner)->get(route('admin.stores'))->assertStatus(200);
        $this->actingAs($umkmOwner)->get('/toko')->assertStatus(200);

        // Appears cleanly in Admin tab (without extra badge/text) and Pelaku UMKM tab
        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'admin']))
            ->assertSee('npitri83@gmail.com')
            ->assertSee('Administrator Dinas')
            ->assertSee('Buat akun admin baru')
            ->assertSee('Jika email sudah terdaftar sebagai User/UMKM, akun langsung otomatis memakai nama dan sandi yang sudah terdaftar.')
            ->assertDontSee('Pilih Akun Terdaftar')
            ->assertDontSee('Buat akun baru atau beri akses Admin ke akun User/UMKM')
            ->assertDontSee('+ Pelaku UMKM')
            ->assertDontSee('(Akun Multi-Role)')
            ->assertDontSee('Cabut Akses Admin');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'umkm']))
            ->assertSee('npitri83@gmail.com')
            ->assertDontSee('+ Admin')
            ->assertDontSee('Jadikan Admin')
            ->assertDontSee('(Multi-Role)')
            ->assertDontSee('Cabut Akses Admin');

        // Public navbar shows UMKM link on the left of Dashboard Admin for multi-role account,
        // while Admin topbar shows Lihat UMKM Saya
        $this->actingAs($umkmOwner)
            ->get('/')
            ->assertStatus(200)
            ->assertSeeInOrder(['>UMKM</a>', '>Dashboard Admin</a>'], false);

        $this->actingAs($umkmOwner)
            ->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertSee('Lihat UMKM Saya')
            ->assertDontSee('(Anda)');

        $this->actingAs($umkmOwner)
            ->get(route('admin.users.index', ['role' => 'admin']))
            ->assertStatus(200)
            ->assertSee('(Anda)');

        // Primary admin (admin@pojokumkm.com) does NOT see UMKM tab or Buka Toko CTA on public homepage,
        // and visiting /toko redirects back to admin dashboard
        $this->actingAs($admin)
            ->get('/')
            ->assertStatus(200)
            ->assertDontSee('>UMKM</a>', false)
            ->assertDontSee('Buka Toko / Daftarkan UMKM')
            ->assertSee('>Dashboard Admin</a>', false);

        $this->actingAs($admin)
            ->get('/toko')
            ->assertRedirect(route('dashboard'));

        $this->actingAs($admin)
            ->get(route('toko.create'))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertDontSee('Lihat UMKM Saya');

        // Other admin accounts without a store still see UMKM tab left of Dashboard Admin on public navbar,
        // Buka Toko CTA on homepage, and can access /toko and /toko/buka
        $otherAdmin = User::create([
            'name' => 'Rochmadona',
            'email' => 'saridona95@gmail.com',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->actingAs($otherAdmin)
            ->get('/')
            ->assertStatus(200)
            ->assertSeeInOrder(['>UMKM</a>', '>Dashboard Admin</a>'], false)
            ->assertSee('Buka Toko / Daftarkan UMKM');

        $this->actingAs($otherAdmin)->get('/toko')->assertStatus(200);
        $this->actingAs($otherAdmin)->get(route('toko.create'))->assertStatus(200);

        $this->actingAs($otherAdmin)
            ->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertDontSee('Lihat UMKM Saya');
    }

    public function test_promote_existing_user_via_existing_tab_with_optional_password_update(): void
    {
        $admin = $this->createPrimaryAdmin();

        $staff = User::create([
            'name' => 'Arif Diskom',
            'email' => 'arif@wonogirikab.go.id',
            'password' => Hash::make('OldSecret123!'),
            'role' => 'user',
            'is_admin' => false,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.admin.store'), [
            'admin_mode' => 'existing',
            'existing_user_id' => $staff->id,
            'existing_new_password' => 'NewAdminPass2026!',
        ]);

        $response->assertRedirect(route('admin.users.index', ['role' => 'admin']));
        $response->assertSessionHas('success');

        $staff->refresh();
        $this->assertTrue($staff->isAdmin());
        $this->assertSame('user', $staff->role);
        $this->assertTrue(Hash::check('NewAdminPass2026!', $staff->password));
    }

    public function test_existing_admin_email_returns_visible_validation_error(): void
    {
        $admin = $this->createPrimaryAdmin();

        $response = $this->actingAs($admin)
            ->from(route('admin.users.index', ['role' => 'admin']))
            ->followingRedirects()
            ->post(route('admin.users.admin.store'), [
                'admin_mode' => 'new',
                'name' => 'Admin Utama Lagi',
                'email' => 'admin@pojokumkm.com',
                'password' => 'AdminWonogiri2026!',
            ]);

        $response->assertStatus(200);
        $response->assertSee('sudah terdaftar dan sudah memiliki akses Administrator.');
        $response->assertSee('Gagal menyimpan perubahan:');
    }

    public function test_existing_admin_opening_store_keeps_admin_access_as_multi_role(): void
    {
        $admin = User::create([
            'name' => 'Staf Punya Toko',
            'email' => 'staf.toko@wonogirikab.go.id',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'is_admin' => false, // simulasi akun admin lama sebelum backfill
        ]);

        $response = $this->actingAs($admin)->post(route('toko.store'), [
            'business_name' => 'Kopi Wonogiri Staf',
            'owner_name' => 'Staf Punya Toko',
            'gender' => 'Laki-laki',
            'phone' => '081234567890',
            'district' => 'Wonogiri',
            'village' => 'Giritirto',
            'address' => 'Jl. Pemuda No. 1',
        ]);

        $response->assertRedirect(route('toko.index'));

        $admin->refresh();
        $this->assertTrue($admin->isAdmin());
        $this->assertSame('umkm', $admin->role);
        $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200);
        $this->actingAs($admin)->get('/toko')->assertStatus(200);
    }

    public function test_regular_user_can_be_promoted_and_revoked_via_endpoints(): void
    {
        $admin = $this->createPrimaryAdmin();

        $regularUser = User::create([
            'name' => 'Dapa Alif',
            'email' => 'davaalifsp1892@gmail.com',
            'password' => Hash::make('Password123!'),
            'role' => 'user',
            'is_admin' => false,
        ]);

        // Promote via existing-user endpoint
        $this->actingAs($admin)
            ->post(route('admin.users.promote_admin', $regularUser->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $regularUser->refresh();
        $this->assertTrue($regularUser->isAdmin());
        $this->assertSame('user', $regularUser->role);
        $this->actingAs($regularUser)->get(route('admin.users.index'))->assertStatus(200);

        // Revoke admin access keeps account intact and blocks admin access
        $this->actingAs($admin)
            ->post(route('admin.users.revoke_admin', $regularUser->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $regularUser->refresh();
        $this->assertFalse($regularUser->isAdmin());
        $this->assertSame('user', $regularUser->role);
        $this->actingAs($regularUser)->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_admin_cannot_revoke_or_delete_self_or_last_remaining_admin(): void
    {
        $admin = $this->createPrimaryAdmin();

        $this->actingAs($admin)
            ->post(route('admin.users.revoke_admin', $admin->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->isAdmin());
    }

    public function test_admin_email_lookup_and_option_3a_promotion_without_password_input(): void
    {
        $admin = $this->createPrimaryAdmin();

        $umkmOwner = User::create([
            'name' => 'Nurhasan',
            'email' => 'npitri83@gmail.com',
            'password' => Hash::make('SandiLama99!'),
            'role' => 'umkm',
            'is_admin' => false,
        ]);

        UmkmProfile::create([
            'user_id' => $umkmOwner->id,
            'business_name' => 'Snack & Bakery',
            'owner_name' => 'Nurhasan',
            'gender' => 'Laki-laki',
            'phone' => '081234567890',
            'district' => 'Ngadirojo',
            'village' => 'Ngadirojo Kidul',
            'address' => 'Jl. Raya Ngadirojo',
            'status' => 'verified',
        ]);

        $regularUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@wonogiri.id',
            'password' => Hash::make('UserBiasa1!'),
            'role' => 'user',
            'is_admin' => false,
        ]);

        // 1. Lookup email UMKM mengembalikan nama terdaftar & nama UMKM tanpa bocor password
        $this->actingAs($admin)
            ->getJson(route('admin.users.check_admin_email', ['email' => 'npitri83@gmail.com']))
            ->assertStatus(200)
            ->assertJson([
                'status' => 'existing_user',
                'name' => 'Nurhasan',
                'has_umkm' => true,
                'umkm_name' => 'Snack & Bakery',
            ])
            ->assertJsonMissingPath('password');

        // 2. Lookup email user biasa tanpa toko
        $this->actingAs($admin)
            ->getJson(route('admin.users.check_admin_email', ['email' => 'budi@wonogiri.id']))
            ->assertStatus(200)
            ->assertJson([
                'status' => 'existing_user',
                'name' => 'Budi Santoso',
                'has_umkm' => false,
                'umkm_name' => null,
            ]);

        // 3. Lookup email sudah admin & email baru
        $this->actingAs($admin)
            ->getJson(route('admin.users.check_admin_email', ['email' => 'admin@pojokumkm.com']))
            ->assertStatus(200)
            ->assertJson(['status' => 'already_admin']);

        $this->actingAs($admin)
            ->getJson(route('admin.users.check_admin_email', ['email' => 'belumada@wonogiri.go.id']))
            ->assertStatus(200)
            ->assertJson(['status' => 'new']);

        // 4. Non-admin tidak boleh mengakses endpoint lookup
        $this->actingAs($regularUser)
            ->getJson(route('admin.users.check_admin_email', ['email' => 'npitri83@gmail.com']))
            ->assertStatus(403);

        // 5. Simulasi submit Opsi 3A (password & name tidak dikirim karena disabled/readonly) -> tetap sukses & menjaga nama+sandi lama
        $this->actingAs($admin)
            ->post(route('admin.users.admin.store'), [
                'admin_mode' => 'new',
                'email' => 'npitri83@gmail.com',
            ])
            ->assertRedirect(route('admin.users.index', ['role' => 'admin']))
            ->assertSessionHas('success', "Email 'npitri83@gmail.com' sudah terdaftar sebagai admin.");

        $umkmOwner->refresh();
        $this->assertTrue($umkmOwner->isAdmin());
        $this->assertSame('Nurhasan', $umkmOwner->name);
        $this->assertTrue(Hash::check('SandiLama99!', $umkmOwner->password));
    }

    public function test_deleting_from_admin_tab_only_removes_admin_access_when_user_has_umkm_and_vice_versa(): void
    {
        $admin = $this->createPrimaryAdmin();

        // Arah 1: Multi-role dihapus dari Tab Admin -> hanya akses admin hilang; User + UMKM + Produk tetap utuh
        $multiA = User::create([
            'name' => 'Nurhasan',
            'email' => 'nurhasan.multi@wonogiri.id',
            'password' => Hash::make('RahasiaA1!'),
            'role' => 'umkm',
            'is_admin' => true,
        ]);
        $umkmA = UmkmProfile::create([
            'user_id' => $multiA->id,
            'business_name' => 'Snack & Bakery',
            'owner_name' => 'Nurhasan',
            'gender' => 'Laki-laki',
            'phone' => '082223830932',
            'district' => 'Ngadirojo',
            'village' => 'Ngadirojo Kidul',
            'address' => 'Jl. Ngadirojo',
            'status' => 'verified',
        ]);
        $prodA = Product::create([
            'umkm_profile_id' => $umkmA->id,
            'name' => 'Kue Kering Wonogiri',
            'category' => 'Kuliner',
            'description' => 'Enak',
            'status' => 'verified',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $multiA->id), ['delete_scope' => 'admin'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $multiA->refresh();
        $this->assertFalse($multiA->isAdmin());
        $this->assertSame('umkm', $multiA->role);
        $this->assertNotNull(UmkmProfile::find($umkmA->id));
        $this->assertNotNull(Product::find($prodA->id));
        $this->actingAs($multiA)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($multiA)->get('/toko')->assertStatus(200);

        // Arah 2: Multi-role dihapus dari Tab Pelaku UMKM -> hanya UMKM + Produk terhapus; Akun Admin tetap utuh
        $multiB = User::create([
            'name' => 'Rochmadona',
            'email' => 'saridona.multi@wonogiri.id',
            'password' => Hash::make('RahasiaB1!'),
            'role' => 'umkm',
            'is_admin' => true,
        ]);
        $umkmB = UmkmProfile::create([
            'user_id' => $multiB->id,
            'business_name' => 'Batik Dona',
            'owner_name' => 'Rochmadona',
            'gender' => 'Perempuan',
            'phone' => '081234567891',
            'district' => 'Wonogiri',
            'village' => 'Giritirto',
            'address' => 'Jl. Diponegoro',
            'status' => 'verified',
        ]);
        $prodB = Product::create([
            'umkm_profile_id' => $umkmB->id,
            'name' => 'Kain Batik',
            'category' => 'Kriya',
            'description' => 'Bagus',
            'status' => 'verified',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $multiB->id), ['delete_scope' => 'umkm'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $multiB->refresh();
        $this->assertTrue($multiB->isAdmin());
        $this->assertSame('admin', $multiB->role);
        $this->assertNull(UmkmProfile::find($umkmB->id));
        $this->assertNull(Product::find($prodB->id));
        $this->actingAs($multiB)->get(route('admin.users.index'))->assertStatus(200);

        // Hapus toko sendiri oleh multi-role Admin lewat /toko/hapus -> juga menjaga akses admin & reset role jadi admin
        $multiC = User::create([
            'name' => 'Staf Toko',
            'email' => 'staf.hapus@wonogiri.id',
            'password' => Hash::make('RahasiaC1!'),
            'role' => 'umkm',
            'is_admin' => true,
        ]);
        UmkmProfile::create([
            'user_id' => $multiC->id,
            'business_name' => 'Warung Staf',
            'owner_name' => 'Staf Toko',
            'gender' => 'Laki-laki',
            'phone' => '081234567892',
            'district' => 'Wonogiri',
            'village' => 'Giritirto',
            'address' => 'Jl. Ahmad Yani',
            'status' => 'verified',
        ]);

        $this->actingAs($multiC)->delete(route('toko.destroy'))->assertRedirect(route('toko.index'));
        $multiC->refresh();
        $this->assertTrue($multiC->isAdmin());
        $this->assertSame('admin', $multiC->role);
        $this->assertFalse($multiC->hasUmkmStore());
    }

    public function test_deleting_single_role_admin_or_umkm_still_deletes_user_permanently(): void
    {
        $admin = $this->createPrimaryAdmin();

        $pureAdmin = User::create([
            'name' => 'Admin Biasa',
            'email' => 'pureadmin@wonogiri.id',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $pureAdmin->id), ['delete_scope' => 'admin'])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertNull(User::find($pureAdmin->id));

        $pureUmkm = User::create([
            'name' => 'UMKM Biasa',
            'email' => 'pureumkm@wonogiri.id',
            'password' => Hash::make('Umkm123!'),
            'role' => 'umkm',
            'is_admin' => false,
        ]);
        $umkm = UmkmProfile::create([
            'user_id' => $pureUmkm->id,
            'business_name' => 'Toko Biasa',
            'owner_name' => 'UMKM Biasa',
            'gender' => 'Laki-laki',
            'phone' => '081234567893',
            'district' => 'Wonogiri',
            'village' => 'Giritirto',
            'address' => 'Jl. Sudirman',
            'status' => 'verified',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $pureUmkm->id), ['delete_scope' => 'umkm'])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertNull(User::find($pureUmkm->id));
        $this->assertNull(UmkmProfile::find($umkm->id));
    }

    public function test_admin_can_import_xlsx_with_streaming_parser_and_skips_duplicates(): void
    {
        $admin = $this->createPrimaryAdmin();

        User::create([
            'name' => 'Existing Owner',
            'email' => 'existing@wonogiri.id',
            'password' => Hash::make('Existing123!'),
            'role' => 'umkm',
            'is_admin' => false,
        ]);

        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_import_' . uniqid() . '.xlsx';

        try {
            $zip = new \ZipArchive();
            $this->assertTrue($zip->open($tmpPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true);

            $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>
</Types>');
            $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>');
            $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>
</Relationships>');
            $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets><sheet name="Sheet1" sheetId="1" r:id="rId1"/></sheets>
</workbook>');

            $shared = [
                'nama_pemilik', 'email', 'password', 'gender', 'nama_usaha', 'no_whatsapp', 'kecamatan', 'desa',
                'Siti Aminah', 'siti@wonogiri.id', 'P', 'Keripik Tempe Siti', '081234567801', 'Wonogiri', 'Giriwono',
                'Agus Pratama', 'agus@wonogiri.id', 'L', 'Kopi Agus', '081234567803', 'Ngadirojo', 'Kasihan',
                'Existing Owner', 'existing@wonogiri.id', 'Toko Existing',
            ];
            $sstXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
            foreach ($shared as $str) {
                $sstXml .= '<si><t>' . htmlspecialchars($str, ENT_XML1, 'UTF-8') . '</t></si>';
            }
            $sstXml .= '</sst>';
            $zip->addFromString('xl/sharedStrings.xml', $sstXml);

            $idx = array_flip($shared);
            $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>
  <row r="1">
    <c r="A1" t="s"><v>' . $idx['nama_pemilik'] . '</v></c>
    <c r="B1" t="s"><v>' . $idx['email'] . '</v></c>
    <c r="C1" t="s"><v>' . $idx['password'] . '</v></c>
    <c r="D1" t="s"><v>' . $idx['gender'] . '</v></c>
    <c r="E1" t="s"><v>' . $idx['nama_usaha'] . '</v></c>
    <c r="F1" t="s"><v>' . $idx['no_whatsapp'] . '</v></c>
    <c r="G1" t="s"><v>' . $idx['kecamatan'] . '</v></c>
    <c r="H1" t="s"><v>' . $idx['desa'] . '</v></c>
  </row>
  <row r="2">
    <c r="A2" t="s"><v>' . $idx['Siti Aminah'] . '</v></c>
    <c r="B2" t="s"><v>' . $idx['siti@wonogiri.id'] . '</v></c>
    <c r="D2" t="s"><v>' . $idx['P'] . '</v></c>
    <c r="E2" t="s"><v>' . $idx['Keripik Tempe Siti'] . '</v></c>
    <c r="F2" t="s"><v>' . $idx['081234567801'] . '</v></c>
    <c r="G2" t="s"><v>' . $idx['Wonogiri'] . '</v></c>
    <c r="H2" t="s"><v>' . $idx['Giriwono'] . '</v></c>
  </row>
  <row r="3">
    <c r="A3" t="inlineStr"><is><t>Dewi Lestari</t></is></c>
    <c r="B3" t="inlineStr"><is><t>dewi@wonogiri.id</t></is></c>
    <c r="C3" t="inlineStr"><is><t>Rahasia123!</t></is></c>
    <c r="D3" t="inlineStr"><is><t>P</t></is></c>
    <c r="E3" t="inlineStr"><is><t>Batik Dewi</t></is></c>
    <c r="F3" t="inlineStr"><is><t>081234567802</t></is></c>
    <c r="G3" t="inlineStr"><is><t>Selogiri</t></is></c>
    <c r="H3" t="inlineStr"><is><t>Kaliancar</t></is></c>
  </row>
  <row r="4">
    <c r="A4" t="s"><v>' . $idx['Agus Pratama'] . '</v></c>
    <c r="B4" t="s"><v>' . $idx['agus@wonogiri.id'] . '</v></c>
    <c r="D4" t="s"><v>' . $idx['L'] . '</v></c>
    <c r="E4" t="s"><v>' . $idx['Kopi Agus'] . '</v></c>
    <c r="F4" t="s"><v>' . $idx['081234567803'] . '</v></c>
    <c r="G4" t="s"><v>' . $idx['Ngadirojo'] . '</v></c>
    <c r="H4" t="s"><v>' . $idx['Kasihan'] . '</v></c>
  </row>
  <row r="5">
    <c r="A5" t="s"><v>' . $idx['Siti Aminah'] . '</v></c>
    <c r="B5" t="s"><v>' . $idx['siti@wonogiri.id'] . '</v></c>
    <c r="D5" t="s"><v>' . $idx['P'] . '</v></c>
    <c r="E5" t="s"><v>' . $idx['Keripik Tempe Siti'] . '</v></c>
  </row>
  <row r="6">
    <c r="A6" t="s"><v>' . $idx['Existing Owner'] . '</v></c>
    <c r="B6" t="s"><v>' . $idx['existing@wonogiri.id'] . '</v></c>
    <c r="D6" t="s"><v>' . $idx['L'] . '</v></c>
    <c r="E6" t="s"><v>' . $idx['Toko Existing'] . '</v></c>
  </row>
</sheetData></worksheet>';
            $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
            $zip->close();

            $uploaded = new UploadedFile(
                $tmpPath,
                'data_umkm.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            );

            $response = $this->actingAs($admin)->post(route('admin.users.import'), [
                'file' => $uploaded,
            ]);

            $response->assertRedirect()->assertSessionHas('warning');
            $importResult = session('import_result');
            $this->assertIsArray($importResult);
            $this->assertSame('partial', $importResult['status']);
            $this->assertSame(3, $importResult['imported']);
            $this->assertSame(2, $importResult['skipped']);

            $siti = User::where('email', 'siti@wonogiri.id')->firstOrFail();
            $dewi = User::where('email', 'dewi@wonogiri.id')->firstOrFail();
            $agus = User::where('email', 'agus@wonogiri.id')->firstOrFail();

            $this->assertTrue(Hash::check('PojokUmkm2026!', $siti->password));
            $this->assertTrue(Hash::check('PojokUmkm2026!', $agus->password));
            $this->assertTrue(Hash::check('Rahasia123!', $dewi->password));

            $this->assertEquals(1, User::where('email', 'siti@wonogiri.id')->count());
            $this->assertEquals(1, User::where('email', 'existing@wonogiri.id')->count());
            $this->assertDatabaseHas('umkm_profiles', ['user_id' => $dewi->id, 'business_name' => 'Batik Dewi']);
        } finally {
            @unlink($tmpPath);
        }
    }

    public function test_import_excel_accepts_files_over_5mb_up_to_20mb_and_rejects_oversized_files(): void
    {
        $admin = $this->createPrimaryAdmin();

        $csvHeader = "nama_pemilik,email,password,gender,nama_usaha,no_whatsapp,kecamatan,desa\n";
        $csvRow = "Rina Sari,rina.csv@wonogiri.id,CsvPass123!,P,Bakso Rina,081234567899,Wonogiri,Giritirto\n";
        $blankPadding = str_repeat(str_repeat(' ', 65536) . "\n", 100);
        $overFiveMbCsv = UploadedFile::fake()->createWithContent('umkm_6mb.csv', $csvHeader . $csvRow . $blankPadding);

        $this->assertGreaterThan(5 * 1024 * 1024, $overFiveMbCsv->getSize());

        $okResponse = $this->actingAs($admin)->post(route('admin.users.import'), [
            'file' => $overFiveMbCsv,
        ]);

        $okResponse->assertRedirect()
            ->assertSessionDoesntHaveErrors(['file'])
            ->assertSessionHas('success');

        $rina = User::where('email', 'rina.csv@wonogiri.id')->firstOrFail();
        $this->assertTrue(Hash::check('CsvPass123!', $rina->password));

        $tooLargeFile = UploadedFile::fake()->create(
            'kebesaran.xlsx',
            21000,
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        $failResponse = $this->actingAs($admin)->post(route('admin.users.import'), [
            'file' => $tooLargeFile,
        ]);

        $failResponse->assertSessionHasErrors(['file']);
    }

    public function test_umkm_import_modal_shows_upload_only_without_column_guide_table(): void
    {
        $admin = $this->createPrimaryAdmin();

        $response = $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'umkm']));

        $response->assertOk()
            ->assertSee('Import Akun & Toko UMKM dari Excel', false)
            ->assertSee('Pilih File Spreadsheet (.xlsx / .csv)', false)
            ->assertSee('Maksimal ukuran file: 20MB.', false)
            ->assertDontSee('Daftar Kolom Template Excel Resmi', false);
    }
}
