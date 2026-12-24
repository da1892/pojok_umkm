@extends('user.layouts.app')

@section('content')

<!-- Hero Header Section -->
<div class="relative w-full overflow-hidden text-white flex items-center justify-center text-center pt-10 pb-8 sm:pt-12 sm:pb-10"
     style="filter: brightness(1.05) contrast(1.02); background: linear-gradient(180deg, rgba(128, 0, 0, 0.82) 0%, rgba(88, 10, 10, 0.88) 55%, rgba(45, 10, 10, 0.94) 100%), url('{{ asset('img/hero_wonogiri_3.jpg') }}') center 30% / cover no-repeat;">
    <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/15 backdrop-blur-md border border-white/25 text-white mb-2.5 shadow-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
            Portal Statistik & Potensi Usaha Resmi
        </span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mb-2 tracking-tight">
            Statistik & Data Usaha Wonogiri
        </h1>
        <p class="text-xs sm:text-sm text-red-100 max-w-2xl mx-auto leading-relaxed mb-3.5 font-medium">
            Transparansi data resmi usaha terdaftar berdasarkan Nomor Induk Berusaha (NIB), klasifikasi skala usaha, KBLI, investasi, dan sebaran wilayah di 25 kecamatan Kabupaten Wonogiri.
        </p>

        <div class="inline-flex flex-wrap items-center justify-center gap-3 px-4 py-1.5 rounded-full bg-black/25 backdrop-blur-sm border border-white/15 text-[11px] text-white/95">
            <span><strong class="text-amber-300">{{ number_format($totalPelakuUsaha ?? 0, 0, ',', '.') }}</strong> Usaha</span>
            <span class="text-white/40">&bull;</span>
            <span><strong class="text-amber-300">{{ number_format($totalKecamatan ?? 25, 0, ',', '.') }}</strong> Kecamatan</span>
            <span class="text-white/40">&bull;</span>
            <span><strong class="text-amber-300">{{ number_format($totalDesa ?? 294, 0, ',', '.') }}</strong> Desa/Kelurahan</span>
        </div>
    </div>
</div>

<!-- Main Content -->
<div style="background-color: #FAF9F6;" class="min-h-screen py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        @if(!empty($dbError))
            <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-4 text-xs sm:text-sm font-medium">
                {{ $dbError }}
            </div>
        @endif

        @php
            $formatRupiahRingkas = function ($angka) {
                $val = (float) $angka;
                if ($val >= 1000000000000) {
                    return 'Rp ' . number_format($val / 1000000000000, 2, ',', '.') . ' T';
                }
                if ($val >= 1000000000) {
                    return 'Rp ' . number_format($val / 1000000000, 2, ',', '.') . ' M';
                }
                if ($val >= 1000000) {
                    return 'Rp ' . number_format($val / 1000000, 1, ',', '.') . ' Jt';
                }
                return 'Rp ' . number_format($val, 0, ',', '.');
            };
        @endphp

        <!-- 4 Summary KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Usaha</p>
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">{{ number_format($totalPelakuUsaha ?? 0, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-emerald-700 font-semibold mt-1">Usaha Terdaftar Ber-NIB</p>
                </div>
                <span class="w-11 h-11 rounded-xl bg-red-50 text-[#800000] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </span>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Cakupan Wilayah</p>
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">{{ $totalKecamatan ?? 25 }} <span class="text-xs font-semibold text-slate-400">Kecamatan</span></p>
                    <p class="text-[11px] text-blue-700 font-semibold mt-1">{{ number_format($totalDesa ?? 294, 0, ',', '.') }} Desa & Kelurahan</p>
                </div>
                <span class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tenaga Kerja</p>
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">{{ number_format($totalTenagaKerja ?? 0, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-amber-700 font-semibold mt-1">Orang Terserap</p>
                </div>
                <span class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Nilai Investasi</p>
                    <p class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $formatRupiahRingkas($totalInvestasi ?? 0) }}</p>
                    <p class="text-[11px] text-emerald-700 font-semibold mt-1">Akumulasi Modal Usaha</p>
                </div>
                <span class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
        </div>

        <!-- Ringkasan Skala Kategori Usaha (Klik untuk Filter Cepat) -->
        @if(isset($perKategori) && count($perKategori) > 0)
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($perKategori as $kat)
                @php
                    $isActiveKat = ($selectedKategori ?? '') === $kat->kode_kategori;
                    $pct = ($totalPelakuUsaha ?? 0) > 0 ? round(($kat->total / $totalPelakuUsaha) * 100, 1) : 0;
                @endphp
                <a href="{{ route('statistik', array_filter(['q' => $search, 'kecamatan' => $selectedKecamatan, 'kategori' => $isActiveKat ? null : $kat->kode_kategori])) }}"
                   class="rounded-2xl p-4 border transition-all {{ $isActiveKat ? 'bg-[#800000] text-white border-[#800000] shadow-md' : 'bg-white text-slate-800 border-slate-200/90 hover:border-[#800000]/50 shadow-2xs' }}">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span>{{ $kat->nama_kategori }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] {{ $isActiveKat ? 'bg-white/20 text-white' : 'bg-red-50 text-[#800000]' }}">{{ $pct }}%</span>
                    </div>
                    <div class="text-lg sm:text-xl font-black mt-1.5">
                        {{ number_format($kat->total, 0, ',', '.') }}
                        <span class="text-[11px] font-medium {{ $isActiveKat ? 'text-red-100' : 'text-slate-400' }}">usaha</span>
                    </div>
                    @if(!empty($kat->keterangan))
                        <p class="text-[10px] mt-1 line-clamp-1 {{ $isActiveKat ? 'text-red-100' : 'text-slate-500' }}">{{ $kat->keterangan }}</p>
                    @endif
                </a>
            @endforeach
        </div>
        @endif

        <!-- Filter & Search Form -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/90 shadow-xs">
            <form action="{{ route('statistik') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <div class="md:col-span-5 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    </div>
                    <input type="text"
                           name="q"
                           value="{{ $search ?? '' }}"
                           placeholder="Cari NIB, nama usaha/perusahaan, penanggung jawab, KBLI, bidang usaha, alamat..."
                           class="w-full pl-10 pr-3 py-2.5 text-xs sm:text-sm font-medium bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-[#800000] focus:ring-2 focus:ring-red-500/15 text-slate-900">
                </div>

                <div class="md:col-span-3">
                    <select name="kecamatan" class="w-full px-3 py-2.5 text-xs sm:text-sm font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-[#800000] text-slate-800">
                        <option value="">Semua Kecamatan (25)</option>
                        @foreach($kecamatanList ?? [] as $kec)
                            <option value="{{ $kec->kode }}" {{ ($selectedKecamatan ?? '') === (string) $kec->kode ? 'selected' : '' }}>
                                Kec. {{ $kec->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select name="kategori" class="w-full px-3 py-2.5 text-xs sm:text-sm font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-[#800000] text-slate-800">
                        <option value="">Semua Skala Usaha</option>
                        @foreach($kategoriList ?? [] as $katOpt)
                            <option value="{{ $katOpt->kode_kategori }}" {{ ($selectedKategori ?? '') === (string) $katOpt->kode_kategori ? 'selected' : '' }}>
                                {{ $katOpt->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 bg-[#800000] hover:bg-[#660000] text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl shadow-xs transition-colors cursor-pointer">
                        Filter
                    </button>
                    @if(!empty($search) || !empty($selectedKecamatan) || !empty($selectedKategori))
                        <a href="{{ route('statistik') }}" class="px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 text-xs font-bold transition-colors" title="Reset Filter">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Direktori Data Usaha -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Direktori Data Usaha Terdaftar</h2>
                    <p class="text-xs text-slate-500">
                        Menampilkan
                        <strong>{{ number_format($pelakuUsaha->firstItem() ?? 0, 0, ',', '.') }}</strong>–<strong>{{ number_format($pelakuUsaha->lastItem() ?? 0, 0, ',', '.') }}</strong>
                        dari total <strong>{{ number_format($pelakuUsaha->total(), 0, ',', '.') }}</strong> usaha terdaftar
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-red-50 text-[#800000] border border-red-100 self-start sm:self-auto">
                    Halaman {{ $pelakuUsaha->currentPage() }} / {{ max(1, $pelakuUsaha->lastPage()) }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-extrabold text-slate-600 uppercase tracking-wider">
                            <th class="py-3.5 px-4 w-12 text-center">No</th>
                            <th class="py-3.5 px-4">NIB</th>
                            <th class="py-3.5 px-4">Nama Usaha / Perusahaan</th>
                            <th class="py-3.5 px-4">Bidang Usaha & KBLI</th>
                            <th class="py-3.5 px-4">Skala Usaha</th>
                            <th class="py-3.5 px-4">Wilayah & Alamat</th>
                            <th class="py-3.5 px-4 text-right">Investasi & SDM</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                        @forelse($pelakuUsaha as $index => $row)
                            @php
                                $badgeClass = match($row->kode_kategori) {
                                    'U.Mik' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    'U.K'   => 'bg-blue-50 text-blue-800 border-blue-200',
                                    'U.M'   => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'U.B'   => 'bg-purple-50 text-purple-800 border-purple-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <tr class="hover:bg-red-50/30 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-500">
                                    {{ ($pelakuUsaha->firstItem() ?? 1) + $index }}
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs font-bold text-slate-800 whitespace-nowrap">
                                    {{ $row->nib }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900">{{ $row->nama_perusahaan }}</div>
                                    @if(!empty($row->nama_pemilik))
                                        <div class="text-[11px] text-slate-500 mt-0.5">Pemilik: {{ $row->nama_pemilik }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 max-w-xs">
                                    <div class="font-semibold text-slate-800 line-clamp-2">{{ $row->jenis_usaha }}</div>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-mono text-[10px] font-bold">
                                        KBLI: {{ $row->kbli }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                        {{ $row->nama_kategori ?? $row->kode_kategori }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 max-w-xs">
                                    <div class="font-bold text-slate-800 text-xs">
                                        {{ $row->nama_kecamatan ? 'Kec. ' . $row->nama_kecamatan : '-' }}
                                        @if(!empty($row->nama_desa))
                                            <span class="text-slate-400">&bull;</span> <span class="font-semibold text-slate-600">{{ $row->nama_desa }}</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-2">{{ $row->alamat }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="font-bold text-slate-900 text-xs">{{ $formatRupiahRingkas($row->nilai_investasi ?? 0) }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ number_format($row->jumlah_tenaga_kerja ?? 0, 0, ',', '.') }} Tenaga Kerja</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 px-4 text-center">
                                    <p class="text-sm font-bold text-slate-600">Tidak ada data usaha yang ditemukan.</p>
                                    <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian atau reset filter wilayah dan skala usaha.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pelakuUsaha->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $pelakuUsaha->links() }}
                </div>
            @endif
        </div>

    </div>
</div>

@endsection
