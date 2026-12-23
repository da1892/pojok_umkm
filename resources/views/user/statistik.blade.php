@extends('user.layouts.app')

@push('styles')
<style>
    .stat-table-region {
        overflow: auto;
        max-inline-size: 100%;
        container-type: inline-size;
    }

    .stat-data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        --label-nib: "NIB";
        --label-wilayah: "Wilayah";
        --label-kbli: "KBLI & Jenis Usaha";
        --label-kategori: "Skala Usaha";
        --label-investasi: "Nilai Investasi";
        --label-tk: "Tenaga Kerja";
        --label-aksi: "Detail";
    }

    .stat-data-table thead {
        position: sticky;
        inset-block-start: 0;
        z-index: 10;
    }

    @container (width < 760px) {
        .stat-data-table,
        .stat-data-table thead,
        .stat-data-table tbody,
        .stat-data-table tr,
        .stat-data-table th,
        .stat-data-table td {
            display: block;
        }

        .stat-data-table thead {
            display: none;
        }

        .stat-data-table tbody tr {
            margin-block-end: 0.875rem;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            background: #ffffff;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .stat-data-table tbody th[scope="row"] {
            background: #fef2f2;
            border-bottom: 1px solid #fee2e2;
            padding: 0.75rem 1rem;
        }

        .stat-data-table tbody td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.625rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            text-align: right;
        }

        .stat-data-table tbody td:last-child {
            border-bottom: 0;
            justify-content: flex-end;
            background: #f8fafc;
        }

        .stat-data-table tbody td::before {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            text-align: left;
            flex-shrink: 0;
        }

        .stat-data-table tbody td.col-no {
            display: none;
        }

        .stat-data-table tbody td.col-nib::before { content: var(--label-nib); }
        .stat-data-table tbody td.col-wilayah::before { content: var(--label-wilayah); }
        .stat-data-table tbody td.col-kbli::before { content: var(--label-kbli); }
        .stat-data-table tbody td.col-kategori::before { content: var(--label-kategori); }
        .stat-data-table tbody td.col-investasi::before { content: var(--label-investasi); }
        .stat-data-table tbody td.col-tk::before { content: var(--label-tk); }
    }

    dialog#pelakuDetailDialog::backdrop {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
    }
</style>
@endpush

@section('content')
@php
    $formatCompactRupiah = static function (int|float $amount): string {
        if ($amount >= 1_000_000_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000_000_000, 2, ',', '.') . ' Triliun';
        }
        if ($amount >= 1_000_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000_000, 2, ',', '.') . ' Miliar';
        }
        if ($amount >= 1_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000, 1, ',', '.') . ' Juta';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    };

    $totalPelakuAll = max(0, (int) ($summary['total_pelaku'] ?? 0));
    $totalInvestasiAll = max(0, (int) ($summary['total_investasi'] ?? 0));
    $totalTkAll = max(0, (int) ($summary['total_tenaga_kerja'] ?? 0));
    $latestYear = (int) ($summary['latest_year'] ?? date('Y'));
    $totalKecAll = (int) ($summary['total_kecamatan'] ?? 0);
    $totalDesaAll = (int) ($summary['total_desa'] ?? 0);

    $maxKecTotal = 1;
    foreach ($kecamatanBreakdown as $kb) {
        if (($kb['total'] ?? 0) > $maxKecTotal) {
            $maxKecTotal = (int) $kb['total'];
        }
    }

    $activeKecName = '';
    foreach ($kecamatanOptions as $ko) {
        if ($ko['kode'] === ($filters['kecamatan'] ?? '')) {
            $activeKecName = $ko['nama'];
            break;
        }
    }

    $activeKatName = '';
    foreach ($kategoriBreakdown as $katItem) {
        if ($katItem['kode_kategori'] === ($filters['kategori'] ?? '')) {
            $activeKatName = $katItem['nama_kategori'];
            break;
        }
    }
@endphp

<!-- Compact Hero Header -->
<div class="relative w-full overflow-hidden text-white flex items-center justify-center text-center pt-10 pb-10 sm:pt-12 sm:pb-12"
     style="filter: brightness(1.05) contrast(1.02); background: linear-gradient(180deg, rgba(128, 0, 0, 0.78) 0%, rgba(15, 23, 42, 0.85) 100%), url('{{ asset('img/hero_wonogiri_2.jpg') }}') center 35% / cover no-repeat;">
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-semibold bg-white/15 backdrop-blur-md border border-white/25 text-white mb-2.5 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            Basis Data Statistik Resmi &bull; Pencatatan Tahun {{ $latestYear }}
        </span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mb-2 tracking-tight [text-shadow:_0_2px_10px_rgba(0,0,0,0.65)]">
            Statistik & Data Pelaku Usaha Kabupaten Wonogiri
        </h1>
        <p class="text-xs sm:text-sm text-white/90 max-w-2xl mx-auto leading-relaxed mb-4 font-medium">
            Rekapitulasi resmi sebaran pelaku usaha ber-NIB, skala kategori usaha, nilai investasi, dan penyerapan tenaga kerja di seluruh wilayah Kabupaten Wonogiri.
        </p>

        <div class="inline-flex flex-wrap items-center justify-center gap-3 px-4 py-1.5 rounded-full bg-black/30 backdrop-blur-sm border border-white/15 text-[11px] text-white/95">
            <span><strong class="text-amber-300">{{ number_format($totalPelakuAll, 0, ',', '.') }}</strong> Pelaku Usaha</span>
            <span class="text-white/40">&bull;</span>
            <span><strong class="text-amber-300">{{ $totalKecAll }}</strong> Kecamatan</span>
            <span class="text-white/40">&bull;</span>
            <span><strong class="text-amber-300">{{ $totalDesaAll }}</strong> Desa/Kelurahan</span>
        </div>
    </div>
</div>

<div style="background-color: #FAF9F6;" class="min-h-screen py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- 4 Key Summary Cards -->
        <section aria-label="Ringkasan Utama Statistik Pelaku Usaha" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Total Pelaku Usaha -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Pelaku Usaha</span>
                    <span class="w-10 h-10 rounded-xl bg-red-50 text-[#800000] flex items-center justify-center shrink-0 border border-red-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </span>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ number_format($totalPelakuAll, 0, ',', '.') }}</div>
                    <p class="text-xs text-slate-500 mt-1 font-medium">Unit usaha ber-NIB terdaftar</p>
                </div>
            </div>

            <!-- Card 2: Total Nilai Investasi -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Nilai Investasi</span>
                    <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-black text-emerald-700 tracking-tight">{{ $formatCompactRupiah($totalInvestasiAll) }}</div>
                    <p class="text-[11px] text-slate-500 mt-1 font-mono truncate" title="Rp {{ number_format($totalInvestasiAll, 0, ',', '.') }}">
                        Rp {{ number_format($totalInvestasiAll, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- Card 3: Total Tenaga Kerja -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Penyerapan Tenaga Kerja</span>
                    <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 border border-blue-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ number_format($totalTkAll, 0, ',', '.') }}</div>
                    <p class="text-xs text-slate-500 mt-1 font-medium">Orang tenaga kerja tercatat ({{ $latestYear }})</p>
                </div>
            </div>

            <!-- Card 4: Sebaran Wilayah -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Cakupan Wilayah</span>
                    <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 border border-amber-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $totalKecAll }} <span class="text-sm font-bold text-slate-500">Kecamatan</span></div>
                    <p class="text-xs text-slate-500 mt-1 font-medium">Tersebar di {{ $totalDesaAll }} Desa / Kelurahan</p>
                </div>
            </div>
        </section>

        <!-- 2 Visual Breakdown Cards: Skala Kategori Usaha & Sebaran Kecamatan -->
        @if(!empty($kategoriBreakdown) || !empty($kecamatanBreakdown))
        <section aria-label="Grafik Sebaran Kategori dan Kecamatan" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Left (5 cols): Kategori / Skala Usaha -->
            <div class="lg:col-span-5 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-3.5 mb-4 border-b border-slate-100">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Sebaran Skala Kategori Usaha</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Klik salah satu kategori untuk memfilter tabel pelaku usaha</p>
                        </div>
                        @if(!empty($filters['kategori']))
                            <a href="{{ route('statistik', array_filter( array_merge($filters, ['kategori' => '']) )) }}#tabel-pelaku-usaha" class="text-[11px] font-bold text-[#800000] hover:underline shrink-0">Semua Skala</a>
                        @endif
                    </div>

                    <div class="space-y-3">
                        @foreach($kategoriBreakdown as $kat)
                            @php
                                $pct = $totalPelakuAll > 0 ? round(($kat['total'] / $totalPelakuAll) * 100, 2) : 0;
                                $barWidth = $kat['total'] > 0 ? max(2, min(100, $pct)) : 0;
                                $isKatActive = ($filters['kategori'] ?? '') === $kat['kode_kategori'];
                                $badgeTheme = match($kat['kode_kategori']) {
                                    'U.Mik' => ['bar' => 'bg-[#800000]', 'pill' => 'bg-red-50 text-[#800000] border-red-200'],
                                    'U.K'   => ['bar' => 'bg-amber-500', 'pill' => 'bg-amber-50 text-amber-800 border-amber-200'],
                                    'U.M'   => ['bar' => 'bg-blue-600', 'pill' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                    default => ['bar' => 'bg-emerald-600', 'pill' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                };
                            @endphp
                            <a href="{{ route('statistik', array_filter(array_merge($filters, ['kategori' => $isKatActive ? '' : $kat['kode_kategori']]))) }}#tabel-pelaku-usaha"
                               class="block p-3.5 rounded-xl border transition-all {{ $isKatActive ? 'bg-red-50/60 border-[#800000] ring-2 ring-red-500/15' : 'bg-slate-50/70 hover:bg-slate-100/80 border-slate-200/80' }}">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold border {{ $badgeTheme['pill'] }} shrink-0">{{ $kat['kode_kategori'] }}</span>
                                        <span class="font-bold text-slate-900 text-xs sm:text-sm truncate">{{ $kat['nama_kategori'] }}</span>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="font-black text-slate-900 text-xs sm:text-sm">{{ number_format($kat['total'], 0, ',', '.') }}</span>
                                        <span class="text-[11px] text-slate-500 font-medium">({{ number_format($pct, 2, ',', '.') }}%)</span>
                                    </div>
                                </div>
                                @if(!empty($kat['keterangan']))
                                    <p class="text-[11px] text-slate-500 mb-2 leading-snug">{{ $kat['keterangan'] }}</p>
                                @endif
                                <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full {{ $badgeTheme['bar'] }} rounded-full transition-all duration-500" style="width: {{ $barWidth }}%;"></div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right (7 cols): Sebaran Pelaku Usaha per Kecamatan (25 Kecamatan) -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col">
                <div class="flex items-center justify-between gap-2 pb-3.5 mb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Sebaran Pelaku Usaha per Kecamatan ({{ count($kecamatanBreakdown) }} Wilayah)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Urutan kecamatan dengan populasi pelaku usaha tertinggi di Kabupaten Wonogiri</p>
                    </div>
                    @if(!empty($filters['kecamatan']))
                        <a href="{{ route('statistik', array_filter(array_merge($filters, ['kecamatan' => '', 'desa' => '']))) }}#tabel-pelaku-usaha" class="text-[11px] font-bold text-[#800000] hover:underline shrink-0">Reset Wilayah</a>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-[340px] overflow-y-auto pr-1">
                    @foreach($kecamatanBreakdown as $idx => $kec)
                        @php
                            $kecPct = $maxKecTotal > 0 ? round(($kec['total'] / $maxKecTotal) * 100, 1) : 0;
                            $isKecActive = ($filters['kecamatan'] ?? '') === $kec['kode'];
                        @endphp
                        <a href="{{ route('statistik', array_filter(array_merge($filters, ['kecamatan' => $isKecActive ? '' : $kec['kode'], 'desa' => '']))) }}#tabel-pelaku-usaha"
                           class="p-2.5 rounded-xl border transition-all flex flex-col justify-between {{ $isKecActive ? 'bg-red-50/70 border-[#800000] ring-2 ring-red-500/15' : 'bg-slate-50/70 hover:bg-slate-100 border-slate-200/70' }}">
                            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                <span class="font-bold text-slate-800 truncate">
                                    <span class="text-slate-400 font-mono text-[10px] mr-1">#{{ $idx + 1 }}</span>
                                    Kec. {{ $kec['nama'] }}
                                </span>
                                <span class="font-extrabold text-[#800000] shrink-0">{{ number_format($kec['total'], 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-200/80 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-[#800000] to-red-600 rounded-full" style="width: {{ max(3, $kecPct) }}%;"></div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Search & Filter Section + Data Table pelaku_usaha -->
        <section id="tabel-pelaku-usaha" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden scroll-mt-24">
            <div class="p-5 sm:p-6 border-b border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                    <div>
                        <h2 id="filter-pelaku-heading" class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                            Daftar Data Pelaku Usaha
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            Menampilkan data <code class="text-[11px] font-bold text-[#800000] bg-red-50 px-1.5 py-0.5 rounded">pelaku_usaha</code> terintegrasi dengan wilayah kecamatan/desa, skala usaha, nilai investasi, dan tenaga kerja.
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-red-50 border border-red-200/80 text-xs font-bold text-[#800000] self-start sm:self-auto shrink-0">
                        <span>Total Ditemukan:</span>
                        <span class="font-black text-sm">{{ number_format($pelakuUsaha->total(), 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Semantic <search> landmark with accessible labeled controls -->
                <search aria-label="Pencarian dan Filter Data Pelaku Usaha">
                    <form action="{{ route('statistik') }}#tabel-pelaku-usaha" method="GET" aria-labelledby="filter-pelaku-heading" class="space-y-3.5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                            <!-- Keyword Search -->
                            <div class="sm:col-span-2 lg:col-span-4">
                                <label for="stat-q" class="block text-xs font-bold text-slate-700 mb-1">Cari Pelaku Usaha / NIB / KBLI</label>
                                <input type="search"
                                       id="stat-q"
                                       name="q"
                                       value="{{ $filters['q'] ?? '' }}"
                                       placeholder="Ketik NIB, nama usaha, jenis usaha, KBLI, alamat..."
                                       autocorrect="off"
                                       autocapitalize="none"
                                       spellcheck="false"
                                       enterkeyhint="search"
                                       class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border-2 border-slate-300 rounded-xl text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#800000] focus:ring-4 focus:ring-red-500/15 transition-all">
                            </div>

                            <!-- Filter Kecamatan -->
                            <div class="lg:col-span-2">
                                <label for="stat-kecamatan" class="block text-xs font-bold text-slate-700 mb-1">Kecamatan</label>
                                <select id="stat-kecamatan"
                                        name="kecamatan"
                                        class="w-full px-3 py-2.5 text-xs sm:text-sm bg-white border-2 border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-[#800000] focus:ring-4 focus:ring-red-500/15 transition-all cursor-pointer">
                                    <option value="">Semua Kecamatan</option>
                                    @foreach($kecamatanOptions as $ko)
                                        <option value="{{ $ko['kode'] }}" {{ ($filters['kecamatan'] ?? '') === $ko['kode'] ? 'selected' : '' }}>
                                            {{ $ko['nama'] }} ({{ number_format($ko['total'], 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Filter Desa -->
                            <div class="lg:col-span-2">
                                <label for="stat-desa" class="block text-xs font-bold text-slate-700 mb-1">Desa / Kelurahan</label>
                                <select id="stat-desa"
                                        name="desa"
                                        data-selected="{{ $filters['desa'] ?? '' }}"
                                        class="w-full px-3 py-2.5 text-xs sm:text-sm bg-white border-2 border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-[#800000] focus:ring-4 focus:ring-red-500/15 transition-all cursor-pointer">
                                    <option value="">Semua Desa</option>
                                </select>
                            </div>

                            <!-- Filter Kategori Skala Usaha -->
                            <div class="lg:col-span-2">
                                <label for="stat-kategori" class="block text-xs font-bold text-slate-700 mb-1">Skala Usaha</label>
                                <select id="stat-kategori"
                                        name="kategori"
                                        class="w-full px-3 py-2.5 text-xs sm:text-sm bg-white border-2 border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-[#800000] focus:ring-4 focus:ring-red-500/15 transition-all cursor-pointer">
                                    <option value="">Semua Skala</option>
                                    @foreach($kategoriBreakdown as $katOpt)
                                        <option value="{{ $katOpt['kode_kategori'] }}" {{ ($filters['kategori'] ?? '') === $katOpt['kode_kategori'] ? 'selected' : '' }}>
                                            {{ $katOpt['nama_kategori'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Urutkan -->
                            <div class="lg:col-span-2">
                                <label for="stat-sort" class="block text-xs font-bold text-slate-700 mb-1">Urutkan</label>
                                <select id="stat-sort"
                                        name="sort"
                                        class="w-full px-3 py-2.5 text-xs sm:text-sm bg-white border-2 border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:border-[#800000] focus:ring-4 focus:ring-red-500/15 transition-all cursor-pointer">
                                    <option value="nib_asc" {{ ($filters['sort'] ?? 'nib_asc') === 'nib_asc' ? 'selected' : '' }}>NIB (Default)</option>
                                    <option value="nama_asc" {{ ($filters['sort'] ?? '') === 'nama_asc' ? 'selected' : '' }}>Nama Usaha (A–Z)</option>
                                    <option value="investasi_desc" {{ ($filters['sort'] ?? '') === 'investasi_desc' ? 'selected' : '' }}>Investasi Tertinggi</option>
                                    <option value="tk_desc" {{ ($filters['sort'] ?? '') === 'tk_desc' ? 'selected' : '' }}>Tenaga Kerja Terbanyak</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <div class="flex flex-wrap items-center gap-1.5 text-xs">
                                @if($hasFilter)
                                    <span class="text-slate-500 font-medium">Filter aktif:</span>
                                    @if(!empty($filters['q']))
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-semibold border border-slate-200">Kata kunci: "{{ $filters['q'] }}"</span>
                                    @endif
                                    @if($activeKecName !== '')
                                        <span class="px-2.5 py-1 rounded-lg bg-red-50 text-[#800000] font-semibold border border-red-200">Kec. {{ $activeKecName }}</span>
                                    @endif
                                    @if($activeKatName !== '')
                                        <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900 font-semibold border border-amber-200">{{ $activeKatName }}</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">Menampilkan seluruh basis data pelaku usaha Kabupaten Wonogiri.</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 ml-auto">
                                @if($hasFilter || ($filters['sort'] ?? 'nib_asc') !== 'nib_asc')
                                    <a href="{{ route('statistik') }}#tabel-pelaku-usaha" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors">
                                        Reset Filter
                                    </a>
                                @endif
                                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#800000] hover:bg-[#600000] shadow-xs transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    <span>Terapkan Filter</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </search>
            </div>

            <!-- Responsive Data Table Region -->
            <div tabindex="0" role="region" aria-labelledby="pelaku-usaha-table-caption" class="stat-table-region px-3 py-3 sm:px-0 sm:py-0">
                <table class="stat-data-table text-left text-sm">
                    <caption id="pelaku-usaha-table-caption" class="sr-only">
                        Tabel daftar pelaku usaha Kabupaten Wonogiri beserta NIB, wilayah, KBLI, skala usaha, investasi, dan tenaga kerja
                    </caption>
                    <thead class="bg-slate-100/95 border-b border-slate-200 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 w-12 text-center">No</th>
                            <th scope="col" class="px-4 py-3.5">Nama Usaha / Pelaku Usaha</th>
                            <th scope="col" class="px-3.5 py-3.5 whitespace-nowrap">NIB</th>
                            <th scope="col" class="px-3.5 py-3.5">Wilayah</th>
                            <th scope="col" class="px-3.5 py-3.5">KBLI &amp; Jenis Usaha</th>
                            <th scope="col" class="px-3.5 py-3.5 whitespace-nowrap">Skala Usaha</th>
                            <th scope="col" class="px-3.5 py-3.5 text-right whitespace-nowrap">Nilai Investasi</th>
                            <th scope="col" class="px-3.5 py-3.5 text-center whitespace-nowrap">Tenaga Kerja</th>
                            <th scope="col" class="px-4 py-3.5 text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pelakuUsaha as $index => $item)
                            @php
                                $rowNumber = ($pelakuUsaha->firstItem() ?? 1) + $index;
                                $katBadge = match($item->kode_kategori) {
                                    'U.Mik' => 'bg-red-50 text-[#800000] border-red-200',
                                    'U.K'   => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'U.M'   => 'bg-blue-50 text-blue-700 border-blue-200',
                                    default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                };
                                $detailPayload = [
                                    'nib' => (string) $item->nib,
                                    'nama_perusahaan' => (string) $item->nama_perusahaan,
                                    'nama_pemilik' => trim((string) ($item->nama_pemilik ?? '')) ?: '-',
                                    'alamat' => (string) ($item->alamat ?? '-'),
                                    'kecamatan' => (string) ($item->nama_kecamatan ?? '-'),
                                    'desa' => (string) ($item->nama_desa ?? '-'),
                                    'kbli' => (string) ($item->kbli ?? '-'),
                                    'jenis_usaha' => (string) ($item->jenis_usaha ?? '-'),
                                    'kode_kategori' => (string) ($item->kode_kategori ?? '-'),
                                    'nama_kategori' => (string) ($item->nama_kategori ?? $item->kode_kategori ?? '-'),
                                    'keterangan_kategori' => (string) ($item->keterangan_kategori ?? ''),
                                    'nilai_investasi' => 'Rp ' . number_format((int) ($item->nilai_investasi ?? 0), 0, ',', '.'),
                                    'tahun_investasi' => $item->tahun_investasi ?: $latestYear,
                                    'jumlah_tenaga_kerja' => number_format((int) ($item->jumlah_tenaga_kerja ?? 0), 0, ',', '.') . ' Orang',
                                    'tahun_tk' => $item->tahun_tk ?: $latestYear,
                                ];
                            @endphp
                            <tr class="{{ $loop->even ? 'bg-slate-50/70' : 'bg-white' }} hover:bg-red-50/35 transition-colors">
                                <td class="col-no px-4 py-3.5 text-center text-xs font-semibold text-slate-400">
                                    {{ number_format($rowNumber, 0, ',', '.') }}
                                </td>
                                <th scope="row" class="px-4 py-3.5 font-bold text-slate-900 text-left align-top">
                                    <div class="text-xs sm:text-sm font-extrabold text-[#800000] leading-snug">{{ $item->nama_perusahaan }}</div>
                                    @if(!empty($item->nama_pemilik) && strcasecmp(trim($item->nama_pemilik), trim($item->nama_perusahaan)) !== 0)
                                        <div class="text-[11px] font-semibold text-slate-600 mt-0.5">Pemilik: {{ $item->nama_pemilik }}</div>
                                    @endif
                                    <div class="text-[11px] font-normal text-slate-500 mt-0.5 line-clamp-1" title="{{ $item->alamat }}">
                                        {{ $item->alamat }}
                                    </div>
                                </th>
                                <td class="col-nib px-3.5 py-3.5 whitespace-nowrap align-top">
                                    <span class="inline-block font-mono text-xs font-bold text-slate-700 bg-slate-100 px-2 py-1 rounded-md border border-slate-200">
                                        {{ $item->nib }}
                                    </span>
                                </td>
                                <td class="col-wilayah px-3.5 py-3.5 align-top">
                                    <div class="text-xs font-bold text-slate-800 whitespace-nowrap">Kec. {{ $item->nama_kecamatan ?: '-' }}</div>
                                    <div class="text-[11px] text-slate-500 whitespace-nowrap">Ds./Kel. {{ $item->nama_desa ?: '-' }}</div>
                                </td>
                                <td class="col-kbli px-3.5 py-3.5 align-top max-w-xs">
                                    <span class="inline-block font-mono text-[10px] font-bold text-[#800000] bg-red-50 px-1.5 py-0.5 rounded border border-red-200/80 mb-0.5">
                                        KBLI {{ $item->kbli }}
                                    </span>
                                    <div class="text-xs text-slate-700 leading-snug line-clamp-2" title="{{ $item->jenis_usaha }}">
                                        {{ $item->jenis_usaha }}
                                    </div>
                                </td>
                                <td class="col-kategori px-3.5 py-3.5 whitespace-nowrap align-top">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $katBadge }}">
                                        {{ $item->nama_kategori ?: $item->kode_kategori }}
                                    </span>
                                </td>
                                <td class="col-investasi px-3.5 py-3.5 text-right whitespace-nowrap align-top">
                                    <div class="text-xs font-extrabold text-emerald-700">
                                        Rp {{ number_format((int) ($item->nilai_investasi ?? 0), 0, ',', '.') }}
                                    </div>
                                    @if($item->tahun_investasi)
                                        <div class="text-[10px] text-slate-400">Thn. {{ $item->tahun_investasi }}</div>
                                    @endif
                                </td>
                                <td class="col-tk px-3.5 py-3.5 text-center whitespace-nowrap align-top">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-800 border border-blue-200/70 text-xs font-extrabold">
                                        {{ number_format((int) ($item->jumlah_tenaga_kerja ?? 0), 0, ',', '.') }}
                                        <span class="text-[10px] font-semibold text-blue-600">org</span>
                                    </span>
                                </td>
                                <td class="col-aksi px-4 py-3.5 text-center whitespace-nowrap align-top">
                                    <button type="button"
                                            data-pelaku='@json($detailPayload)'
                                            onclick="openPelakuDetailModal(this)"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold text-[#800000] bg-red-50 hover:bg-[#800000] hover:text-white border border-red-200 transition-colors cursor-pointer">
                                        <span>Detail</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-14 text-center">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">Tidak ada data pelaku usaha yang ditemukan</p>
                                    <p class="text-xs text-slate-500 mt-1">Silakan ubah kata kunci pencarian atau atur ulang filter wilayah dan skala usaha.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if($pelakuUsaha->total() > 0)
            <div class="px-5 py-4 bg-slate-50/70 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-slate-600 font-medium">
                    Menampilkan <strong class="text-slate-900">{{ number_format($pelakuUsaha->firstItem() ?? 0, 0, ',', '.') }}</strong>
                    sampai <strong class="text-slate-900">{{ number_format($pelakuUsaha->lastItem() ?? 0, 0, ',', '.') }}</strong>
                    dari <strong class="text-[#800000]">{{ number_format($pelakuUsaha->total(), 0, ',', '.') }}</strong> pelaku usaha
                </p>
                <div class="overflow-x-auto max-w-full">
                    {{ $pelakuUsaha->fragment('tabel-pelaku-usaha')->onEachSide(1)->links() }}
                </div>
            </div>
            @endif
        </section>
    </div>
</div>

<!-- Native Accessible <dialog> Detail Pelaku Usaha -->
<dialog id="pelakuDetailDialog" aria-labelledby="pelakuDialogTitle" class="m-auto w-full max-w-xl rounded-3xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl">
    <div class="p-5 sm:p-6 border-b border-slate-100 bg-gradient-to-r from-[#800000] to-red-900 text-white flex items-start justify-between gap-4">
        <div>
            <span id="dlg-kategori-badge" class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-white/20 text-amber-200 border border-white/25 mb-1.5">
                Skala Usaha
            </span>
            <h3 id="pelakuDialogTitle" class="text-base sm:text-lg font-extrabold leading-snug">-</h3>
            <p class="text-xs text-red-100 font-mono mt-0.5">NIB: <span id="dlg-nib" class="font-bold text-white">-</span></p>
        </div>
        <button type="button" onclick="closePelakuDetailModal()" aria-label="Tutup detail pelaku usaha" class="p-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="p-5 sm:p-6 space-y-4 text-xs sm:text-sm max-h-[75vh] overflow-y-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200/80">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Nilai Investasi</span>
                <span id="dlg-investasi" class="text-base font-black text-emerald-800 block mt-0.5">-</span>
                <span id="dlg-tahun-inv" class="text-[11px] text-emerald-700/80">Tahun Pencatatan -</span>
            </div>
            <div class="p-3.5 rounded-2xl bg-blue-50/70 border border-blue-200/80">
                <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 block">Jumlah Tenaga Kerja</span>
                <span id="dlg-tk" class="text-base font-black text-blue-800 block mt-0.5">-</span>
                <span id="dlg-tahun-tk" class="text-[11px] text-blue-700/80">Tahun Pencatatan -</span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">KBLI &amp; Jenis Usaha</span>
                <p class="font-bold text-slate-900 mt-0.5">
                    <span id="dlg-kbli" class="font-mono text-xs px-2 py-0.5 rounded bg-red-50 text-[#800000] border border-red-200 mr-1.5">-</span>
                    <span id="dlg-jenis-usaha">-</span>
                </p>
            </div>
            <div class="pt-2 border-t border-slate-200/70 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Nama Pemilik</span>
                    <span id="dlg-pemilik" class="font-semibold text-slate-800">-</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Keterangan Kategori</span>
                    <span id="dlg-ket-kategori" class="font-medium text-slate-700 text-xs">-</span>
                </div>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Lokasi &amp; Alamat Usaha</span>
            <p id="dlg-alamat" class="font-bold text-slate-900">-</p>
            <p class="text-xs text-slate-600">
                Desa/Kelurahan <strong id="dlg-desa" class="text-slate-800">-</strong>,
                Kecamatan <strong id="dlg-kecamatan" class="text-slate-800">-</strong>,
                Kabupaten Wonogiri
            </p>
        </div>
    </div>

    <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200/80 flex justify-end">
        <button type="button" onclick="closePelakuDetailModal()" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-[#800000] hover:bg-[#600000] transition-colors cursor-pointer">
            Tutup
        </button>
    </div>
</dialog>

@push('scripts')
<script>
    (function() {
        const desaMap = @json($desaByKecamatan);
        const kecSelect = document.getElementById('stat-kecamatan');
        const desaSelect = document.getElementById('stat-desa');

        function populateDesaOptions(kecKode, selectedDesa) {
            if (!desaSelect) return;
            desaSelect.innerHTML = '';

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = kecKode ? 'Semua Desa di Kecamatan Ini' : 'Semua Desa (Pilih Kecamatan)';
            desaSelect.appendChild(defaultOpt);

            const list = kecKode && desaMap[kecKode] ? desaMap[kecKode] : [];
            list.forEach(function(d) {
                const opt = document.createElement('option');
                opt.value = d.kode;
                opt.textContent = d.nama;
                if (selectedDesa && selectedDesa === d.kode) {
                    opt.selected = true;
                }
                desaSelect.appendChild(opt);
            });
        }

        if (kecSelect && desaSelect) {
            populateDesaOptions(kecSelect.value, desaSelect.getAttribute('data-selected') || '');
            kecSelect.addEventListener('change', function() {
                populateDesaOptions(this.value, '');
            });
        }

        const dialog = document.getElementById('pelakuDetailDialog');
        if (dialog) {
            dialog.addEventListener('click', function(e) {
                const rect = dialog.getBoundingClientRect();
                const clickedInDialog = (
                    rect.top <= e.clientY && e.clientY <= rect.top + rect.height &&
                    rect.left <= e.clientX && e.clientX <= rect.left + rect.width
                );
                if (!clickedInDialog) {
                    dialog.close();
                }
            });
        }
    })();

    function openPelakuDetailModal(btn) {
        const dialog = document.getElementById('pelakuDetailDialog');
        if (!dialog || !btn) return;

        let data = {};
        try {
            data = JSON.parse(btn.getAttribute('data-pelaku') || '{}');
        } catch (err) {
            return;
        }

        document.getElementById('pelakuDialogTitle').textContent = data.nama_perusahaan || '-';
        document.getElementById('dlg-nib').textContent = data.nib || '-';
        document.getElementById('dlg-kategori-badge').textContent = data.nama_kategori || data.kode_kategori || 'Skala Usaha';
        document.getElementById('dlg-investasi').textContent = data.nilai_investasi || 'Rp 0';
        document.getElementById('dlg-tahun-inv').textContent = 'Tahun Pencatatan ' + (data.tahun_investasi || '-');
        document.getElementById('dlg-tk').textContent = data.jumlah_tenaga_kerja || '0 Orang';
        document.getElementById('dlg-tahun-tk').textContent = 'Tahun Pencatatan ' + (data.tahun_tk || '-');
        document.getElementById('dlg-kbli').textContent = 'KBLI ' + (data.kbli || '-');
        document.getElementById('dlg-jenis-usaha').textContent = data.jenis_usaha || '-';
        document.getElementById('dlg-pemilik').textContent = data.nama_pemilik || '-';
        document.getElementById('dlg-ket-kategori').textContent = data.keterangan_kategori || '-';
        document.getElementById('dlg-alamat').textContent = data.alamat || '-';
        document.getElementById('dlg-desa').textContent = data.desa || '-';
        document.getElementById('dlg-kecamatan').textContent = data.kecamatan || '-';

        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        } else {
            dialog.setAttribute('open', 'open');
        }
    }

    function closePelakuDetailModal() {
        const dialog = document.getElementById('pelakuDetailDialog');
        if (!dialog) return;
        if (typeof dialog.close === 'function') {
            dialog.close();
        } else {
            dialog.removeAttribute('open');
        }
    }
</script>
@endpush
@endsection
