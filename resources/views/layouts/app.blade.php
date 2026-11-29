<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · SIM-UKS Wikrama</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%23059669'/><path d='M42 22h16v20h20v16H58v20H42V58H22V42h20z' fill='white'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('head')
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        @layer components {
            .card { @apply bg-white rounded-2xl border border-slate-200/70 shadow-sm; }
            .btn, .btn-primary, .btn-secondary, .btn-danger, .btn-warning {
                @apply inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition focus:outline-none focus:ring-4 disabled:opacity-50 cursor-pointer;
            }
            .btn-primary { @apply bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-200 shadow-sm shadow-emerald-600/20; }
            .btn-secondary { @apply bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 focus:ring-slate-100; }
            .btn-danger { @apply bg-rose-600 text-white hover:bg-rose-700 focus:ring-rose-200; }
            .btn-warning { @apply bg-amber-500 text-white hover:bg-amber-600 focus:ring-amber-200; }
            .btn-sm { @apply px-3 py-1.5 text-xs rounded-lg; }
            .input { @apply w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 outline-none transition; }
            .label { @apply block text-sm font-semibold text-slate-700 mb-1.5; }
            .th { @apply px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500; }
            .td { @apply px-4 py-3.5 text-sm text-slate-700 align-middle; }
            .nav-link { @apply flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-emerald-100/80 hover:bg-white/10 hover:text-white transition; }
            .nav-link.active { @apply bg-white text-emerald-800 shadow-lg shadow-emerald-950/20 font-semibold; }
            .nav-title { @apply px-3 pt-5 pb-2 text-[11px] font-bold uppercase tracking-widest text-emerald-300/60; }
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased" x-data="{ sidebar: false }">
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
            ['Data Siswa', 'petugas.siswa.index', 'graduation-cap', 'petugas.siswa.*'],
        ]],
        ['title' => 'Inventaris Obat', 'items' => [
            ['Data Obat', 'petugas.obat.index', 'pill', 'petugas.obat.*', $navBadge['obat'] ?? 0],
            ['Transaksi Stok', 'petugas.transaksi.index', 'arrow-left-right', 'petugas.transaksi.*'],
            ['Kotak P3K', 'petugas.p3k.index', 'briefcase-medical', 'petugas.p3k.*'],
        ]],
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
           class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full transform bg-gradient-to-b from-emerald-800 via-emerald-900 to-teal-950 transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 flex flex-col">
        <div class="flex items-center gap-3 px-6 py-6">
            <div class="grid h-11 w-11 place-items-center rounded-2xl bg-white text-emerald-700 shadow-lg">
                <i data-lucide="cross" class="h-6 w-6 fill-emerald-600"></i>
            </div>
            <div>
                <p class="text-lg font-extrabold leading-tight text-white">SIM-UKS</p>
                <p class="text-xs text-emerald-200/80">SMK Wikrama Bogor</p>
            </div>
            <button @click="sidebar=false" class="ml-auto text-emerald-100 lg:hidden"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 pb-6">
            @foreach($nav as $group)
                @if($group['title'])<p class="nav-title">{{ $group['title'] }}</p>@endif
                <div class="space-y-1">
                    @foreach($group['items'] as $item)
                        <a href="{{ route($item[1]) }}" class="nav-link {{ request()->routeIs($item[3]) ? 'active' : '' }}">
                            <i data-lucide="{{ $item[2] }}" class="h-[18px] w-[18px]"></i>
                            <span class="flex-1">{{ $item[0] }}</span>
                            @if(!empty($item[4]))
                                <span class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $item[4] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="m-4 rounded-2xl bg-white/10 p-4">
            <div class="flex items-center gap-3">
                <div class="grid h-10 w-10 place-items-center rounded-full bg-emerald-400 font-bold text-emerald-950">{{ $u->inisial }}</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ $u->name }}</p>
                    <p class="text-xs text-emerald-200/80">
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
                    <p class="hidden text-xs text-slate-500 sm:block">{{ now()->translatedFormat('l, d F Y') }}</p>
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
                                    <button type="submit" class="flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 transition cursor-pointer" title="Kembali ke tampilan siswa">
                                        <i data-lucide="repeat" class="h-3.5 w-3.5 text-emerald-600"></i>
                                        <span class="hidden md:inline">Kembali ke</span> Mode Siswa
                                    </button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('switch-mode') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="mode" value="petugas">
                                <button type="submit" class="flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm shadow-emerald-700/20 hover:from-emerald-700 hover:to-teal-700 transition cursor-pointer" title="Beralih ke mode Petugas UKS untuk piket jaga">
                                    <i data-lucide="stethoscope" class="h-3.5 w-3.5"></i>
                                    <span class="hidden sm:inline">Piket UKS:</span> Mode Petugas
                                </button>
                            </form>
                        @endif
                    @endif

                    @if($isStaff && ($navBadge['kunjungan'] ?? 0) > 0)
                        <a href="{{ route('petugas.kunjungan.index', ['status' => 'Menunggu Validasi']) }}" class="relative rounded-xl p-2.5 text-slate-600 hover:bg-slate-100" title="Kunjungan menunggu">
                            <i data-lucide="bell" class="h-5 w-5"></i>
                            <span class="absolute right-1.5 top-1.5 h-2.5 w-2.5 animate-pulse rounded-full bg-rose-500 ring-2 ring-white"></span>
                        </a>
                    @endif
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open=!open" @click.outside="open=false" class="flex items-center gap-2 rounded-xl p-1.5 pr-3 hover:bg-slate-100">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-100 text-xs font-bold text-emerald-700">{{ $u->inisial }}</span>
                            <span class="hidden text-sm font-semibold sm:block">{{ \Illuminate\Support\Str::words($u->name, 2, '') }}</span>
                            <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
                        </button>
                        <div x-show="open" x-cloak x-transition class="absolute right-0 mt-2 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                            @if($u->isAnggotaPmr() && $isPiketHariIni)
                                <form action="{{ route('switch-mode') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="mode" value="{{ session('role_mode') === 'petugas' ? 'siswa' : 'petugas' }}">
                                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-xs font-bold {{ session('role_mode') === 'petugas' ? 'text-teal-700 hover:bg-teal-50' : 'text-emerald-700 hover:bg-emerald-50' }} border-b border-slate-100 transition cursor-pointer">
                                        <i data-lucide="repeat" class="h-3.5 w-3.5"></i>
                                        {{ session('role_mode') === 'petugas' ? 'Beralih ke Mode Siswa' : 'Beralih ke Mode Petugas UKS' }}
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-slate-50"><i data-lucide="user-cog" class="h-4 w-4"></i> Profil Saya</a>
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button class="flex w-full items-center gap-2 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50"><i data-lucide="log-out" class="h-4 w-4"></i> Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-8 sm:py-8">
            @if($errors->any())
                <div class="mb-6 flex gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                    <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>
                    <ul class="list-inside list-disc space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="px-8 pb-6 text-center text-xs text-slate-400">© {{ date('Y') }} SIM-UKS SMK Wikrama Bogor · Sehat itu investasi 💚</footer>
    </div>
</div>

<script>
    lucide.createIcons();

    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true });
    @if(session('success')) Toast.fire({ icon: 'success', title: @json(session('success')) }); @endif
    @if(session('error')) Swal.fire({ icon: 'error', title: 'Oops...', text: @json(session('error')), confirmButtonColor: '#059669' }); @endif

    // Konfirmasi aksi: <form data-confirm="Pesan">
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.dataset.confirm || form.dataset.confirmed) return;
        e.preventDefault();
        Swal.fire({
            title: 'Apakah Anda yakin?', text: form.dataset.confirm, icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#e11d48', cancelButtonColor: '#64748b', confirmButtonText: 'Ya, lanjutkan', cancelButtonText: 'Batal'
        }).then(r => { if (r.isConfirmed) { form.dataset.confirmed = 1; form.submit(); } });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/animejs@3.2.2/lib/anime.min.js"></script>
<script>
    (function () {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduceMotion || typeof anime === 'undefined') return;

        const statCards = document.querySelectorAll('.stat-card-anim');
        if (statCards.length) {
            anime({
                targets: statCards,
                opacity: [0, 1],
                translateY: [18, 0],
                duration: 600,
                delay: anime.stagger(75),
                easing: 'easeOutExpo',
                complete: () => {
                    statCards.forEach(el => (el.style.transform = ''));
                },
            });
        }

        // 2. Animasi number counter untuk nilai statistik
        document.querySelectorAll('[data-counter]').forEach((el, idx) => {
            const target = parseFloat(el.dataset.counter);
            if (isNaN(target)) return;

            const isDecimal = !Number.isInteger(target);
            const obj = { val: 0 };

            anime({
                targets: obj,
                val: target,
                duration: 950,
                delay: 120 + idx * 75,
                easing: 'easeOutExpo',
                update: () => {
                    el.textContent = isDecimal
                        ? obj.val.toFixed(1)
                        : Math.round(obj.val).toLocaleString('id-ID');
                },
            });
        });
    })();
</script>
@stack('scripts')
</body>
</html>