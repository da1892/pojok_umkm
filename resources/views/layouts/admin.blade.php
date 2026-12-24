<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Pojok UMKM Wonogiri')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#FAF9F6] text-slate-900 antialiased overflow-hidden selection:bg-[#800000] selection:text-white">
    <script>
        if (localStorage.getItem('admin_sidebar_collapsed') === 'true') {
            document.body ? document.body.classList.add('sidebar-collapsed') : document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>
    <!-- Top Progress Bar on Page Navigation -->
    <div id="admin-progress-bar" style="position:fixed;top:0;left:0;width:0%;height:3px;background:linear-gradient(90deg,#fbbf24,#f59e0b,#ef4444);z-index:999999;transition:width 0.2s ease,opacity 0.2s ease;pointer-events:none;opacity:0;"></div>
    <div class="flex h-screen w-full relative">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/50 z-30 lg:hidden hidden transition-opacity opacity-0"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-[#800000] text-white flex flex-col transition-all duration-300 ease-in-out z-40 fixed inset-y-0 left-0 lg:relative lg:translate-x-0 h-full shrink-0 shadow-xl -translate-x-full">
            <!-- Logo Area -->
            <div class="flex items-center justify-between px-6 py-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-lg p-1 shadow-sm flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/logo-wonogiri.png') }}" alt="Logo Wonogiri" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="font-bold text-sm tracking-wide leading-tight">Pojok UMKM</h1>
                        <p class="text-[10px] text-white/70">Wonogiri Admin</p>
                    </div>
                </div>
                <!-- Mobile Close Button -->
                <button id="sidebarCloseBtn" class="lg:hidden text-white/70 hover:text-white p-1 rounded-md hover:bg-white/10 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto custom-scrollbar">
                @php
                    $badgeCounts = \Illuminate\Support\Facades\Cache::remember('admin_sidebar_badges', 300, function() {
                        $row = \Illuminate\Support\Facades\DB::selectOne("
                            SELECT
                                (SELECT count(*) FROM consultations WHERE status = 'menunggu') as unanswered,
                                (SELECT count(*) FROM umkm_profiles WHERE status = 'pending') as pending_umkm,
                                (SELECT count(*) FROM products WHERE status = 'pending') as pending_products
                        ");
                        return [
                            'unanswered' => (int)($row->unanswered ?? 0),
                            'pending_umkm' => (int)($row->pending_umkm ?? 0),
                            'pending_products' => (int)($row->pending_products ?? 0),
                        ];
                    });
                    $unansweredConsultationsCount = $badgeCounts['unanswered'];
                    $pendingUmkmCount = $badgeCounts['pending_umkm'];
                    $pendingProductsCount = $badgeCounts['pending_products'];
                    $pendingVerificationsCount = $pendingUmkmCount + $pendingProductsCount;
                    $totalNotifCount = $unansweredConsultationsCount + $pendingVerificationsCount;

                    $headerNotifications = \Illuminate\Support\Facades\Cache::remember('admin_header_notifications', 300, function() {
                        $pendingUmkmsList = \App\Models\User\UmkmProfile::where('status', 'pending')
                            ->latest()
                            ->take(4)
                            ->get(['id', 'business_name', 'owner_name', 'district', 'created_at']);

                        $pendingProductsList = \App\Models\User\Product::with('umkmProfile:id,business_name')
                            ->where('status', 'pending')
                            ->latest()
                            ->take(4)
                            ->get(['id', 'umkm_profile_id', 'name', 'category', 'created_at']);

                        $unansweredConsultsList = \App\Models\Consultation::where('status', 'menunggu')
                            ->latest('updated_at')
                            ->take(4)
                            ->get(['id', 'ticket_id', 'name', 'subject', 'updated_at', 'created_at']);

                        $items = collect();

                        foreach ($pendingUmkmsList as $u) {
                            $items->push([
                                'type' => 'umkm',
                                'badge' => 'UMKM Baru',
                                'title' => $u->business_name,
                                'subtitle' => ($u->owner_name ?? '-') . ($u->district ? ' • Kec. ' . $u->district : ''),
                                'action_hint' => 'Perlu verifikasi profil usaha',
                                'time' => $u->created_at ? $u->created_at->diffForHumans() : '-',
                                'sort_ts' => $u->created_at ? $u->created_at->timestamp : 0,
                                'url' => route('admin.verifications'),
                            ]);
                        }

                        foreach ($pendingProductsList as $p) {
                            $items->push([
                                'type' => 'product',
                                'badge' => 'Produk Baru',
                                'title' => $p->name,
                                'subtitle' => ($p->umkmProfile->business_name ?? 'UMKM') . ($p->category ? ' • ' . $p->category : ''),
                                'action_hint' => 'Perlu kurasi katalog produk',
                                'time' => $p->created_at ? $p->created_at->diffForHumans() : '-',
                                'sort_ts' => $p->created_at ? $p->created_at->timestamp : 0,
                                'url' => route('admin.verifications'),
                            ]);
                        }

                        foreach ($unansweredConsultsList as $c) {
                            $items->push([
                                'type' => 'consultation',
                                'badge' => 'Konsultasi',
                                'title' => $c->subject ?: 'Konsultasi #' . ($c->ticket_id ?? $c->id),
                                'subtitle' => 'Dari: ' . ($c->name ?? 'Pelaku UMKM'),
                                'action_hint' => 'Menunggu balasan Admin',
                                'time' => $c->updated_at ? $c->updated_at->diffForHumans() : '-',
                                'sort_ts' => $c->updated_at ? $c->updated_at->timestamp : 0,
                                'url' => route('admin.consultations'),
                            ]);
                        }

                        return $items->sortByDesc('sort_ts')->take(6)->values()->all();
                    });
                @endphp
                <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors group">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span>Dashboard</span>
                    </div>
                    @if($pendingVerificationsCount > 0)
                        <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[11px] font-black rounded-full bg-amber-400 text-slate-900 shadow-xs animate-pulse" title="{{ $pendingVerificationsCount }} data baru menunggu verifikasi ({{ $pendingUmkmCount }} Profil UMKM, {{ $pendingProductsCount }} Produk)">
                            {{ $pendingVerificationsCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.products*') || request()->routeIs('admin.product.*') ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.products*') || request()->routeIs('admin.product.*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Kelola Produk
                </a>
                <a href="{{ route('admin.stores') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.stores*') || request()->routeIs('admin.umkm.*') ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.stores*') || request()->routeIs('admin.umkm.*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Data UMKM
                </a>
                @php
                    $isUserMenuActive = request()->routeIs('admin.users*');
                    $isAdminRole = request('role') === 'admin';
                @endphp
                <div class="space-y-1">
                    <button type="button" onclick="toggleUserSubMenu()" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg {{ $isUserMenuActive ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors group cursor-pointer">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 {{ $isUserMenuActive ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            <span>Manajemen User</span>
                        </div>
                        <svg id="userSubMenuArrow" class="w-4 h-4 transition-transform duration-200 {{ $isUserMenuActive ? 'rotate-180 text-yellow-400' : 'text-white/40 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div id="userSubMenuDropdown" class="pl-8 pr-2 space-y-1 {{ $isUserMenuActive ? '' : 'hidden' }}">
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs {{ $isUserMenuActive && !$isAdminRole ? 'bg-white/15 text-white font-bold' : 'text-white/60 hover:text-white hover:bg-white/5' }} transition-colors">
                            <span class="w-1.5 h-1.5 rounded-full {{ $isUserMenuActive && !$isAdminRole ? 'bg-yellow-400' : 'bg-white/40' }}"></span>
                            <span>Pelaku UMKM</span>
                        </a>
                        <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs {{ $isUserMenuActive && $isAdminRole ? 'bg-white/15 text-white font-bold' : 'text-white/60 hover:text-white hover:bg-white/5' }} transition-colors">
                            <span class="w-1.5 h-1.5 rounded-full {{ $isUserMenuActive && $isAdminRole ? 'bg-yellow-400' : 'bg-white/40' }}"></span>
                            <span>Admin</span>
                        </a>
                    </div>
                </div>
                <a href="{{ route('admin.consultations') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.consultations*') ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors group">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.consultations*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        <span>Kelola Konsultasi</span>
                    </div>
                    @if($unansweredConsultationsCount > 0)
                        <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[11px] font-black rounded-full bg-amber-400 text-slate-900 shadow-xs animate-pulse" title="{{ $unansweredConsultationsCount }} pesan konsultasi belum dijawab">
                            {{ $unansweredConsultationsCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.verifications') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.verifications*') ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors group">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.verifications*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Verifikasi Data</span>
                    </div>
                    @if($pendingVerificationsCount > 0)
                        <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[11px] font-black rounded-full bg-amber-400 text-slate-900 shadow-xs animate-pulse" title="{{ $pendingVerificationsCount }} data baru menunggu verifikasi ({{ $pendingUmkmCount }} Profil UMKM, {{ $pendingProductsCount }} Produk)">
                            {{ $pendingVerificationsCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.news') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.news*') ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.news*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2"></path></svg>
                    Berita & Kegiatan
                </a>
                <a href="{{ route('admin.statistik_usaha') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.statistik_usaha*') ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.statistik_usaha*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Statistik Usaha
                </a>
                <a href="{{ route('admin.visitors') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.visitors*') || request()->routeIs('admin.reports*') ? 'bg-[#600000] text-white font-medium border border-white/10' : 'text-white/70 hover:bg-white/5 hover:text-white' }} text-sm transition-colors">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.visitors*') || request()->routeIs('admin.reports*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Statistik Pengunjung
                </a>
            </nav>

            <!-- User Profile (Bottom) -->
            <div class="p-4 border-t border-white/10 bg-black/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center overflow-hidden shrink-0 border border-white/20">
                        <div class="w-full h-full bg-[#600000] text-white flex items-center justify-center font-bold text-xs uppercase select-none">
                            {{ strtoupper(substr(auth()->user()->name ?? 'AW', 0, 2)) }}
                        </div>
                    </div>
                    <div class="overflow-hidden flex-1">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->name ?? 'Admin Wonogiri' }}</p>
                        <p class="text-[10px] text-white/60 truncate">
                            {{ auth()->check() && auth()->user()->hasUmkmStore() ? 'Admin & UMKM' : 'Admin' }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="p-1.5 text-white/50 hover:text-red-300 hover:bg-white/10 rounded-md transition-colors" title="Logout">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Desktop Sidebar Toggle Handle (Tunggal di Tengah Layar) -->
        <button id="desktopSidebarToggleHandle" 
                type="button" 
                onclick="toggleDesktopSidebar()" 
                class="hidden lg:flex items-center justify-center cursor-pointer" 
                title="Tutup Sidebar (Perlebar Layar)">
            <svg id="desktopToggleIcon" class="w-3.5 h-3.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 bg-[#F8FAFC] lg:w-full">
            <!-- Topbar -->
            <header class="h-16 bg-white/95 backdrop-blur-md border-b border-slate-200/80 flex items-center justify-between px-4 lg:px-8 shrink-0 z-10 sticky top-0 shadow-xs">
                <div class="flex items-center gap-3">
                    <button id="sidebarToggleBtn" class="lg:hidden p-2 text-slate-600 hover:text-[#800000] hover:bg-red-50 rounded-xl transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg lg:text-xl font-extrabold text-slate-800 tracking-tight truncate max-w-[200px] sm:max-w-xs md:max-w-md">@yield('page_title', 'Dashboard Pojok UMKM Wonogiri')</h2>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if(auth()->check() && auth()->user()->canAccessUmkmPortal() && auth()->user()->hasUmkmStore())
                        <a href="{{ route('toko.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-800 hover:text-emerald-950 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-colors border border-emerald-200">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            Lihat UMKM Saya
                        </a>
                    @endif
                    <a href="{{ url('/') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:text-[#800000] bg-slate-100 hover:bg-red-50 rounded-xl transition-colors border border-slate-200/80">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        Lihat Situs Publik
                    </a>
                    <button type="button" id="adminNotifBtn" onclick="toggleAdminNotifPopup(event)" class="relative p-2 text-slate-500 hover:text-[#800000] hover:bg-red-50 rounded-xl transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#800000]/20" aria-expanded="false" aria-controls="adminNotifPopup" title="{{ $totalNotifCount > 0 ? $totalNotifCount . ' pemberitahuan memerlukan tindakan' : 'Pusat Notifikasi (Semua terkendali)' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @if($totalNotifCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center bg-red-600 text-white text-[10px] font-black rounded-full ring-2 ring-white shadow-xs">
                                {{ $totalNotifCount > 99 ? '99+' : $totalNotifCount }}
                            </span>
                        @endif
                    </button>
                    <div class="h-6 w-px bg-slate-200"></div>
                    <div class="flex items-center gap-2.5 pl-1">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#800000] to-red-600 text-white font-bold text-xs flex items-center justify-center shadow-sm uppercase">
                            {{ strtoupper(substr(auth()->user()->name ?? 'AW', 0, 2)) }}
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-xs font-bold text-slate-800 leading-tight">{{ auth()->user()->name ?? 'Admin Wonogiri' }}</p>
                            <p class="text-[10px] text-slate-400">
                                {{ auth()->check() && auth()->user()->hasUmkmStore() ? 'Admin & Pelaku UMKM' : 'Administrator' }}
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-4 sm:p-5 lg:p-8 relative">
                <!-- Background decoration -->
                <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-red-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-blue-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
                
                <div id="adminContentContainer" class="relative z-10 max-w-7xl mx-auto transition-all duration-300">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <!-- Notification Backdrop & Pop-up -->
    <div id="adminNotifBackdrop" onclick="closeAdminNotifPopup()" class="hidden fixed inset-0 z-[65] bg-slate-900/20 backdrop-blur-[1px] transition-opacity duration-200 opacity-0"></div>
    <div id="adminNotifPopup" role="dialog" aria-modal="false" aria-labelledby="notifPopupTitle" class="hidden fixed top-[70px] right-3 left-3 sm:left-auto sm:right-6 lg:right-8 sm:w-[410px] z-[70] bg-white rounded-2xl shadow-2xl border border-slate-200/90 overflow-hidden flex-col max-h-[calc(100vh-88px)] transition-all duration-200 origin-top-right scale-95 opacity-0">
        <!-- Pop-up Header -->
        <div class="bg-gradient-to-r from-[#800000] to-[#991b1b] text-white px-4 sm:px-5 py-3.5 flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <h3 id="notifPopupTitle" class="text-sm font-bold leading-tight truncate">Notifikasi</h3>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                @if($totalNotifCount > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black bg-amber-400 text-slate-900 shadow-xs">
                        {{ $totalNotifCount }} Baru
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-400/20 text-emerald-100 border border-emerald-300/30">
                        Kosong
                    </span>
                @endif
                <button type="button" onclick="closeAdminNotifPopup()" class="p-1 text-white/75 hover:text-white hover:bg-white/15 rounded-lg transition-colors cursor-pointer" title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Pop-up Scrollable Content -->
        <div class="overflow-y-auto flex-1">
            @if(!empty($headerNotifications))
                <div class="p-4 space-y-2">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">
                        Pemberitahuan Terbaru
                    </span>
                    @foreach($headerNotifications as $notif)
                        @php
                            $notifStyles = match($notif['type']) {
                                'umkm' => ['bg' => 'bg-amber-50 text-amber-700', 'pill' => 'bg-amber-100 text-amber-800'],
                                'product' => ['bg' => 'bg-blue-50 text-blue-700', 'pill' => 'bg-blue-100 text-blue-800'],
                                default => ['bg' => 'bg-red-50 text-[#800000]', 'pill' => 'bg-red-100 text-[#800000]'],
                            };
                        @endphp
                        <a href="{{ $notif['url'] }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200/80 transition-all group">
                            <div class="w-8 h-8 rounded-lg {{ $notifStyles['bg'] }} flex items-center justify-center shrink-0 mt-0.5">
                                @if($notif['type'] === 'umkm')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                @elseif($notif['type'] === 'product')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $notifStyles['pill'] }}">{{ $notif['badge'] }}</span>
                                    <span class="text-[10px] text-slate-400 shrink-0">{{ $notif['time'] }}</span>
                                </div>
                                <p class="text-xs font-bold text-slate-800 group-hover:text-[#800000] truncate mt-1">{{ $notif['title'] }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ $notif['subtitle'] }}</p>
                                <p class="text-[10px] font-semibold text-amber-600 mt-0.5">&bull; {{ $notif['action_hint'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <!-- Empty State: Tidak Ada Pemberitahuan -->
                <div class="p-8 text-center">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800">Tidak Ada Pemberitahuan</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed max-w-xs mx-auto">
                        Semua pendaftaran UMKM, pengajuan produk, dan konsultasi telah ditangani.
                    </p>
                </div>
            @endif
        </div>
    </div>
    
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Modern Horizontal Table Scrollbar for Tablet & Mobile */
        .table-scrollbar::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .table-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 9999px;
        }
        .table-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .table-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Desktop Sidebar Collapse Styling */
        @media (min-width: 1024px) {
            #sidebar {
                transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            body.sidebar-collapsed #sidebar {
                margin-left: -16rem;
            }

            #desktopSidebarToggleHandle {
                position: fixed;
                top: 50%;
                left: 16rem;
                transform: translate(-50%, -50%);
                width: 1.85rem;
                height: 1.85rem;
                border-radius: 9999px;
                background-color: #ffffff;
                color: #800000;
                border: 1px solid #cbd5e1;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                z-index: 60;
                transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.2s ease, background-color 0.2s ease, width 0.2s ease, height 0.2s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }

            #desktopSidebarToggleHandle:hover {
                background-color: #fef2f2;
                transform: translate(-50%, -50%) scale(1.1);
            }

            /* When Collapsed: Button sits at the extreme left edge of viewport */
            body.sidebar-collapsed #desktopSidebarToggleHandle {
                left: 0;
                transform: translateY(-50%);
                width: 1.75rem;
                height: 2.75rem;
                border-radius: 0 0.6rem 0.6rem 0;
                background-color: #800000;
                color: #ffffff;
                border: 1px solid #600000;
                border-left: none;
                box-shadow: 3px 0 14px rgba(128, 0, 0, 0.35);
            }

            body.sidebar-collapsed #desktopSidebarToggleHandle:hover {
                background-color: #600000;
                width: 2rem;
                transform: translateY(-50%) scale(1.05);
            }

            body.sidebar-collapsed #desktopSidebarToggleHandle svg {
                transform: rotate(180deg);
            }

            body.sidebar-collapsed #adminContentContainer {
                max-width: 100% !important;
                padding-left: 0.25rem;
                padding-right: 0.25rem;
            }
            body.sidebar-collapsed .sidebar-expand-text {
                max-width: none !important;
                -webkit-line-clamp: unset !important;
                line-clamp: unset !important;
                white-space: normal !important;
            }
        }
    </style>
    <script>
        function openAdminNotifPopup() {
            const popup = document.getElementById('adminNotifPopup');
            const backdrop = document.getElementById('adminNotifBackdrop');
            const btn = document.getElementById('adminNotifBtn');
            if (!popup || !backdrop) return;

            backdrop.classList.remove('hidden');
            popup.classList.remove('hidden');
            popup.classList.add('flex');
            if (btn) btn.setAttribute('aria-expanded', 'true');

            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                popup.classList.remove('scale-95', 'opacity-0');
                popup.classList.add('scale-100', 'opacity-100');
            });
        }

        function closeAdminNotifPopup() {
            const popup = document.getElementById('adminNotifPopup');
            const backdrop = document.getElementById('adminNotifBackdrop');
            const btn = document.getElementById('adminNotifBtn');
            if (!popup || !backdrop || popup.classList.contains('hidden')) return;

            backdrop.classList.add('opacity-0');
            popup.classList.remove('scale-100', 'opacity-100');
            popup.classList.add('scale-95', 'opacity-0');
            if (btn) btn.setAttribute('aria-expanded', 'false');

            setTimeout(() => {
                popup.classList.add('hidden');
                popup.classList.remove('flex');
                backdrop.classList.add('hidden');
            }, 180);
        }

        function toggleAdminNotifPopup(event) {
            if (event) event.stopPropagation();
            const popup = document.getElementById('adminNotifPopup');
            if (!popup) return;
            if (popup.classList.contains('hidden')) {
                openAdminNotifPopup();
            } else {
                closeAdminNotifPopup();
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAdminNotifPopup();
            }
        });

        function toggleDesktopSidebar() {
            const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('admin_sidebar_collapsed', isCollapsed ? 'true' : 'false');
            updateDesktopSidebarUI(isCollapsed);
        }

        function updateDesktopSidebarUI(isCollapsed) {
            const handle = document.getElementById('desktopSidebarToggleHandle');
            const titleText = isCollapsed ? 'Buka Sidebar' : 'Tutup Sidebar (Perlebar Layar)';
            if (handle) handle.setAttribute('title', titleText);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');
            const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
            const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');

            // Apply saved sidebar collapse state
            if (localStorage.getItem('admin_sidebar_collapsed') === 'true') {
                document.body.classList.add('sidebar-collapsed');
                updateDesktopSidebarUI(true);
            }

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                sidebarBackdrop.classList.remove('hidden');
                setTimeout(() => sidebarBackdrop.classList.remove('opacity-0'), 10);
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                sidebarBackdrop.classList.add('opacity-0');
                setTimeout(() => sidebarBackdrop.classList.add('hidden'), 300);
            }

            if(sidebarToggleBtn) sidebarToggleBtn.addEventListener('click', openSidebar);
            if(sidebarCloseBtn) sidebarCloseBtn.addEventListener('click', closeSidebar);
            if(sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeSidebar);
        });

        function toggleUserSubMenu() {
            const el = document.getElementById('userSubMenuDropdown');
            const arrow = document.getElementById('userSubMenuArrow');
            if (el) {
                el.classList.toggle('hidden');
                if (arrow) arrow.classList.toggle('rotate-180');
            }
        }

        // Global SweetAlert Confirmation Functions
        function confirmVerifyUmkm(formId, umkmName) {
            Swal.fire({
                title: 'Setujui Profil UMKM?',
                html: `
                    <div class="mt-2 text-center">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider mb-2.5 shadow-2xs">
                            PROFIL TOKO UMKM
                        </div>
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nama Toko UMKM</p>
                            <p class="text-base font-black text-slate-900 break-words leading-snug">"${umkmName}"</p>
                        </div>
                        <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                            Apakah Anda yakin ingin menyetujui pendaftaran profil UMKM ini?<br>Toko akan langsung aktif dan terdaftar resmi di sistem Pojok UMKM.
                        </p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Setujui Toko',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl border border-slate-100 p-6',
                    title: 'text-slate-800 font-black text-lg mb-0',
                    confirmButton: 'rounded-xl font-bold px-6 py-2.5 text-xs shadow-md bg-emerald-600 hover:bg-emerald-700 text-white',
                    cancelButton: 'rounded-xl font-semibold px-5 py-2.5 text-xs bg-slate-100 hover:bg-slate-200 text-slate-700'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById(formId);
                    if (form) form.submit();
                }
            });
        }

        function confirmVerifyProduct(formId, productName, umkmName = '') {
            const umkmInfo = umkmName ? `
                <div class="mt-1.5 flex items-center justify-center gap-1.5 text-xs text-slate-500">
                    <span>Milik Toko UMKM:</span>
                    <strong class="text-slate-800 font-bold">${umkmName}</strong>
                </div>` : '';

            Swal.fire({
                title: 'Setujui Produk Baru?',
                html: `
                    <div class="mt-2 text-center">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider mb-2.5 shadow-2xs">
                            PRODUK UMKM
                        </div>
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nama Produk</p>
                            <p class="text-base font-black text-slate-900 break-words leading-snug">"${productName}"</p>
                            ${umkmInfo}
                        </div>
                        <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                            Apakah Anda yakin ingin menyetujui produk ini?<br>Produk akan langsung tayang dan dapat dilihat publik di katalog.
                        </p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Setujui Produk',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl border border-slate-100 p-6',
                    title: 'text-slate-800 font-black text-lg mb-0',
                    confirmButton: 'rounded-xl font-bold px-6 py-2.5 text-xs shadow-md bg-emerald-600 hover:bg-emerald-700 text-white',
                    cancelButton: 'rounded-xl font-semibold px-5 py-2.5 text-xs bg-slate-100 hover:bg-slate-200 text-slate-700'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById(formId);
                    if (form) form.submit();
                }
            });
        }

        function confirmRejectProduct(formId, productName, umkmName = '') {
            const umkmInfo = umkmName ? `
                <div class="mt-1.5 flex items-center justify-center gap-1.5 text-xs text-red-600/80">
                    <span>Milik Toko UMKM:</span>
                    <strong class="text-red-950 font-bold">${umkmName}</strong>
                </div>` : '';

            Swal.fire({
                title: 'Tolak Produk Ini?',
                html: `
                    <div class="mt-2 text-center">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-100 text-red-800 text-[11px] font-extrabold uppercase tracking-wider mb-2.5 shadow-2xs">
                            PRODUK UMKM
                        </div>
                        <div class="p-3.5 bg-red-50/70 border border-red-200 rounded-2xl">
                            <p class="text-[10px] font-bold text-red-400 uppercase tracking-wider mb-0.5">Nama Produk</p>
                            <p class="text-base font-black text-red-950 break-words leading-snug">"${productName}"</p>
                            ${umkmInfo}
                        </div>
                        <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                            Apakah Anda yakin ingin menolak produk ini?<br>Produk ini tidak akan ditampilkan pada katalog publik.
                        </p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Tolak Produk',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl border border-red-100 p-6',
                    title: 'text-red-600 font-black text-lg mb-0',
                    confirmButton: 'rounded-xl font-bold px-6 py-2.5 text-xs shadow-md bg-red-600 hover:bg-red-700 text-white',
                    cancelButton: 'rounded-xl font-semibold px-5 py-2.5 text-xs bg-slate-100 hover:bg-slate-200 text-slate-700'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById(formId);
                    if (form) form.submit();
                }
            });
        }
        
        function confirmDeleteUmkm(umkmId, umkmName) {
            Swal.fire({
                title: 'Hapus Data UMKM?',
                html: `Apakah Anda yakin ingin menghapus data UMKM <strong>"${umkmName}"</strong>?<br><span class="text-xs text-red-500 mt-2 block font-medium">Peringatan: Seluruh produk dan informasi terkait UMKM ini akan dihapus secara permanen.</span>`,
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
                    const form = document.getElementById('delete-umkm-form-' + umkmId);
                    if (form) form.submit();
                }
            });
        }

        function confirmDeleteProduct(productId, productName) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus Produk?',
                    html: `Apakah Anda yakin ingin menghapus produk <strong>"${productName}"</strong>?<br><span class="text-xs text-red-500 mt-2 block font-medium">Peringatan: Produk ini akan dihapus secara permanen dari sistem dan katalog.</span>`,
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
                        const form = document.getElementById('delete-product-form-' + productId);
                        if (form) form.submit();
                    }
                });
            } else {
                if (confirm(`Apakah Anda yakin ingin menghapus produk "${productName}"?`)) {
                    const form = document.getElementById('delete-product-form-' + productId);
                    if (form) form.submit();
                }
            }
        }
        // Global Floating Tooltip System
        (function() {
            let tip = null;

            function getOrCreateTooltip() {
                if (!tip) {
                    tip = document.createElement('div');
                    tip.id = 'app-global-tooltip';
                    tip.style.cssText = 'position:fixed; z-index:999999; pointer-events:none; background:#0f172a; color:#ffffff; font-size:11px; font-weight:600; padding:5px 10px; border-radius:6px; box-shadow:0 6px 18px rgba(0,0,0,0.25); transition:opacity 0.15s ease, transform 0.15s ease; opacity:0; transform:scale(0.95); white-space:nowrap; letter-spacing:0.2px; font-family:Inter,sans-serif;';
                    
                    const arrow = document.createElement('div');
                    arrow.id = 'app-global-tooltip-arrow';
                    arrow.style.cssText = 'position:absolute; width:6px; height:6px; background:#0f172a; transform:rotate(45deg);';
                    tip.appendChild(arrow);
                    
                    const textNode = document.createElement('span');
                    textNode.id = 'app-global-tooltip-text';
                    tip.appendChild(textNode);

                    document.body.appendChild(tip);
                }
                return tip;
            }

            document.addEventListener('mouseover', function(e) {
                const target = e.target.closest('[data-tooltip]');
                if (!target) return;

                const text = target.getAttribute('data-tooltip');
                if (!text) return;

                const tooltip = getOrCreateTooltip();
                const textSpan = tooltip.querySelector('#app-global-tooltip-text');
                const arrow = tooltip.querySelector('#app-global-tooltip-arrow');
                if (textSpan) textSpan.textContent = text;

                tooltip.style.opacity = '0';
                tooltip.style.display = 'block';

                const targetRect = target.getBoundingClientRect();
                const tipRect = tooltip.getBoundingClientRect();

                let top = targetRect.top - tipRect.height - 8;
                let isAbove = true;

                if (top < 10) {
                    top = targetRect.bottom + 8;
                    isAbove = false;
                }

                let left = targetRect.left + (targetRect.width - tipRect.width) / 2;
                if (left < 8) left = 8;
                if (left + tipRect.width > window.innerWidth - 8) {
                    left = window.innerWidth - tipRect.width - 8;
                }

                if (arrow) {
                    arrow.style.left = 'calc(50% - 3px)';
                    if (isAbove) {
                        arrow.style.top = 'auto';
                        arrow.style.bottom = '-3px';
                    } else {
                        arrow.style.bottom = 'auto';
                        arrow.style.top = '-3px';
                    }
                }

                tooltip.style.top = top + 'px';
                tooltip.style.left = left + 'px';
                tooltip.style.opacity = '1';
                tooltip.style.transform = 'scale(1)';
            });

            document.addEventListener('mouseout', function(e) {
                const target = e.target.closest('[data-tooltip]');
                if (!target) return;

                if (tip) {
                    tip.style.opacity = '0';
                    tip.style.transform = 'scale(0.95)';
                }
            });
        })();
    </script>

    @if(session('import_result'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const res = {!! json_encode(session('import_result')) !!};
            if (!res) return;

            if (res.status === 'all_duplicates') {
                let dupListHtml = '';
                if (res.duplicates && res.duplicates.length > 0) {
                    dupListHtml = '<div style="margin-top:14px; max-height:160px; overflow-y:auto; border-radius:14px; background:#fef3c7; border:1px solid #fde68a; padding:12px 14px; font-size:12px; text-align:left;">' +
                        '<div style="font-weight:700; color:#92400e; margin-bottom:6px; display:flex; align-items:center; gap:6px;">' +
                        '<svg style="width:14px; height:14px; color:#b45309; flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' +
                        '<span>Contoh data yang sudah terdaftar di sistem:</span>' +
                        '</div>';
                    res.duplicates.forEach(d => {
                        dupListHtml += `<div style="padding:5px 0; border-bottom:1px dashed #fcd34d; color:#78350f;">
                            <strong>Baris ${d.row}:</strong> ${d.business_name} <span style="color:#b45309; font-size:11px;">(${d.reason})</span>
                        </div>`;
                    });
                    if (res.total_duplicates > res.duplicates.length) {
                        dupListHtml += `<div style="padding-top:6px; font-size:11px; color:#92400e; font-style:italic;">... dan ${res.total_duplicates - res.duplicates.length} baris data lainnya sudah ada.</div>`;
                    }
                    dupListHtml += '</div>';
                }

                Swal.fire({
                    icon: 'warning',
                    title: 'Data Sudah Terdaftar',
                    html: `
                        <div style="text-align:center; padding: 4px 0;">
                            <div style="display:inline-flex; align-items:center; gap:6px; padding:4px 14px; border-radius:9999px; background:#fef3c7; color:#92400e; font-size:11px; font-weight:800; letter-spacing:0.5px; margin-bottom:12px;">
                                SISTEM MENDETEKSI DATA DUPLIKAT
                            </div>
                            <div style="background:#fffbeb; border:1.5px solid #fde68a; border-radius:18px; padding:16px 18px; text-align:left; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                <div style="font-size:14px; font-weight:800; color:#b45309; margin-bottom:6px; display:flex; align-items:center; gap:6px;">
                                    <svg style="width:18px; height:18px; color:#b45309;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    Tidak Ada Data Baru Ditambahkan
                                </div>
                                <p style="font-size:13px; color:#475569; margin:0; line-height:1.6;">
                                    Sistem membaca bahwa seluruh <strong>${res.skipped} baris data</strong> yang diunggah sudah terdaftar sebelumnya di database. Tidak ada data ganda yang dimasukkan.
                                </p>
                                ${dupListHtml}
                            </div>
                            <div style="font-size:12px; color:#64748b; margin-top:12px; line-height:1.5;">
                                Data akun UMKM yang sudah ada tetap aman dan tidak mengalami duplikasi.
                            </div>
                        </div>
                    `,
                    confirmButtonColor: '#d97706',
                    confirmButtonText: 'Saya Mengerti',
                    showConfirmButton: true,
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl p-6 border-2 border-amber-200',
                        title: 'text-amber-700 font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-amber-600 hover:bg-amber-700 text-white'
                    }
                });
            } else if (res.status === 'partial') {
                let dupListHtml = '';
                if (res.duplicates && res.duplicates.length > 0) {
                    dupListHtml = '<div style="margin-top:10px; max-height:120px; overflow-y:auto; border-radius:10px; background:#fffbeb; border:1px solid #fde68a; padding:8px 10px; font-size:11px; text-align:left;">' +
                        '<div style="font-weight:700; color:#92400e; margin-bottom:4px;">Sebagian data dilewati karena sudah ada:</div>';
                    res.duplicates.forEach(d => {
                        dupListHtml += `<div style="padding:2px 0; color:#78350f;">• Baris ${d.row}: <strong>${d.business_name}</strong> (${d.reason})</div>`;
                    });
                    dupListHtml += '</div>';
                }

                Swal.fire({
                    icon: 'info',
                    title: 'Import Selesai dengan Catatan',
                    html: `
                        <div style="text-align:center; padding: 4px 0;">
                            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-bottom:12px;">
                                <div style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:14px; padding:12px;">
                                    <div style="font-size:11px; font-weight:700; color:#065f46; text-transform:uppercase;">Berhasil Diimpor</div>
                                    <div style="font-size:20px; font-weight:900; color:#047857;">${res.imported} Akun</div>
                                </div>
                                <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:14px; padding:12px;">
                                    <div style="font-size:11px; font-weight:700; color:#92400e; text-transform:uppercase;">Dilewati (Sudah Ada)</div>
                                    <div style="font-size:20px; font-weight:900; color:#b45309;">${res.skipped} Data</div>
                                </div>
                            </div>
                            ${dupListHtml}
                        </div>
                    `,
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'Selesai',
                    showConfirmButton: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl p-6 border-2 border-emerald-100',
                        title: 'text-slate-800 font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-emerald-600 hover:bg-emerald-700 text-white'
                    }
                });
            } else {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Mengimpor!',
                    html: `<div style="font-size: 14px; line-height: 1.6; color: #334155;">Berhasil mengimpor <strong>${res.imported} akun UMKM baru</strong> ke dalam sistem Pojok UMKM.</div>`,
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'Oke',
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl border-2 border-emerald-100 p-6',
                        title: 'text-emerald-700 font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-emerald-600 hover:bg-emerald-700 text-white'
                    }
                });
            }
        });
    </script>
    @endif

    @if((session('success') || session('verified_item')) && !session('import_result'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const verifiedItem = {!! json_encode(session('verified_item')) !!};
            const rawMsg = {!! json_encode(session('success')) !!} || '';
            const lowerMsg = (rawMsg || '').toLowerCase();
            
            // Tentukan status penolakan atau persetujuan
            let isRejected = false;
            if (verifiedItem && verifiedItem.action === 'rejected') {
                isRejected = true;
            } else if (lowerMsg.includes('tolak') || lowerMsg.includes('ditolak')) {
                isRejected = true;
            }

            // A. Jika ada data verified_item terstruktur dari Controller
            if (verifiedItem) {
                const isProduct = verifiedItem.type === 'product';
                const badgeLabel = isProduct ? 'PRODUK UMKM' : 'PROFIL TOKO UMKM';
                const badgeBg = isRejected ? '#fee2e2' : '#dcfce7';
                const badgeColor = isRejected ? '#991b1b' : '#166534';
                const cardBg = isRejected ? '#fef2f2' : '#f0fdf4';
                const cardBorder = isRejected ? '#fecaca' : '#bbf7d0';
                const confirmBtnColor = isRejected ? '#dc2626' : '#059669';

                const subInfo = isProduct 
                    ? `<div style="display:inline-flex; align-items:center; gap:6px; margin-top:8px; padding:4px 12px; background:#ffffff; border:1px solid ${cardBorder}; border-radius:10px; font-size:12px; color:#475569;">
                         <span style="color:#64748b;">Milik Toko UMKM:</span>
                         <strong style="color:${isRejected ? '#991b1b' : '#166534'};">${verifiedItem.umkm_name || 'UMKM'}</strong>
                       </div>`
                    : (verifiedItem.owner ? `<div style="font-size:12px; color:#64748b; margin-top:6px;">Pemilik Usaha: <strong style="color:#1e293b;">${verifiedItem.owner}</strong></div>` : '');

                const noteInfo = verifiedItem.note ? `
                    <div style="margin-top:10px; text-align:left; background:#ffffff; border:1px dashed #f87171; border-radius:10px; padding:8px 12px; font-size:11px; color:#7f1d1d;">
                        <strong>Catatan Alasan:</strong> ${verifiedItem.note}
                    </div>` : '';

                Swal.fire({
                    icon: isRejected ? 'error' : 'success',
                    title: isRejected ? 'Pengajuan Ditolak' : 'Berhasil Disetujui!',
                    html: `
                        <div style="text-align:center; padding: 4px 0;">
                            <div style="display:inline-flex; align-items:center; gap:6px; padding:4px 14px; border-radius:9999px; background:${badgeBg}; color:${badgeColor}; font-size:11px; font-weight:800; letter-spacing:0.5px; margin-bottom:12px;">
                                ${badgeLabel}
                            </div>
                            <div style="background:${cardBg}; border:1.5px solid ${cardBorder}; border-radius:18px; padding:16px 18px; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px;">
                                    ${isProduct ? (isRejected ? 'Nama Produk Ditolak' : 'Nama Produk Disetujui') : (isRejected ? 'Nama Toko UMKM Ditolak' : 'Nama Toko UMKM Disetujui')}
                                </div>
                                <div style="font-size:19px; font-weight:900; color:#0f172a; line-height:1.3; word-break:break-word;">
                                    "${verifiedItem.name}"
                                </div>
                                ${subInfo}
                                ${noteInfo}
                            </div>
                            <div style="font-size:13px; color:#64748b; margin-top:12px; line-height:1.5; font-weight:500;">
                                ${verifiedItem.message || ''}
                            </div>
                        </div>
                    `,
                    confirmButtonColor: confirmBtnColor,
                    confirmButtonText: 'Oke',
                    showConfirmButton: true,
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl p-6 border-2 ' + (isRejected ? 'border-red-100' : 'border-emerald-100'),
                        title: (isRejected ? 'text-red-600' : 'text-emerald-700') + ' font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md text-white'
                    }
                });
                return;
            }

            // B. Fallback Regex Parsing jika verified_item tidak ada tapi ada rawMsg verifikasi resmi
            const isVerificationAction = lowerMsg.includes('diverifikasi') || lowerMsg.includes('ditolak');
            const isProduct = isVerificationAction && (lowerMsg.includes('pengajuan produk') || lowerMsg.startsWith('produk ') || lowerMsg.includes('produk'));
            const isUmkm = isVerificationAction && !isProduct && (lowerMsg.includes('profil umkm') || lowerMsg.includes('pendaftaran umkm') || lowerMsg.includes('umkm'));

            if (isVerificationAction && (isProduct || isUmkm)) {
                const nameMatch = rawMsg.match(/'([^']+)'/) || rawMsg.match(/"([^"]+)"/);
                const itemName = nameMatch ? nameMatch[1] : (isProduct ? 'Produk UMKM' : 'Profil UMKM');
                const umkmMatch = rawMsg.match(/\(UMKM:\s*([^)]+)\)/i);
                const umkmDetail = umkmMatch ? umkmMatch[1] : '';

                const badgeLabel = isProduct ? 'PRODUK UMKM' : 'PROFIL TOKO UMKM';
                const badgeBg = isRejected ? '#fee2e2' : '#dcfce7';
                const badgeColor = isRejected ? '#991b1b' : '#166534';
                const cardBg = isRejected ? '#fef2f2' : '#f0fdf4';
                const cardBorder = isRejected ? '#fecaca' : '#bbf7d0';
                const confirmBtnColor = isRejected ? '#dc2626' : '#059669';

                const subInfo = (isProduct && umkmDetail) 
                    ? `<div style="display:inline-flex; align-items:center; gap:6px; margin-top:8px; padding:4px 12px; background:#ffffff; border:1px solid ${cardBorder}; border-radius:10px; font-size:12px; color:#475569;">
                         <span style="color:#64748b;">Milik Toko UMKM:</span>
                         <strong style="color:${isRejected ? '#991b1b' : '#166534'};">${umkmDetail}</strong>
                       </div>`
                    : '';

                const actionDesc = isRejected
                    ? (isProduct ? 'Produk telah ditolak dan tidak akan ditampilkan pada katalog produk UMKM.' : 'Pengajuan profil UMKM telah ditolak dengan catatan alasan perbaikan.')
                    : (isProduct ? 'Produk berhasil diverifikasi dan langsung tayang pada katalog produk publik.' : 'Pendaftaran profil UMKM telah resmi disetujui & aktif di sistem.');

                Swal.fire({
                    icon: isRejected ? 'error' : 'success',
                    title: isRejected ? 'Pengajuan Ditolak' : 'Berhasil Disetujui!',
                    html: `
                        <div style="text-align:center; padding: 4px 0;">
                            <div style="display:inline-flex; align-items:center; gap:6px; padding:4px 14px; border-radius:9999px; background:${badgeBg}; color:${badgeColor}; font-size:11px; font-weight:800; letter-spacing:0.5px; margin-bottom:12px;">
                                ${badgeLabel}
                            </div>
                            <div style="background:${cardBg}; border:1.5px solid ${cardBorder}; border-radius:18px; padding:16px 18px; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px;">
                                    ${isProduct ? (isRejected ? 'Nama Produk Ditolak' : 'Nama Produk Disetujui') : (isRejected ? 'Nama Toko UMKM Ditolak' : 'Nama Toko UMKM Disetujui')}
                                </div>
                                <div style="font-size:19px; font-weight:900; color:#0f172a; line-height:1.3; word-break:break-word;">
                                    "${itemName}"
                                </div>
                                ${subInfo}
                            </div>
                            <div style="font-size:13px; color:#64748b; margin-top:12px; line-height:1.5; font-weight:500;">
                                ${actionDesc}
                            </div>
                        </div>
                    `,
                    confirmButtonColor: confirmBtnColor,
                    confirmButtonText: 'Oke',
                    showConfirmButton: true,
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl p-6 border-2 ' + (isRejected ? 'border-red-100' : 'border-emerald-100'),
                        title: (isRejected ? 'text-red-600' : 'text-emerald-700') + ' font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md text-white'
                    }
                });
                return;
            }

            // C. Pesan Umum Sukses / Gagal Lainnya
            if (isRejected) {
                Swal.fire({
                    icon: 'error',
                    title: 'Pemberitahuan',
                    html: `<div style="font-size: 14px; line-height: 1.6; color: #334155;">${rawMsg}</div>`,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Oke',
                    showConfirmButton: true,
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl border-2 border-red-100 p-6',
                        title: 'text-red-600 font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-red-600 hover:bg-red-700 text-white'
                    }
                });
            } else if (lowerMsg.includes('0 akun') || (lowerMsg.includes('dilewati') && lowerMsg.includes('sudah ada'))) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Sudah Terdaftar',
                    html: `<div style="font-size: 14px; line-height: 1.6; color: #334155;">${rawMsg}</div>`,
                    confirmButtonColor: '#d97706',
                    confirmButtonText: 'Oke',
                    showConfirmButton: true,
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl border-2 border-amber-200 p-6',
                        title: 'text-amber-700 font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-amber-600 hover:bg-amber-700 text-white'
                    }
                });
            } else {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    html: `<div style="font-size: 14px; line-height: 1.6; color: #334155;">${rawMsg}</div>`,
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'Oke',
                    showConfirmButton: true,
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl border-2 border-emerald-100 p-6',
                        title: 'text-emerald-700 font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-emerald-600 hover:bg-emerald-700 text-white'
                    }
                });
            }
        });
    </script>
    @endif

    @if(session('warning') && !session('import_result'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'warning',
                title: 'Pemberitahuan',
                html: `<div style="font-size: 14px; line-height: 1.6; color: #334155;">{!! json_encode(session('warning')) !!}</div>`,
                confirmButtonColor: '#d97706',
                confirmButtonText: 'Oke',
                showConfirmButton: true,
                allowOutsideClick: false,
                allowEscapeKey: true,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl border-2 border-amber-200 p-6',
                    title: 'text-amber-700 font-bold text-xl mb-1',
                    confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-amber-600 hover:bg-amber-700 text-white'
                }
            });
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Pemberitahuan',
                html: `<div style="font-size: 14px; line-height: 1.6; color: #334155;">{!! json_encode(session('error')) !!}</div>`,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Oke',
                showConfirmButton: true,
                allowOutsideClick: false,
                allowEscapeKey: true,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl border-2 border-red-100 p-6',
                    title: 'text-red-600 font-bold text-xl mb-1',
                    confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-red-600 hover:bg-red-700 text-white'
                }
            });
        });
    </script>
    @endif
    <script>
        // Instant Admin Link Pre-fetcher & Visual Progress Bar
        (function() {
            const prefetchedUrls = new Set();
            function prefetch(url) {
                if (!url || prefetchedUrls.has(url)) return;
                try {
                    const u = new URL(url, window.location.origin);
                    if (u.origin !== window.location.origin) return;
                    if (u.pathname === window.location.pathname) return;
                    if (u.pathname.includes('logout') || u.pathname.includes('delete') || u.pathname.includes('destroy')) return;
                    prefetchedUrls.add(u.href);
                    const l = document.createElement('link');
                    l.rel = 'prefetch';
                    l.href = u.href;
                    document.head.appendChild(l);
                } catch(e) {}
            }

            document.addEventListener('mouseover', function(e) {
                const a = e.target.closest('a');
                if (a && a.href && !a.target && !a.download && !a.href.includes('#')) {
                    prefetch(a.href);
                }
            }, { passive: true });

            const bar = document.getElementById('admin-progress-bar');
            document.addEventListener('click', function(e) {
                const a = e.target.closest('a');
                if (!a || !a.href || a.target || a.download || a.href.startsWith('javascript:') || a.href.includes('#')) return;
                try {
                    const u = new URL(a.href, window.location.origin);
                    if (u.origin === window.location.origin && u.pathname !== window.location.pathname) {
                        if (bar) {
                            bar.style.opacity = '1';
                            bar.style.width = '45%';
                            setTimeout(() => { if (bar) bar.style.width = '80%'; }, 70);
                        }
                    }
                } catch(e) {}
            });

            window.addEventListener('beforeunload', function() {
                if (bar) {
                    bar.style.opacity = '1';
                    bar.style.width = '100%';
                }
            });
        })();
    </script>
    @include('layouts.file_upload_guard')
    @stack('scripts')
</body>
</html>
