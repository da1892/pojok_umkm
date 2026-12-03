<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Closure;
use Illuminate\Http\Request;
use App\Models\User\UmkmProfile;
use App\Models\User\Product;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if (auth()->check() && auth()->user()->isPrimaryAdmin()) {
                    return redirect()->route('dashboard')
                        ->with('warning', 'Akun administrator utama tidak digunakan untuk pendaftaran maupun pengelolaan toko UMKM.');
                }

                return $next($request);
            },
        ];
    }

    public function index()
    {
        $user = auth()->user();
        $umkm = $user->umkmProfile;

        if (!$umkm) {
            return view('user.store.register');
        }

        $products = $umkm->products()->latest()->get();
        $consultationsCount = \App\Models\Consultation::where('user_id', $user->id)->count();
        return view('user.store.dashboard', compact('umkm', 'products', 'consultationsCount'));
    }

    public function profile()
    {
        $user = auth()->user();
        $umkm = $user->umkmProfile;

        if (!$umkm) {
            return redirect()->route('toko.create');
        }

        $productsCount = $umkm->products()->count();
        $consultationsCount = \App\Models\Consultation::where('user_id', $user->id)->count();
        return view('user.store.profile', compact('umkm', 'productsCount', 'consultationsCount'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $umkm = $user->umkmProfile;

        if (!$umkm) {
            return redirect()->route('toko.create');
        }

        $request->validate($this->getUmkmValidationRules(), $this->getUmkmValidationMessages());

        $data = [
            'business_name' => $request->business_name,
            'owner_name' => $request->owner_name,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'province' => $request->province ?: 'Jawa Tengah',
            'regency' => $request->regency ?: 'Kabupaten Wonogiri',
            'district' => $request->district,
            'village' => $request->village,
            'postal_code' => $request->postal_code,
            'address' => $request->address,
            'nib' => $request->nib,
            'pirt' => $request->pirt,
            'halal_cert' => $request->halal_cert,
            'description' => $request->description,
            'map_link' => $request->map_link,
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('umkm', 'public');
        }

        $wasRejected = ($umkm->status === 'rejected');
        if ($wasRejected) {
            $data['status'] = 'pending';
        }

        $umkm->update($data);

        $successMsg = $wasRejected
            ? 'Profil UMKM berhasil diperbarui dan diajukan ulang ke Admin! Status UMKM Anda saat ini kembali Menunggu Persetujuan.'
            : 'Profil UMKM berhasil diperbarui!';

        return redirect()->route('toko.profile')->with('success', $successMsg);
    }

    public function resubmitVerification()
    {
        $user = auth()->user();
        $umkm = $user->umkmProfile;

        if (!$umkm) {
            return redirect()->route('toko.create');
        }

        if ($umkm->status === 'verified') {
            return redirect()->route('toko.index')->with('success', 'UMKM Anda sudah berstatus Disetujui.');
        }

        $umkm->update(['status' => 'pending']);

        return redirect()->route('toko.index')->with('success', 'Pengajuan verifikasi ulang UMKM berhasil dikirim! Status UMKM Anda kini kembali Menunggu Persetujuan dari Administrator.');
    }

    public function create()
    {
        if (auth()->user()->umkmProfile) {
            return redirect()->route('toko.index');
        }
        return view('user.store.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->getUmkmValidationRules(), $this->getUmkmValidationMessages());

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('umkm', 'public');
        }

        auth()->user()->umkmProfile()->create([
            'business_name' => $request->business_name,
            'image_path' => $imagePath,
            'owner_name' => $request->owner_name,
            'gender' => $request->gender,
            'province' => $request->province ?: 'Jawa Tengah',
            'regency' => $request->regency ?: 'Kabupaten Wonogiri',
            'district' => $request->district,
            'village' => $request->village,
            'postal_code' => $request->postal_code,
            'address' => $request->address,
            'phone' => $request->phone,
            'nib' => $request->nib,
            'pirt' => $request->pirt,
            'halal_cert' => $request->halal_cert,
            'description' => $request->description,
            'map_link' => $request->map_link,
            'status' => 'pending'
        ]);

        $user = auth()->user();
        $userUpdates = ['role' => 'umkm'];
        if ($user->isAdmin()) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'is_admin')) {
                $userUpdates['is_admin'] = true;
            } else {
                $userUpdates = [];
            }
        }
        if (!empty($userUpdates)) {
            $user->update($userUpdates);
        }

        return redirect()->route('toko.index')->with('success', 'Pendaftaran UMKM berhasil dikirim! Menunggu verifikasi dari Admin.');
    }

    public function createProduct()
    {
        $umkm = auth()->user()->umkmProfile;
        if (!$umkm) {
            return redirect()->route('toko.index');
        }

        if ($umkm->status !== 'verified') {
            return redirect()->route('toko.index')->with('error', 'Profil UMKM Anda saat ini masih berstatus ' . ($umkm->status === 'pending' ? 'Menunggu Persetujuan' : 'Ditolak') . '. Anda belum dapat menambahkan produk baru hingga disetujui oleh admin.');
        }

        return view('user.store.product_create');
    }

    public function storeProduct(Request $request)
    {
        $umkm = auth()->user()->umkmProfile;
        if (!$umkm) {
            return redirect()->route('toko.index');
        }

        if ($umkm->status !== 'verified') {
            return redirect()->route('toko.index')->with('error', 'Profil UMKM Anda belum disetujui oleh admin.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120'
        ], [
            'images.max' => 'Maksimal 5 foto produk dapat diunggah.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5MB.'
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if (count($imagePaths) < 5) {
                    $imagePaths[] = $file->store('products', 'public');
                }
            }
        } elseif ($request->hasFile('image')) {
            $imagePaths[] = $request->file('image')->store('products', 'public');
        }

        if (empty($imagePaths)) {
            return back()->withErrors(['images' => 'Wajib mengunggah minimal 1 foto produk.'])->withInput();
        }

        $primaryImage = $imagePaths[0];

        $umkm->products()->create([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'price' => null,
            'image_path' => $primaryImage,
            'images' => $imagePaths,
            'status' => 'pending'
        ]);

        return redirect()->route('toko.index')->with('success', 'Produk berhasil ditambahkan! Menunggu verifikasi admin sebelum tampil di katalog.');
    }

    public function consultations()
    {
        $user = auth()->user();
        $umkm = $user->umkmProfile;
        $productsCount = $umkm ? $umkm->products()->count() : 0;
        $consultations = \App\Models\Consultation::where('user_id', $user->id)->latest()->get();
        return view('user.store.consultations', compact('consultations', 'umkm', 'productsCount'));
    }

    public function destroyProduct($id)
    {
        $product = \App\Models\User\Product::where('id', $id)->whereHas('umkmProfile', function($q) {
            $q->where('user_id', auth()->id());
        })->firstOrFail();
        
        $product->delete();
        
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function editProduct($id)
    {
        $product = \App\Models\User\Product::where('id', $id)->whereHas('umkmProfile', function($q) {
            $q->where('user_id', auth()->id());
        })->firstOrFail();
        
        return view('user.store.product_edit', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = \App\Models\User\Product::where('id', $id)->whereHas('umkmProfile', function($q) {
            $q->where('user_id', auth()->id());
        })->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120'
        ], [
            'images.max' => 'Maksimal 5 foto produk dapat diunggah.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5MB.'
        ]);

        $data = [
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'price' => null,
        ];

        $newImagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if (count($newImagePaths) < 5) {
                    $newImagePaths[] = $file->store('products', 'public');
                }
            }
        } elseif ($request->hasFile('image')) {
            $newImagePaths[] = $request->file('image')->store('products', 'public');
        }

        if (!empty($newImagePaths)) {
            $data['images'] = $newImagePaths;
            $data['image_path'] = $newImagePaths[0];
        }

        $wasRejected = ($product->status === 'rejected');
        if ($wasRejected) {
            $data['status'] = 'pending';
        }

        $product->update($data);

        $successMsg = $wasRejected 
            ? 'Produk berhasil diperbarui dan diajukan ulang ke Admin! Status produk saat ini kembali Menunggu Persetujuan.' 
            : 'Produk berhasil diperbarui!';

        return redirect()->route('toko.index')->with('success', $successMsg);
    }

    private function deleteUmkmAndMedia(UmkmProfile $umkm): string
    {
        $businessName = $umkm->business_name;

        if ($umkm->image_path && Storage::disk('public')->exists($umkm->image_path)) {
            Storage::disk('public')->delete($umkm->image_path);
        }

        foreach ($umkm->products as $product) {
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }
            if (!empty($product->images) && is_array($product->images)) {
                foreach ($product->images as $img) {
                    if ($img && Storage::disk('public')->exists($img)) {
                        Storage::disk('public')->delete($img);
                    }
                }
            }
            $product->delete();
        }

        $umkm->delete();

        return $businessName;
    }

    public function destroyStore(Request $request)
    {
        $user = auth()->user();
        $umkm = $user->umkmProfile;

        if (!$umkm) {
            return redirect()->route('toko.index');
        }

        $businessName = $this->deleteUmkmAndMedia($umkm);

        if ($user->isAdmin()) {
            $user->update(['role' => 'admin']);
        }

        return redirect()->route('toko.index')->with('warning', "Akun UMKM '{$businessName}' beserta seluruh katalog produknya telah berhasil dihapus dari sistem Pojok UMKM.");
    }

    public function destroyAccount(Request $request)
    {
        $user = auth()->user();
        $umkm = $user->umkmProfile;

        if ($umkm) {
            $this->deleteUmkmAndMedia($umkm);
        }

        // Jika akun ini juga Administrator, jangan hapus login Administratornya.
        if ($user->isAdmin()) {
            $user->update(['role' => 'admin']);
            return redirect()->route('dashboard')->with('warning', 'Data UMKM berhasil dihapus. Akun Administrator Anda tetap aktif.');
        }

        \Illuminate\Support\Facades\Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('warning', 'Akun pengguna dan seluruh data UMKM Anda telah berhasil dihapus secara permanen dari sistem Pojok UMKM Wonogiri.');
    }

    private function getUmkmValidationRules(): array
    {
        return [
            'business_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'gender' => 'required|string|in:Laki-laki,Perempuan',
            'phone' => ['required', 'string', 'min:10', 'max:25'],
            'province' => 'nullable|string|max:100',
            'regency' => 'nullable|string|max:100',
            'district' => 'required|string|max:100',
            'village' => 'required|string|max:100',
            'postal_code' => ['nullable', 'string', 'size:5', 'regex:/^[0-9]+$/'],
            'address' => 'required|string',
            'nib' => ['nullable', 'string', 'regex:/^[0-9]{13}$/'],
            'pirt' => ['nullable', 'string', 'min:15', 'max:35'],
            'halal_cert' => ['nullable', 'string', 'min:10', 'max:35'],
            'description' => 'nullable|string',
            'map_link' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];
    }

    private function getUmkmValidationMessages(): array
    {
        return [
            'nib.regex' => 'Nomor Induk Berusaha (NIB) wajib berupa tepat 13 digit angka standar OSS.',
            'gender.required' => 'Jenis kelamin pemilik UMKM wajib dipilih.',
            'gender.in' => 'Pilihan jenis kelamin tidak valid.',
            'pirt.min' => 'Nomor Sertifikasi PIRT minimal 15 karakter/digit standar BPOM/Dinkes.',
            'halal_cert.min' => 'Nomor Sertifikasi Halal minimal 10 karakter/digit standar BPJPH/MUI.',
            'postal_code.size' => 'Kode pos harus terdiri dari 5 digit angka.',
            'postal_code.regex' => 'Kode pos hanya boleh berisi angka.',
            'phone.min' => 'Nomor telepon/WhatsApp minimal 10 digit angka.',
            'image.image' => 'File foto profil harus berupa gambar.',
            'image.mimes' => 'Format foto profil harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto profil maksimal 5MB.',
        ];
    }
}

