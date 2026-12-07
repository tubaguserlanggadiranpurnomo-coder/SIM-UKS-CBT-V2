<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · SIM-UKS Wikrama</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%23059669'/><path d='M42 22h16v20h20v16H58v20H42V58H22V42h20z' fill='white'/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased" x-data="{ sidebar: false }" data-flash-success="{{ session('success') }}" data-flash-error="{{ session('error') }}">
@php
    $u = auth()->user();
    $isStaff = $u->isStaff();
    $isPiketHariIni = $u->isPiketHariIni();
    $isPembinaOrAdmin = $u->isAdmin() || $u->isPetugas();

    $nav = $isStaff ? array_values(array_filter([
        ['title' => null, 'items' => [
            ['Dashboard', 'petugas.dashboard', 'layout-dashboard', 'petugas.dashboard'],
        ]],
        ['title' => 'Pelayanan', 'items' => [
            ['Kunjungan UKS', 'petugas.kunjungan.index', 'stethoscope', 'petugas.kunjungan.*', $navBadge['kunjungan'] ?? 0],
            ['Cek Kesehatan', 'petugas.cek-kesehatan.index', 'heart-handshake', 'petugas.cek-kesehatan.*', $navBadge['cek_kesehatan'] ?? 0],
            ['Data Siswa', 'petugas.siswa.index', 'graduation-cap', 'petugas.siswa.*'],
        ]],
        ['title' => 'Inventaris Obat', 'items' => array_values(array_filter([
            ['Data Obat', 'petugas.obat.index', 'pill', 'petugas.obat.*', $navBadge['obat'] ?? 0],
            ['Transaksi Stok', 'petugas.transaksi.index', 'arrow-left-right', 'petugas.transaksi.*'],
            $isPembinaOrAdmin ? ['Kotak P3K', 'petugas.p3k.index', 'briefcase-medical', 'petugas.p3k.*'] : null,
        ]))],
        $isPembinaOrAdmin ? ['title' => 'PMR', 'items' => [
            ['Pendaftaran', 'petugas.pmr.pendaftaran', 'user-plus', 'petugas.pmr.pendaftaran', $navBadge['pmr'] ?? 0],
            ['Anggota PMR', 'petugas.pmr.anggota', 'users', 'petugas.pmr.anggota*'],
            ['Jadwal Jaga', 'petugas.jadwal.index', 'calendar-clock', 'petugas.jadwal.*'],
        ]] : null,
        ['title' => 'Lainnya', 'items' => array_values(array_filter([
            ['Agenda Kegiatan', 'petugas.agenda.index', 'calendar-days', 'petugas.agenda.*'],
            ['Laporan & Export', 'petugas.laporan.index', 'file-bar-chart', 'petugas.laporan.*'],
            $u->isAdmin() ? ['Manajemen Akun', 'admin.users.index', 'shield-check', 'admin.users.*'] : null,
        ]))],
    ])) : [
        ['title' => null, 'items' => [
            ['Beranda', 'siswa.dashboard', 'home', 'siswa.dashboard'],
            ['Riwayat Kunjungan', 'siswa.kunjungan.index', 'clipboard-list', 'siswa.kunjungan.*'],
            ['Cek Kesehatan', 'siswa.cek-kesehatan.index', 'heart-handshake', 'siswa.cek-kesehatan.*'],
            ['PMR', 'siswa.pmr.index', 'heart-pulse', 'siswa.pmr.*'],
            ['Agenda Kegiatan', 'siswa.agenda.index', 'calendar-days', 'siswa.agenda.*'],
        ]],
    ];
@endphp

<div class="min-h-screen lg:flex">
    {{-- Overlay mobile --}}
    <div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar=false" class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

    {{-- SIDEBAR --}}
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full transform bg-slate-900 border-r border-slate-800 transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 flex flex-col">
        <div class="flex items-center gap-3 px-6 py-6">
            <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-600 text-white">
                <i data-lucide="cross" class="h-5 w-5 fill-white"></i>
            </div>
            <div>
                <p class="text-lg font-extrabold leading-tight text-white">SIM-UKS</p>
                <p class="text-xs text-slate-400">SMK Wikrama Bogor</p>
            </div>
            <button @click="sidebar=false" class="ml-auto text-slate-400 hover:text-white lg:hidden"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 pb-6">
            @foreach($nav as $group)
                @if($group['title'])<p class="nav-title">{{ $group['title'] }}</p>@endif
                <div class="space-y-1">
                    @foreach($group['items'] as $item)
                        <a href="{{ route($item[1]) }}" class="nav-link {{ request()->routeIs($item[3]) ? 'active' : '' }}">
                            <i data-lucide="{{ $item[2] }}" class="h-[18px] w-[18px]"></i>
                            <span class="flex-1">{{ $item[0] }}</span>
                            @if(!empty($item[4]) && $item[4] > 0)
                                <span class="ml-auto inline-flex min-w-5 items-center justify-center rounded-full bg-amber-500/20 px-1.5 py-0.5 text-[11px] font-bold text-amber-300">
                                    {{ $item[4] > 99 ? '99+' : $item[4] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="m-4 rounded-xl border border-emerald-500/40 bg-emerald-600 p-3.5">
            <div class="flex items-center gap-3">
                <div class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-700 text-xs font-bold text-white">{{ $u->inisial }}</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ $u->name }}</p>
                    <p class="text-xs text-emerald-100">
                        @if($u->isPetugas())
                            Petugas UKS
                        @elseif($u->isAdmin())
                            Administrator
                        @elseif($u->isAnggotaPmr())
                            {{ ($isPiketHariIni && session('role_mode') === 'petugas') ? 'Petugas UKS (PMR)' : 'Siswa (Anggota PMR)' }}
                        @else
                            Siswa
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 border-b border-slate-200/70 bg-white/80 backdrop-blur">
            <div class="flex h-16 items-center gap-4 px-4 sm:px-8">
                <button @click="sidebar=true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"><i data-lucide="menu" class="h-5 w-5"></i></button>
                <div class="min-w-0">
                    <h1 class="truncate text-base font-bold text-slate-800 sm:text-lg">@yield('title', 'Dashboard')</h1>
                    <p class="hidden text-xs text-slate-500 sm:block">{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="ml-auto flex items-center gap-2">
                    {{-- Tombol Beralih Mode Petugas / Siswa khusus Anggota PMR saat hari piket --}}
                    @if($u->isAnggotaPmr() && $isPiketHariIni)
                        @if(session('role_mode') === 'petugas')
                            <div class="flex items-center gap-2">
                                <span class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800 border border-emerald-300">
                                    <i data-lucide="stethoscope" class="h-3.5 w-3.5 text-emerald-600"></i> Piket PMR
                                </span>
                                <form action="{{ route('switch-mode') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="mode" value="siswa">
                                    <button type="submit" class="flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer" title="Kembali ke tampilan siswa">
                                        <i data-lucide="repeat" class="h-3.5 w-3.5 text-emerald-600"></i>
                                        <span class="hidden md:inline">Kembali ke</span> Mode Siswa
                                    </button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('switch-mode') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="mode" value="petugas">
                                <button type="submit" class="flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition cursor-pointer" title="Beralih ke mode Petugas UKS untuk piket jaga">
                                    <i data-lucide="stethoscope" class="h-3.5 w-3.5"></i>
                                    <span class="hidden sm:inline">Piket UKS:</span> Mode Petugas
                                </button>
                            </form>
                        @endif
                    @endif

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open=!open" @click.outside="open=false" class="flex items-center gap-2 rounded-lg p-1.5 pr-3 hover:bg-slate-100">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-100 text-xs font-bold text-emerald-700">{{ $u->inisial }}</span>
                            <span class="hidden text-sm font-semibold sm:block">{{ \Illuminate\Support\Str::words($u->name, 2, '') }}</span>
                            <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
                        </button>
                        <div x-show="open" x-cloak x-transition class="absolute right-0 mt-2 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-sm">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-slate-50">
                                <i data-lucide="user-cog" class="h-4 w-4"></i> Profil Saya
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="flex w-full items-center gap-2 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    <i data-lucide="log-out" class="h-4 w-4"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-8 sm:py-8">
            @if($errors->any())
                <div class="mb-6 flex gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                    <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>
                    <ul class="list-inside list-disc space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>

       <footer class="px-8 pb-6 text-center text-xs text-slate-400">
            © {{ date('Y') }} SIM-UKS SMK Wikrama Bogor
        </footer>
    </div>
</div>

@stack('scripts')
</body>
</html>