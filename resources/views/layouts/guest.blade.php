<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · SIM-UKS Wikrama</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%23059669'/><path d='M42 22h16v20h20v16H58v20H42V58H22V42h20z' fill='white'/></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style type="text/tailwindcss">
        @theme { --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        @layer components {
            .input { @apply w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 outline-none transition; }
            .label { @apply block text-sm font-semibold text-slate-700 mb-1.5; }
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
<div class="grid min-h-screen lg:grid-cols-2">
    {{-- Panel kiri: branding --}}
    <div class="relative hidden overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-900 p-12 text-white lg:flex lg:flex-col">
        <div class="guest-blob absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/10 blur-2xl"></div>
        <div class="guest-blob absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-teal-400/20 blur-3xl"></div>

        <a href="{{ route('home') }}" class="guest-brand relative flex items-center gap-3">
            <div class="grid h-11 w-11 place-items-center rounded-2xl bg-white text-emerald-700 shadow-lg">
                <i data-lucide="cross" class="h-6 w-6 fill-emerald-600"></i>
            </div>
            <div>
                <p class="text-lg font-extrabold">SIM-UKS</p>
                <p class="text-xs text-emerald-100">SMK Wikrama Bogor</p>
            </div>
        </a>

        <div class="relative my-auto max-w-md">
            <h2 class="guest-brand text-4xl font-extrabold leading-tight">Layanan kesehatan sekolah, kini lebih cepat & tertata.</h2>
            <p class="guest-brand mt-4 text-emerald-100">Ajukan kunjungan UKS, pantau rekam medis, kelola stok obat, hingga kegiatan PMR — semua dalam satu aplikasi.</p>
            <div class="mt-10 grid grid-cols-2 gap-4">
                @foreach([['stethoscope','Rekam medis digital'],['pill','Stok obat otomatis'],['heart-pulse','Manajemen PMR'],['file-bar-chart','Laporan Excel & PDF']] as [$ic,$tx])
                    <div class="guest-feature flex items-center gap-3 rounded-2xl bg-white/10 p-3 backdrop-blur">
                        <i data-lucide="{{ $ic }}" class="h-5 w-5 text-emerald-200"></i>
                        <span class="text-sm font-medium">{{ $tx }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="guest-brand relative text-xs text-emerald-200">© {{ date('Y') }} Unit Kesehatan Sekolah SMK Wikrama Bogor</p>
    </div>

    {{-- Panel kanan: form --}}
    <div class="flex items-center justify-center p-6 sm:p-12">
        <div class="guest-form w-full @yield('width', 'max-w-md')">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                <div class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-600 text-white">
                    <i data-lucide="cross" class="h-5 w-5"></i>
                </div>
                <p class="text-lg font-extrabold text-emerald-800">SIM-UKS</p>
            </a>
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/animejs@3.2.2/lib/anime.min.js"></script>
<script>
    lucide.createIcons();

    @if(session('success'))
        Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true }).fire({ icon: 'success', title: @json(session('success')) });
    @endif

    (function () {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduceMotion || typeof anime === 'undefined') return;

        const tl = anime.timeline({ easing: 'easeOutExpo' });

        tl.add({
            targets: '.guest-brand',
            opacity: [0, 1],
            translateY: [20, 0],
            duration: 650,
            delay: anime.stagger(80),
        })
        .add({
            targets: '.guest-feature',
            opacity: [0, 1],
            translateY: [16, 0],
            scale: [0.96, 1],
            duration: 550,
            delay: anime.stagger(70),
        }, '-=400')
        .add({
            targets: '.guest-form',
            opacity: [0, 1],
            translateY: [24, 0],
            duration: 650,
        }, 120);

        anime({
            targets: '.guest-blob',
            translateY: [-10, 10],
            duration: 4200,
            direction: 'alternate',
            loop: true,
            easing: 'easeInOutSine',
        });
    })();
</script>
</body>
</html>