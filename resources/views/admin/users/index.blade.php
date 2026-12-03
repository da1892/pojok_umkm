@extends('layouts.admin')

@section('page_title', $currentRole === 'admin' ? 'Manajemen Administrator' : 'Manajemen Pelaku UMKM')

@section('content')
<div class="space-y-6">
    <!-- Header Page & Flash Message -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 text-sm flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="flex-1 font-medium leading-relaxed">
            {{ session('success') }}
        </div>
    </div>
    @endif

    @if(session('warning'))
    <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-4 text-sm flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div class="flex-1 font-medium leading-relaxed">
            {{ session('warning') }}
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 text-sm flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="flex-1 font-medium leading-relaxed">
            {{ session('error') }}
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 text-sm flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="flex-1 leading-relaxed">
            <p class="font-bold">Gagal menyimpan perubahan:</p>
            <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs sm:text-sm font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <!-- SUMMARY CARDS -->
    @if($currentRole === 'umkm')
    <!-- 3 Kartu Ringkasan Khusus Pelaku UMKM -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Card 1: Total Pelaku UMKM -->
        <div class="bg-gradient-to-br from-white via-white to-amber-50/40 rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-2xl bg-amber-100/80 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200/70 shadow-2xs group-hover:scale-105 transition-transform">
                <svg class="w-6 h-6 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Pelaku UMKM</p>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($totalUmkmUsers) }}</h3>
                <p class="text-[11px] text-slate-500 font-medium">Akun pelaku usaha terdaftar</p>
            </div>
        </div>

        <!-- Card 2: Toko Terverifikasi -->
        <div class="bg-gradient-to-br from-white via-white to-emerald-50/40 rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100/80 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200/70 shadow-2xs group-hover:scale-105 transition-transform">
                <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">UMKM Terverifikasi</p>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($totalVerifiedUmkms) }}</h3>
                <p class="text-[11px] text-slate-500 font-medium">Toko aktif di direktori publik</p>
            </div>
        </div>

        <!-- Card 3: Total Produk -->
        <div class="bg-gradient-to-br from-white via-white to-blue-50/40 rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-2xl bg-blue-100/80 text-blue-800 flex items-center justify-center shrink-0 border border-blue-200/70 shadow-2xs group-hover:scale-105 transition-transform">
                <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Produk UMKM</p>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($totalProductsCount) }}</h3>
                <p class="text-[11px] text-slate-500 font-medium">Koleksi produk di etalase</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Container Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <!-- Filter & Actions Bar -->
        <div class="p-5 sm:p-6 border-b border-slate-200/80 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
                        {{ $currentRole === 'admin' ? 'Daftar Akun Administrator Dinas' : 'Daftar Pelaku UMKM Terdaftar' }}
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $currentRole === 'admin' ? 'bg-red-100 text-[#800000] border border-red-200' : 'bg-amber-100 text-amber-900 border border-amber-200' }}">
                        {{ $users->total() }} Data
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    {{ $currentRole === 'admin'
                        ? 'Kelola akun staf dinas yang memiliki akses pengelolaan sistem Pojok UMKM.'
                        : 'Daftar resmi pelaku usaha mikro Wonogiri yang telah terdaftar di sistem.' }}
                </p>
            </div>

            <!-- Toolbar Actions & Search (Sejajar dan Rapi Seperti Pada Umumnya) -->
            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Search Form -->
                <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center">
                    <input type="hidden" name="role" value="{{ $currentRole }}">
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="{{ $currentRole === 'admin' ? 'Cari nama atau email...' : 'Cari nama, email, toko UMKM...' }}" 
                               class="pl-9 pr-8 py-2 text-xs sm:text-sm font-medium text-slate-800 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-red-500/20 focus:border-[#800000] outline-none shadow-2xs transition-all w-56 sm:w-64" style="height: 40px;">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        @if(request('search'))
                        <a href="{{ route('admin.users.index', ['role' => $currentRole]) }}" class="absolute right-2.5 top-2.5 p-0.5 text-slate-400 hover:text-slate-600 rounded-full hover:bg-slate-200 transition-colors" title="Hapus Pencarian">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                        @endif
                    </div>
                </form>

                @if($currentRole === 'umkm')
                <!-- Tombol Template Excel -->
                <a href="{{ route('admin.users.template') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-300/80 rounded-xl transition-all shadow-2xs hover:shadow-xs shrink-0 cursor-pointer" style="height: 40px;" title="Unduh format template Excel (.XLSX) untuk import massal">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Unduh Template (.XLSX)</span>
                </a>

                <!-- Tombol Import Excel -->
                <button type="button" onclick="openImportModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-300 rounded-xl transition-all shadow-2xs hover:shadow-xs cursor-pointer shrink-0" style="height: 40px;">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Import Excel / CSV</span>
                </button>

                <!-- Tombol Tambah Akun UMKM -->
                <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-[#800000] to-[#991b1b] hover:from-[#660000] hover:to-[#800000] rounded-xl shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all cursor-pointer shrink-0" style="height: 40px;">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Akun UMKM</span>
                </a>
                @else
                <!-- Tombol Tambah Admin Baru -->
                <button type="button" onclick="openAddAdminModal()" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-[#800000] to-[#991b1b] hover:from-[#660000] hover:to-[#800000] rounded-xl shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all cursor-pointer shrink-0" style="height: 40px;">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Admin Baru</span>
                </button>
                @endif
            </div>
        </div>

        <!-- Table (Format Standar & Profesional Seperti Pada Umumnya) -->
        <div class="overflow-x-auto table-scrollbar -mx-px">
            <table class="w-full min-w-[760px] text-left text-xs sm:text-sm border-collapse">
                <thead class="bg-slate-50/90 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="w-12 px-3.5 py-3.5 text-center whitespace-nowrap">No</th>
                        @if($currentRole === 'admin')
                        <th class="px-5 py-3.5 whitespace-nowrap">Nama Administrator</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Email</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Peran / Hak Akses</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap">Status</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap">Terdaftar</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap sticky right-0 bg-slate-50/95 backdrop-blur-xs z-10 border-l border-slate-200/80 shadow-[-4px_0_6px_-2px_rgba(0,0,0,0.04)]">Aksi</th>
                        @else
                        <th class="px-4 py-3 whitespace-nowrap">Nama Pemilik</th>
                        <th class="px-4 py-3">Nama Usaha / Toko</th>
                        <th class="px-3.5 py-3 whitespace-nowrap">No. WhatsApp</th>
                        <th class="px-4 py-3">Alamat / Wilayah</th>
                        <th class="px-3 py-3 text-center whitespace-nowrap">Total Produk</th>
                        <th class="px-3.5 py-3 text-center whitespace-nowrap">Terdaftar</th>
                        <th class="px-4 py-3 text-center whitespace-nowrap sticky right-0 bg-slate-50/95 backdrop-blur-xs z-10 border-l border-slate-200/80 shadow-[-4px_0_6px_-2px_rgba(0,0,0,0.04)]">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                    @php
                        $rowBgClass = $loop->even ? 'bg-slate-100' : 'bg-white';
                    @endphp
                    <tr class="{{ $rowBgClass }} hover:bg-slate-200/45 transition-colors">
                        <!-- Nomor Urut -->
                        <td class="w-12 px-3.5 py-3.5 align-middle text-center text-xs font-semibold text-slate-500 whitespace-nowrap">
                            {{ $users->firstItem() ? $users->firstItem() + $loop->index : $loop->iteration }}
                        </td>

                        @if($currentRole === 'admin')
                        <!-- [ADMIN] 1. Nama Administrator -->
                        <td class="px-5 py-3.5 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-[#800000] to-[#b91c1c] text-white flex items-center justify-center font-black text-xs shadow-2xs shrink-0 ring-2 ring-red-100">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 text-sm flex items-center gap-1.5 leading-snug">
                                        <span>{{ $user->name }}</span>
                                        @if($user->id === auth()->id())
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 border border-blue-200 shrink-0">(Anda)</span>
                                        @endif
                                    </div>
                                    <span class="text-[11px] text-slate-400 font-medium">Staf Pengelola Sistem</span>
                                </div>
                            </div>
                        </td>

                        <!-- [ADMIN] 2. Email -->
                        <td class="px-5 py-3.5 align-middle text-xs sm:text-sm text-slate-700 font-medium">
                            <a href="mailto:{{ $user->email }}" class="inline-flex items-center gap-1.5 hover:text-[#800000] transition-colors" title="Kirim email ke {{ $user->email }}">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>{{ $user->email }}</span>
                            </a>
                        </td>

                        <!-- [ADMIN] 3. Peran / Hak Akses -->
                        <td class="px-5 py-3.5 align-middle whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-[#800000] border border-red-200">
                                <svg class="w-3.5 h-3.5 text-[#800000]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                Administrator Dinas
                            </span>
                        </td>

                        <!-- [ADMIN] 4. Status Akun -->
                        <td class="px-4 py-3.5 align-middle text-center whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Aktif
                            </span>
                        </td>

                        <!-- [ADMIN] 5. Terdaftar -->
                        <td class="px-4 py-3.5 align-middle text-center whitespace-nowrap text-xs text-slate-500 font-medium">
                            <span>{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
                        </td>

                        <!-- [ADMIN] 6. Aksi -->
                        <td class="px-4 py-3.5 align-middle text-center whitespace-nowrap sticky right-0 {{ $rowBgClass }} transition-colors z-10 border-l border-slate-100 shadow-[-4px_0_6px_-2px_rgba(0,0,0,0.04)]">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button" 
                                        onclick="openResetPasswordModal('{{ $user->id }}', '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')" 
                                        data-tooltip="Ubah / Reset Kata Sandi" 
                                        title="Ubah / Reset Kata Sandi"
                                        class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white border border-amber-200/80 flex items-center justify-center transition-all duration-200 shadow-2xs cursor-pointer">
                                    <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                </button>

                                @if($user->id !== auth()->id())
                                @php $hasUserOrUmkmPair = $user->hasUmkmStore() || $user->role !== 'admin'; @endphp
                                <button type="button" 
                                        onclick="confirmDeleteUser('{{ $user->id }}', '{{ addslashes($user->name) }}', 'admin', {{ $hasUserOrUmkmPair ? 'true' : 'false' }})"
                                        data-tooltip="{{ $hasUserOrUmkmPair ? 'Hapus Akses Admin (User/UMKM Tetap Aktif)' : 'Hapus Akun Admin Permanen' }}" 
                                        title="{{ $hasUserOrUmkmPair ? 'Hapus Akses Admin (User/UMKM Tetap Aktif)' : 'Hapus Akun Admin Permanen' }}"
                                        class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200/80 flex items-center justify-center transition-all duration-200 shadow-2xs cursor-pointer">
                                    <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                <form id="delete-user-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="delete_scope" value="admin">
                                </form>
                                @endif
                            </div>
                        </td>

                        @else
                        <!-- [UMKM] 1. Pelaku Usaha (Nama & Email, Inisial Avatar) -->
                        <td class="px-4 py-3 align-top">
                            <div class="flex items-start gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-[#800000] to-[#b91c1c] text-white flex items-center justify-center font-bold text-xs shadow-2xs shrink-0 ring-2 ring-red-100 mt-0.5">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 leading-snug flex items-center gap-1.5 flex-wrap">
                                        <span>{{ $user->name }}</span>
                                        @if($user->id === auth()->id())
                                        <span class="px-1.5 py-0.2 rounded text-[10px] font-bold bg-blue-100 text-blue-700 shrink-0">(Anda)</span>
                                        @endif
                                        @if($user->isAdmin())
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-100 text-[#800000] border border-red-200 shrink-0">+ Admin</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-slate-500 font-medium break-all mt-0.5">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- [UMKM] 2. Nama UMKM -->
                        <td class="px-4 py-3 align-top">
                            @if($user->umkmProfile)
                            <div class="min-w-0">
                                <a href="{{ route('admin.umkm.show', $user->umkmProfile->id) }}" class="font-bold text-slate-900 hover:text-[#800000] transition-colors inline-flex items-center gap-1 leading-snug group" title="Lihat Profil UMKM">
                                    <span>{{ $user->umkmProfile->business_name }}</span>
                                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#800000] transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <div class="mt-1 flex flex-wrap items-center gap-1">
                                    @if($user->umkmProfile->nib)
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-mono font-semibold bg-slate-100 text-slate-600 border border-slate-200/80" title="Nomor Induk Berusaha">
                                        <span>NIB:</span>
                                        <span>{{ $user->umkmProfile->nib }}</span>
                                    </span>
                                    @endif
                                    @if($user->umkmProfile->pirt)
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-mono font-semibold bg-amber-50 text-amber-700 border border-amber-200/80" title="Izin P-IRT (Pangan Industri Rumah Tangga)">
                                        <span>P-IRT:</span>
                                        <span>{{ $user->umkmProfile->pirt }}</span>
                                    </span>
                                    @endif
                                    @if($user->umkmProfile->halal)
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-mono font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80" title="Sertifikat Halal">
                                        <span>Halal:</span>
                                        <span>{{ $user->umkmProfile->halal }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            @else
                            <span class="text-xs text-slate-400 italic">Belum ada profil</span>
                            @endif
                        </td>

                        <!-- [UMKM] 3. No. HP / WhatsApp -->
                        <td class="px-3.5 py-3 align-top whitespace-nowrap">
                            @if($user->umkmProfile && $user->umkmProfile->phone)
                            @php
                                $cleanPhone = preg_replace('/[^0-9]/', '', $user->umkmProfile->phone);
                                if (str_starts_with($cleanPhone, '0')) {
                                    $cleanPhone = '62' . substr($cleanPhone, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/90 transition-all shadow-2xs group" title="Chat WhatsApp Pelaku Usaha">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2z"/></svg>
                                <span>{{ $user->umkmProfile->phone }}</span>
                            </a>
                            @else
                            <span class="text-slate-300 text-xs">-</span>
                            @endif
                        </td>

                        <!-- [UMKM] 4. Alamat / Wilayah -->
                        <td class="px-4 py-3 align-top">
                            @if($user->umkmProfile)
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-800 leading-snug flex items-start gap-1">
                                    <svg class="w-3.5 h-3.5 text-[#800000] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                    <div>
                                        <span>Kec. {{ $user->umkmProfile->district ?: 'Wonogiri' }}</span>@if($user->umkmProfile->village)<span class="text-slate-500 font-normal">, Ds. {{ $user->umkmProfile->village }}</span>@endif
                                    </div>
                                </div>
                                @if($user->umkmProfile->address)
                                <p class="text-[11px] text-slate-500 mt-0.5 pl-4.5 leading-snug" title="{{ $user->umkmProfile->address }}">
                                    {{ $user->umkmProfile->address }}
                                </p>
                                @endif
                            </div>
                            @else
                            <span class="text-slate-300 text-xs">-</span>
                            @endif
                        </td>

                        <!-- [UMKM] 5. Produk -->
                        <td class="px-3 py-3 align-top text-center whitespace-nowrap">
                            @if($user->umkmProfile)
                            @php
                                $productsCount = $user->umkmProfile->products->count();
                                $productsList = $user->umkmProfile->products->map(function($p) {
                                    return [
                                        'id' => $p->id,
                                        'name' => $p->name,
                                        'category' => $p->category,
                                        'status' => $p->status,
                                        'image' => $p->image_path ? asset('storage/' . $p->image_path) : 'https://placehold.co/100x100/f1f5f9/94a3b8?text=Produk',
                                        'edit_url' => route('admin.product.edit', $p->id)
                                    ];
                                });
                            @endphp
                            <div class="inline-flex items-center gap-1">
                                <button type="button" 
                                    onclick='openProductsListModal("{{ addslashes($user->umkmProfile->business_name) }}", "{{ route('admin.users.product.create', $user->umkmProfile->id) }}", {{ json_encode($productsList) }})'
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold transition-all cursor-pointer group shadow-2xs {{ $productsCount > 0 ? 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 border border-slate-200' }}"
                                    title="Klik untuk melihat / mengelola produk toko ini">
                                    <svg class="w-3.5 h-3.5 {{ $productsCount > 0 ? 'text-emerald-600' : 'text-slate-400' }} group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                    <span>{{ $productsCount }} Produk</span>
                                </button>
                                <a href="{{ route('admin.users.product.create', $user->umkmProfile->id) }}" 
                                   title="Tambah Produk Baru untuk Toko Ini"
                                   class="w-6 h-6 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center transition-all shadow-2xs text-xs font-black cursor-pointer">
                                    +
                                </a>
                            </div>
                            @else
                            <span class="text-slate-300">-</span>
                            @endif
                        </td>

                        <!-- [UMKM] 6. Terdaftar -->
                        <td class="px-3.5 py-3 align-top text-center whitespace-nowrap text-xs text-slate-500 font-medium">
                            <span>{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
                        </td>

                        <!-- [UMKM] 7. Aksi -->
                        <td class="px-4 py-3 align-top text-center whitespace-nowrap sticky right-0 {{ $rowBgClass }} transition-colors z-10 border-l border-slate-100 shadow-[-4px_0_6px_-2px_rgba(0,0,0,0.04)]">
                            <div class="flex items-center justify-center gap-1.5">
                                @if($user->umkmProfile)
                                <!-- Tombol Edit Detail & Profil UMKM -->
                                <a href="{{ route('admin.umkm.edit', ['id' => $user->umkmProfile->id, 'redirect_to' => 'users']) }}" 
                                   data-tooltip="Edit Detail & Profil UMKM" 
                                   title="Edit Detail & Profil UMKM"
                                   class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-200/80 flex items-center justify-center transition-all duration-200 shadow-2xs cursor-pointer">
                                    <svg class="w-3.5 h-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                @endif

                                @if(!$user->isAdmin())
                                <button type="button"
                                        onclick="confirmPromoteAdmin('{{ $user->id }}', '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')"
                                        data-tooltip="Jadikan Admin"
                                        title="Jadikan Admin"
                                        class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200/80 flex items-center justify-center transition-all duration-200 shadow-2xs cursor-pointer">
                                    <svg class="w-3.5 h-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </button>
                                <form id="promote-admin-form-{{ $user->id }}" action="{{ route('admin.users.promote_admin', $user->id) }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                                @endif

                                <button type="button" 
                                        onclick="openResetPasswordModal('{{ $user->id }}', '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')" 
                                        data-tooltip="Ubah / Reset Kata Sandi" 
                                        title="Ubah / Reset Kata Sandi"
                                        class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white border border-amber-200/80 flex items-center justify-center transition-all duration-200 shadow-2xs cursor-pointer">
                                    <svg class="w-3.5 h-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                </button>

                                @if($user->id !== auth()->id())
                                @php $hasAdminPair = $user->isAdmin(); @endphp
                                <button type="button" 
                                        onclick="confirmDeleteUser('{{ $user->id }}', '{{ addslashes($user->name) }}', 'umkm', {{ $hasAdminPair ? 'true' : 'false' }})"
                                        data-tooltip="{{ $hasAdminPair ? 'Hapus Data UMKM (Akun Admin Tetap Aktif)' : 'Hapus Akun Pengguna' }}" 
                                        title="{{ $hasAdminPair ? 'Hapus Data UMKM (Akun Admin Tetap Aktif)' : 'Hapus Akun Pengguna' }}"
                                        class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200/80 flex items-center justify-center transition-all duration-200 shadow-2xs cursor-pointer">
                                    <svg class="w-3.5 h-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                <form id="delete-user-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="delete_scope" value="umkm">
                                </form>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $currentRole === 'admin' ? '7' : '8' }}" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <p class="text-sm font-bold text-slate-700">Tidak ada data {{ $currentRole === 'admin' ? 'administrator' : 'pelaku UMKM' }} yang sesuai.</p>
                                <p class="text-xs text-slate-400 mt-1">Gunakan kata kunci pencarian lain atau buat akun baru.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-4 border-t border-slate-200">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

<!-- ==================================================== -->
<!-- MODAL DAFTAR PRODUK TOKO (LIHAT PRODUK DI TOKO TERSEBUT) -->
<!-- ==================================================== -->
<div id="productsListModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-slate-200 overflow-hidden transform transition-all flex flex-col max-h-[85vh]">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900" id="productsModalStoreTitle">Daftar Produk Toko</h3>
                    <p class="text-xs text-slate-500">Semua produk yang terdaftar di toko UMKM ini</p>
                </div>
            </div>
            <button type="button" onclick="closeProductsListModal()" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Scrollable Product List -->
        <div class="p-6 overflow-y-auto flex-1 space-y-3" id="productsListContainer">
            <!-- Dynamic Content via Javascript -->
        </div>

        <!-- Footer -->
        <div class="p-4 sm:p-5 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between shrink-0">
            <button type="button" onclick="closeProductsListModal()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition-colors cursor-pointer">
                Tutup
            </button>
            <a id="productsModalAddBtn" href="#" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ Tambah Produk untuk Toko Ini</span>
            </a>
        </div>
    </div>
</div>

<!-- ==================================================== -->
<!-- MODAL TAMBAH ADMINISTRATOR BARU (MENDUKUNG MULTI-ROLE) -->
<!-- ==================================================== -->
@if($currentRole === 'admin')
<div id="addAdminModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden transform transition-all max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-red-100 text-[#800000] flex items-center justify-center font-bold">
                    <svg class="w-5 h-5 text-[#800000]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tambah Administrator Baru</h3>
                    <p class="text-xs text-slate-500">Buat akun admin baru</p>
                </div>
            </div>
            <button type="button" onclick="closeAddAdminModal()" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('admin.users.admin.store') }}" method="POST" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <input type="hidden" name="admin_mode" id="admin_mode_input" value="new">

            @if($errors->hasAny(['name', 'email', 'password']))
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium space-y-1">
                @foreach($errors->all() as $err)
                    <p>&bull; {{ $err }}</p>
                @endforeach
            </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email Login <span class="text-red-500">*</span></label>
                    <input type="email" id="admin_new_email_input" name="email" value="{{ old('email') }}" required autocomplete="off"
                           oninput="scheduleAdminEmailCheck(350)" onblur="scheduleAdminEmailCheck(0)"
                           placeholder="Contoh: haryanto@wonogirikab.go.id"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs sm:text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-red-500/20 focus:border-[#800000] outline-none">
                    <div id="emailLookupFeedback" class="hidden mt-2 p-3 rounded-xl border text-xs leading-relaxed"></div>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label class="block text-xs font-bold text-slate-700">Nama Lengkap Administrator <span class="text-red-500">*</span></label>
                        <span id="adminNameAutoBadge" class="hidden text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                            Otomatis dari akun terdaftar
                        </span>
                    </div>
                    <input type="text" id="admin_new_name_input" name="name" value="{{ old('name') }}" required placeholder="Contoh: Bpk. Haryanto, S.Sos" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs sm:text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-red-500/20 focus:border-[#800000] outline-none">
                </div>

                <div id="adminPasswordWrapper">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700">Kata Sandi Akun <span class="text-red-500">*</span></label>
                        <button type="button" onclick="generateRandomPassAdmin()" class="text-[10px] font-bold text-amber-700 hover:text-amber-900 bg-amber-100 hover:bg-amber-200 px-2 py-0.5 rounded-md transition-colors cursor-pointer">
                            ⚡ Acak Sandi
                        </button>
                    </div>
                    <input type="text" id="admin_new_pass_input" name="password" required minlength="6" value="{{ old('password', 'AdminWonogiri2026!') }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs sm:text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-red-500/20 focus:border-[#800000] outline-none">
                    <p class="text-[11px] text-slate-500 mt-1.5">Jika email sudah terdaftar sebagai User/UMKM, akun langsung otomatis memakai nama dan sandi yang sudah terdaftar.</p>
                </div>

                <div id="existingPasswordNotice" class="hidden p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 leading-relaxed">
                    <p class="font-bold text-slate-800 mb-0.5">Kata Sandi Akun Terdaftar Dipertahankan</p>
                    <p>Akun memakai kata sandi yang sudah terdaftar. Gunakan tombol <strong>Reset Sandi</strong> (ikon kunci) di daftar admin jika ingin mengganti sandi.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeAddAdminModal()" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="submitAddAdminBtn" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-[#800000] hover:bg-[#600000] rounded-xl shadow-xs transition-colors cursor-pointer">
                    <span>Simpan Administrator</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- ==================================================== -->
<!-- MODAL IMPORT EXCEL / CSV -->
<!-- ==================================================== -->
@if($currentRole === 'umkm')
<div id="importModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[92vh] shadow-2xl border border-slate-200 overflow-hidden transform transition-all flex flex-col">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Import Akun & Toko UMKM dari Excel</h3>
                    <p class="text-xs text-slate-500">Mendukung file spreadsheet <strong>.xlsx</strong> dan <strong>.csv</strong></p>
                </div>
            </div>
            <button type="button" onclick="closeImportModal()" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-4 overflow-y-auto">
            @csrf

            <!-- Step Guidance -->
            <div class="bg-emerald-50/70 border border-emerald-200/80 rounded-2xl p-4 text-xs text-emerald-950 space-y-3">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <p class="font-extrabold flex items-center gap-1.5 text-emerald-900 text-xs sm:text-sm">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Daftar Kolom Template Excel Resmi:
                    </p>
                    <a href="{{ route('admin.users.template') }}" class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold text-emerald-800 bg-emerald-100 hover:bg-emerald-200 rounded-lg transition-colors border border-emerald-300">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh File Template (.XLSX)</span>
                    </a>
                </div>

                <!-- Tabel Panduan Kolom yang Jelas -->
                <div class="overflow-x-auto rounded-xl border border-emerald-200 bg-white shadow-2xs">
                    <table class="w-full text-left text-[11px] border-collapse">
                        <thead class="bg-emerald-100/70 text-emerald-900 font-bold text-[10px] uppercase tracking-wider">
                            <tr>
                                <th class="px-2.5 py-1.5 border-b border-emerald-200">Nama Kolom di Template</th>
                                <th class="px-2 py-1.5 border-b border-emerald-200 text-center">Status</th>
                                <th class="px-2.5 py-1.5 border-b border-emerald-200">Penjelasan & Format</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-100 text-slate-700">
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">nama_pemilik</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Nama lengkap pelaku UMKM (cth: <em>Budi Santoso</em>)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">email</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Email login akun (otomatis dibuatkan sistem jika dikosongkan)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">password</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Kata sandi akun (default: <em>PojokUmkm2026!</em> jika kosong)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">gender</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Jenis kelamin: isi dengan <strong>L</strong> (Laki-laki) atau <strong>P</strong> (Perempuan)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">nama_usaha</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-red-100 text-red-700">Wajib</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Nama toko atau brand UMKM (cth: <em>Mete Berkah Wonogiri</em>)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">no_whatsapp</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-amber-100 text-amber-800">Dianjurkan</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Nomor kontak WhatsApp aktif (cth: <em>081234567890</em>)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">kecamatan</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-amber-100 text-amber-800">Dianjurkan</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Kecamatan di Kabupaten Wonogiri (cth: <em>Wonogiri</em>, <em>Baturetno</em>)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">desa</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Nama kelurahan atau desa lokasi usaha (cth: <em>Giriwono</em>)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">alamat</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Alamat lengkap fisik toko / tempat produksi</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">kategori_produk</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Kategori usaha (cth: <em>Makanan & Minuman</em>, <em>Kerajinan</em>, <em>Batik/Fashion</em>)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">NIB</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Nomor Induk Berusaha 13 digit dari sistem OSS</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">P-IRT</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Izin Pangan Industri Rumah Tangga (khusus produk makanan/minuman)</td>
                            </tr>
                            <tr>
                                <td class="px-2.5 py-1.5 font-bold font-mono text-slate-900 whitespace-nowrap">Sertifikat Halal</td>
                                <td class="px-2 py-1.5 text-center whitespace-nowrap"><span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">Opsional</span></td>
                                <td class="px-2.5 py-1.5 text-slate-600">Nomor sertifikat halal resmi dari BPJPH / Kemenag</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="text-[10px] text-emerald-800">
                    * Sistem secara otomatis mengabaikan baris contoh bawaan template dan mendeteksi data yang sudah pernah terdaftar (duplikat).
                </p>
            </div>

            <!-- Upload Field -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih File Spreadsheet (.xlsx / .csv)</label>
                <input type="file" name="file" accept=".xlsx,.csv,.txt" required class="w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50 p-3">
                <p class="text-[10px] text-slate-400 mt-1">Maksimal ukuran file: 5MB.</p>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeImportModal()" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Proses Import Data</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- ==================================================== -->
<!-- MODAL RESET PASSWORD -->
<!-- ==================================================== -->
<div id="resetModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-red-100 text-[#800000] flex items-center justify-center font-bold">
                    <svg class="w-5 h-5 text-[#800000]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Ubah Kata Sandi</h3>
                    <p class="text-xs text-slate-500" id="resetModalUserLabel">Pengguna</p>
                </div>
            </div>
            <button type="button" onclick="closeResetModal()" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="resetPasswordForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru (Min. 6 Karakter)</label>
                <div class="relative">
                    <input type="text" id="new_password_input" name="password" required minlength="6" placeholder="Masukkan kata sandi baru" class="w-full pl-3 pr-24 py-2.5 text-xs sm:text-sm font-semibold text-slate-800 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-red-500/20 focus:border-[#800000] outline-none">
                    <button type="button" onclick="generateRandomPass()" class="absolute right-2 top-2 px-2 py-1 text-[10px] font-bold text-amber-700 bg-amber-100 hover:bg-amber-200 rounded-lg transition-colors cursor-pointer">
                        Acak Sandi
                    </button>
                </div>
                <p class="text-[10px] text-slate-400 mt-1">Sandi ini akan langsung aktif dan dapat digunakan untuk login.</p>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeResetModal()" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-[#800000] hover:bg-[#600000] rounded-xl shadow-xs transition-colors cursor-pointer">
                    <span>Simpan Sandi Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Modal Daftar Produk Toko
function openProductsListModal(storeName, addProductUrl, products) {
    document.getElementById('productsModalStoreTitle').textContent = 'Produk Toko: ' + storeName;
    document.getElementById('productsModalAddBtn').href = addProductUrl;

    const container = document.getElementById('productsListContainer');
    container.innerHTML = '';

    if (!products || products.length === 0) {
        container.innerHTML = `
            <div class="text-center py-10 text-slate-400">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="font-bold text-slate-700 text-sm">Belum ada produk di toko ini.</p>
                <p class="text-xs text-slate-400 mt-0.5">Klik tombol di bawah untuk menambahkan produk pertama.</p>
            </div>
        `;
    } else {
        products.forEach(function(p) {
            const item = document.createElement('div');
            item.className = 'flex items-center justify-between gap-3 p-3 bg-slate-50 border border-slate-200/80 rounded-2xl hover:bg-slate-100/70 transition-colors';
            item.innerHTML = `
                <div class="flex items-center gap-3 min-w-0">
                    <img src="${p.image}" alt="${p.name}" class="w-12 h-12 rounded-xl object-cover bg-white border border-slate-200 shrink-0">
                    <div class="min-w-0">
                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm truncate">${p.name}</h4>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-[10px] font-bold bg-slate-200 text-slate-700 px-2 py-0.5 rounded-md">${p.category || 'Umum'}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${p.status === 'verified' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200'}">
                        ${p.status === 'verified' ? 'Disetujui' : 'Pending'}
                    </span>
                    <a href="${p.edit_url}" class="p-1.5 text-slate-500 hover:text-[#800000] bg-white border border-slate-200 rounded-lg hover:bg-red-50 transition-colors" title="Edit Produk">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                </div>
            `;
            container.appendChild(item);
        });
    }

    document.getElementById('productsListModal').classList.remove('hidden');
}

function closeProductsListModal() {
    document.getElementById('productsListModal').classList.add('hidden');
}

// Modal Tambah Admin Baru
let adminEmailCheckTimer = null;
let adminEmailCheckSeq = 0;
let savedManualAdminName = '';
let isAdminNameAutoLocked = false;

function openAddAdminModal() {
    const modal = document.getElementById('addAdminModal');
    if (modal) modal.classList.remove('hidden');

    const emailInput = document.getElementById('admin_new_email_input');
    if (emailInput && emailInput.value.trim() !== '') {
        scheduleAdminEmailCheck(0);
    } else {
        resetAdminEmailLookupUI();
    }
}
function closeAddAdminModal() {
    const modal = document.getElementById('addAdminModal');
    if (modal) modal.classList.add('hidden');
}
function scheduleAdminEmailCheck(delay = 350) {
    if (adminEmailCheckTimer) {
        clearTimeout(adminEmailCheckTimer);
    }
    adminEmailCheckTimer = setTimeout(runAdminEmailCheck, delay);
}
function resetAdminEmailLookupUI() {
    const feedback = document.getElementById('emailLookupFeedback');
    const nameInput = document.getElementById('admin_new_name_input');
    const nameBadge = document.getElementById('adminNameAutoBadge');
    const passWrapper = document.getElementById('adminPasswordWrapper');
    const passInput = document.getElementById('admin_new_pass_input');
    const existingPassNotice = document.getElementById('existingPasswordNotice');
    const submitBtn = document.getElementById('submitAddAdminBtn');

    if (feedback) {
        feedback.className = 'hidden mt-2 p-3 rounded-xl border text-xs leading-relaxed';
        feedback.replaceChildren();
    }
    if (nameInput) {
        if (isAdminNameAutoLocked) {
            nameInput.value = savedManualAdminName;
        }
        isAdminNameAutoLocked = false;
        nameInput.readOnly = false;
        nameInput.required = true;
        nameInput.classList.remove('bg-slate-100', 'text-slate-600', 'cursor-not-allowed');
        nameInput.classList.add('bg-slate-50', 'text-slate-900');
    }
    if (nameBadge) nameBadge.classList.add('hidden');
    if (passWrapper) passWrapper.classList.remove('hidden');
    if (passInput) {
        passInput.disabled = false;
        passInput.required = true;
        if (passInput.value.trim() === '') {
            passInput.value = 'AdminWonogiri2026!';
        }
    }
    if (existingPassNotice) existingPassNotice.classList.add('hidden');
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        submitBtn.classList.add('cursor-pointer');
    }
}
function renderEmailLookupMessage(feedback, toneClass, prefixText, strongName, suffixText) {
    feedback.className = `mt-2 p-3 rounded-xl border text-xs leading-relaxed ${toneClass}`;
    feedback.replaceChildren();

    const p = document.createElement('p');
    p.appendChild(document.createTextNode(prefixText));

    if (strongName) {
        const strong = document.createElement('strong');
        strong.textContent = strongName;
        p.appendChild(strong);
    }
    if (suffixText) {
        p.appendChild(document.createTextNode(suffixText));
    }
    feedback.appendChild(p);
}
async function runAdminEmailCheck() {
    const emailInput = document.getElementById('admin_new_email_input');
    if (!emailInput) return;

    const email = emailInput.value.trim();
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        resetAdminEmailLookupUI();
        return;
    }

    const seq = ++adminEmailCheckSeq;
    try {
        const basePath = "{{ parse_url(route('admin.users.check_admin_email'), PHP_URL_PATH) }}";
        const url = `${basePath}?email=${encodeURIComponent(email)}`;
        const response = await fetch(url, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!response.ok || seq !== adminEmailCheckSeq) return;

        const data = await response.json();
        if (seq !== adminEmailCheckSeq) return;

        const feedback = document.getElementById('emailLookupFeedback');
        const nameInput = document.getElementById('admin_new_name_input');
        const nameBadge = document.getElementById('adminNameAutoBadge');
        const passWrapper = document.getElementById('adminPasswordWrapper');
        const passInput = document.getElementById('admin_new_pass_input');
        const existingPassNotice = document.getElementById('existingPasswordNotice');
        const submitBtn = document.getElementById('submitAddAdminBtn');

        if (data.status === 'existing_user') {
            if (nameInput && !isAdminNameAutoLocked) {
                savedManualAdminName = nameInput.value;
            }
            if (nameInput) {
                isAdminNameAutoLocked = true;
                nameInput.value = data.name || '';
                nameInput.readOnly = true;
                nameInput.required = false;
                nameInput.classList.remove('bg-slate-50', 'text-slate-900');
                nameInput.classList.add('bg-slate-100', 'text-slate-600', 'cursor-not-allowed');
            }
            if (nameBadge) nameBadge.classList.remove('hidden');
            if (passWrapper) passWrapper.classList.add('hidden');
            if (passInput) {
                passInput.disabled = true;
                passInput.required = false;
            }
            if (existingPassNotice) existingPassNotice.classList.remove('hidden');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.add('cursor-pointer');
            }
            if (feedback) {
                const suffix = data.has_umkm && data.umkm_name
                    ? ` (UMKM: ${data.umkm_name}).`
                    : ' (User Terdaftar).';
                renderEmailLookupMessage(
                    feedback,
                    'bg-emerald-50 border-emerald-200 text-emerald-900',
                    'Email sudah terdaftar atas nama ',
                    data.name || '-',
                    suffix
                );
            }
            return;
        }

        if (data.status === 'already_admin') {
            resetAdminEmailLookupUI();
            if (feedback) {
                renderEmailLookupMessage(
                    feedback,
                    'bg-red-50 border-red-200 text-red-800',
                    'Email ini atas nama ',
                    data.name || '-',
                    ' sudah terdaftar sebagai Administrator.'
                );
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('cursor-pointer');
            }
            return;
        }

        resetAdminEmailLookupUI();
        if (data.status === 'new' && feedback) {
            renderEmailLookupMessage(
                feedback,
                'bg-slate-50 border-slate-200 text-slate-600',
                'Email belum terdaftar — akan dibuat akun ',
                'Administrator baru',
                '.'
            );
        }
    } catch (e) {
        // Diamkan kegagalan jaringan sementara; validasi tetap berjalan saat submit.
    }
}
function generateRandomPassAdmin() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#';
    let pass = 'Admin';
    for (let i = 0; i < 4; i++) {
        pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    pass += '!2026';
    const input = document.getElementById('admin_new_pass_input');
    if (input) input.value = pass;
}

function confirmPromoteAdmin(userId, userName, userEmail) {
    const msg = `Akun <strong>"${userName}"</strong> (${userEmail}) akan diberi hak akses <strong>Administrator Dinas</strong> secara <strong>Multi-Role</strong>.<br><span class="text-xs text-emerald-700 mt-2 block font-medium">Data & akses toko UMKM/User lamanya tetap aman dan tidak dihapus.</span>`;
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Jadikan Administrator?',
            html: msg,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Beri Akses Admin',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-slate-100',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-sm shadow-sm',
                cancelButton: 'rounded-xl font-semibold px-5 py-2.5 text-sm shadow-sm'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('promote-admin-form-' + userId);
                if (form) form.submit();
            }
        });
    } else if (confirm(`Jadikan "${userName}" (${userEmail}) sebagai Administrator?`)) {
        const form = document.getElementById('promote-admin-form-' + userId);
        if (form) form.submit();
    }
}

// Modal Import Excel
function openImportModal() {
    const modal = document.getElementById('importModal');
    if (modal) modal.classList.remove('hidden');
}
function closeImportModal() {
    const modal = document.getElementById('importModal');
    if (modal) modal.classList.add('hidden');
}

// Modal Reset Sandi
function openResetPasswordModal(userId, name, email) {
    const form = document.getElementById('resetPasswordForm');
    form.action = "{{ url('/admin/users') }}/" + userId + "/reset-password";
    document.getElementById('resetModalUserLabel').textContent = name + ' (' + email + ')';
    document.getElementById('new_password_input').value = 'PojokUmkm' + Math.floor(100 + Math.random() * 900) + '!';
    document.getElementById('resetModal').classList.remove('hidden');
}
function closeResetModal() {
    document.getElementById('resetModal').classList.add('hidden');
}

function generateRandomPass() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#';
    let pass = 'Pojok';
    for (let i = 0; i < 4; i++) {
        pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    pass += '!2026';
    document.getElementById('new_password_input').value = pass;
}

function confirmDeleteUser(userId, userName, scope = 'umkm', hasOtherRole = false) {
    const safeName = String(userName || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    let title = 'Hapus Akun Pengguna?';
    let htmlMsg = `Apakah Anda yakin ingin menghapus akun <strong>"${safeName}"</strong>?<br><span class="text-xs text-red-500 mt-2 block font-medium">Peringatan: Akun ini beserta seluruh datanya akan dihapus secara permanen.</span>`;
    let plainMsg = `Apakah Anda yakin ingin menghapus akun "${userName}"?`;

    if (scope === 'admin' && hasOtherRole) {
        title = 'Hapus Akses Admin?';
        htmlMsg = `Hapus <strong>"${safeName}"</strong> dari daftar Administrator?<br><span class="text-xs text-emerald-700 mt-2 block font-medium">Akun pengguna dan data UMKM miliknya tetap aktif dan tidak ikut terhapus.</span>`;
        plainMsg = `Hapus akses Administrator untuk "${userName}"? Akun pengguna dan data UMKM tetap aktif.`;
    } else if (scope === 'umkm' && hasOtherRole) {
        title = 'Hapus Data UMKM?';
        htmlMsg = `Hapus data profil &amp; produk UMKM milik <strong>"${safeName}"</strong>?<br><span class="text-xs text-emerald-700 mt-2 block font-medium">Akun Administrator miliknya tetap aktif dan tidak ikut terhapus.</span>`;
        plainMsg = `Hapus data UMKM milik "${userName}"? Akun Administrator tetap aktif.`;
    }

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: title,
            html: htmlMsg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-slate-100',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-sm shadow-sm',
                cancelButton: 'rounded-xl font-semibold px-5 py-2.5 text-sm shadow-sm'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-user-form-' + userId);
                if (form) form.submit();
            }
        });
    } else {
        if (confirm(plainMsg)) {
            const form = document.getElementById('delete-user-form-' + userId);
            if (form) form.submit();
        }
    }
}

if (window.location.hash === '#modal-import') {
    openImportModal();
}

@if($currentRole === 'admin' && $errors->hasAny(['name', 'email', 'password']))
    openAddAdminModal();
@endif
</script>
@endsection
