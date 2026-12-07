<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · SIM-UKS Wikrama</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%23059669'/><path d='M42 22h16v20h20v16H58v20H42V58H22V42h20z' fill='white'/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased" data-flash-success="{{ session('success') }}">
<div class="grid min-h-screen lg:grid-cols-2">
    {{-- Panel kiri: branding --}}
    <div class="relative hidden overflow-hidden bg-slate-900 border-r border-slate-800 p-12 text-white lg:flex lg:flex-col">
        <a href="{{ route('home') }}" class="relative flex items-center gap-3">
            <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-600 text-white">
                <i data-lucide="cross" class="h-5 w-5 fill-white"></i>
            </div>
            <div>
                <p class="text-lg font-extrabold">SIM-UKS</p>
                <p class="text-xs text-slate-400">SMK Wikrama Bogor</p>
            </div>
        </a>

        <div class="relative my-auto max-w-md">
            <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-white">Sistem Informasi Usaha Kesehatan Sekolah</h2>
            <p class="mt-4 text-sm leading-relaxed text-slate-300">Catat kunjungan, pantau rekam medis, kelola stok obat, dan atur jadwal kegiatan PMR dalam satu sistem.</p>
            <div class="mt-10 grid grid-cols-2 gap-3">
                @foreach([['stethoscope','Rekam medis digital'],['pill','Stok obat terpantau'],['heart-pulse','Manajemen PMR'],['file-bar-chart','Laporan Excel & PDF']] as [$ic,$tx])
                    <div class="flex items-center gap-3 rounded-xl border border-slate-800 bg-slate-800/60 p-3">
                        <i data-lucide="{{ $ic }}" class="h-4 w-4 shrink-0 text-emerald-400"></i>
                        <span class="text-sm font-medium text-slate-200">{{ $tx }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="relative text-xs text-slate-500">© {{ date('Y') }} Unit Kesehatan Sekolah SMK Wikrama Bogor</p>
    </div>

    {{-- Panel kanan: form --}}
    <div class="flex items-center justify-center p-6 sm:p-12">
        <div class="w-full @yield('width', 'max-w-md')">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-600 text-white">
                    <i data-lucide="cross" class="h-5 w-5"></i>
                </div>
                <p class="text-lg font-extrabold text-slate-900">SIM-UKS</p>
            </a>
            @yield('content')
        </div>
    </div>
</div>

</body>
</html>