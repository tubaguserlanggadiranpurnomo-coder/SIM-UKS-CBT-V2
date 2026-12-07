<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-UKS · SMK Wikrama Bogor</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%23059669'/><path d='M42 22h16v20h20v16H58v20H42V58H22V42h20z' fill='white'/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-slate-800 antialiased selection:bg-emerald-100 selection:text-emerald-900">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                <div class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-600 text-white transition group-hover:bg-emerald-700">
                    <i data-lucide="cross" class="h-5 w-5"></i>
                </div>
                <div class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-slate-900">SIM-UKS</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-600">SMK Wikrama Bogor</span>
                </div>
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                <a href="#fitur" class="transition hover:text-emerald-700">Fitur</a>
                <a href="#alur" class="transition hover:text-emerald-700">Alur Layanan</a>
                <a href="#agenda" class="transition hover:text-emerald-700">Agenda</a>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Buka Dashboard <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="relative overflow-hidden bg-slate-900 text-white">
        <div class="bg-grid-dark absolute inset-0 [mask-image:radial-gradient(ellipse_at_center,black_45%,transparent_85%)]"></div>

        <div class="relative mx-auto max-w-3xl px-6 py-24 text-center lg:py-32">
            <h1 class="text-4xl font-extrabold leading-[1.15] tracking-tight text-white sm:text-5xl">
                Sakit di sekolah? <span class="text-emerald-400">UKS siap membantu</span> dengan cepat.
            </h1>

            <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                Ajukan kunjungan UKS, pantau status pemeriksaan, cek riwayat pemberian obat, dan lihat jadwal kegiatan PMR di sekolah.
            </p>
        </div>
    </section>

    {{-- FITUR --}}
    <section id="fitur" class="border-y border-slate-100 bg-slate-50/70 py-20 lg:py-24">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mx-auto max-w-2xl text-center">
                <span class="inline-block rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700 ring-1 ring-emerald-200/70">Fitur Utama</span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Semua kebutuhan UKS dalam satu tempat</h2>
                <p class="mt-3 text-slate-600">Dirancang praktis untuk siswa, petugas UKS, dan pembina PMR.</p>
            </div>

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach([
                    ['send', 'Pengajuan Online', 'Siswa mengajukan kunjungan UKS atau cek kesehatan langsung dari HP tanpa antre.'],
                    ['clipboard-plus', 'Rekam Medis Digital', 'Diagnosa, tindakan, dan obat tercatat rapi serta mudah dilihat kembali kapan saja.'],
                    ['heart-handshake', 'Cek Kesehatan & IMT', 'Pemeriksaan tinggi, berat, lingkar perut/lengan, hitung IMT otomatis, dan status kesehatan siswa.'],
                    ['pill', 'Stok Obat Otomatis', 'Stok berkurang otomatis saat obat diberikan, lengkap dengan peringatan kadaluarsa.'],
                    ['heart-pulse', 'Manajemen PMR & Agenda', 'Pendaftaran anggota, jadwal piket PMR, serta pengelolaan agenda kegiatan & absensi.'],
                    ['file-spreadsheet', 'Surat & Laporan Excel/PDF', 'Cetak surat hasil cek kesehatan, surat keterangan UKS, serta rekap laporan dalam format Excel & PDF.'],
                ] as [$icon, $title, $desc])
                    <div class="rounded-xl border border-slate-200 bg-white p-6 transition hover:border-emerald-200">
                        <div class="grid h-11 w-11 place-items-center rounded-lg bg-emerald-600 text-white">
                            <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                        </div>
                        <h3 class="mt-5 text-base font-bold text-slate-900">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ALUR --}}
    <section id="alur" class="py-20 lg:py-24">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mx-auto max-w-2xl text-center">
                <span class="inline-block rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-slate-600">Cara Kerja</span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Alur layanan UKS</h2>
                <p class="mt-3 text-slate-600">Empat langkah singkat dari pengajuan sampai penanganan selesai.</p>
            </div>

            <div class="relative mt-14 grid gap-6 md:grid-cols-4">
                <div class="absolute left-12 right-12 top-10 -z-10 hidden h-px bg-slate-200 md:block"></div>

                @foreach([
                    ['log-in', 'Masuk / daftar akun', 'Gunakan akun siswa untuk mengakses layanan UKS.'],
                    ['file-pen-line', 'Ajukan kunjungan', 'Pilih keluhan dan kirim pengajuan dari kelas.'],
                    ['stethoscope', 'Pemeriksaan petugas', 'Petugas UKS memeriksa, mencatat, dan memberi obat.'],
                    ['file-badge', 'Selesai & surat izin', 'Unduh surat keterangan istirahat atau pulang bila perlu.'],
                ] as $n => [$icon, $title, $desc])
                    <div class="relative rounded-xl border border-slate-200 bg-white p-6 transition hover:border-emerald-200">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-600 text-sm font-extrabold text-white">
                                0{{ $n + 1 }}
                            </span>
                            <i data-lucide="{{ $icon }}" class="h-5 w-5 text-slate-300"></i>
                        </div>
                        <h3 class="mt-5 font-bold text-slate-900">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- AGENDA --}}
    <section id="agenda" class="relative overflow-hidden bg-slate-900 py-20 text-white lg:py-24">
        <div class="relative mx-auto max-w-6xl px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="inline-block rounded-full bg-slate-800 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-400 ring-1 ring-slate-700">Kegiatan PMR & UKS</span>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Agenda kegiatan terdekat</h2>
                    <p class="mt-2 text-slate-300">Ikuti berbagai kegiatan kesehatan dan sosial di sekolah.</p>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700">
                    Daftar Kegiatan <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @forelse($agenda as $a)
                    <div class="group rounded-xl border border-slate-800 bg-slate-800/60 p-6 transition hover:border-slate-700 hover:bg-slate-800">
                        <div class="flex items-start gap-4">
                            <div class="shrink-0 rounded-lg bg-white px-3.5 py-2 text-center text-slate-900">
                                <p class="text-xl font-extrabold leading-none">{{ $a->tanggal->format('d') }}</p>
                                <p class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700">{{ $a->tanggal->translatedFormat('M') }}</p>
                            </div>
                            <p class="pt-0.5 text-base font-bold leading-snug">{{ $a->nama_agenda }}</p>
                        </div>
                        <p class="mt-5 flex items-center gap-2 border-t border-slate-700/70 pt-4 text-sm text-slate-300">
                            <i data-lucide="map-pin" class="h-4 w-4 shrink-0 text-emerald-300"></i>
                            <span class="truncate">{{ $a->lokasi }}</span>
                        </p>
                    </div>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-white/20 bg-white/5 p-10 text-center">
                        <i data-lucide="calendar-x" class="mx-auto h-8 w-8 text-emerald-300/80"></i>
                        <p class="mt-3 font-semibold text-white">Belum ada agenda terjadwal</p>
                        <p class="mt-1 text-sm text-emerald-100/80">Pantau terus halaman ini untuk info kegiatan UKS & PMR berikutnya.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-slate-100 bg-white py-8">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-6 text-sm text-slate-500 sm:flex-row">
            <div class="flex items-center gap-2 font-semibold text-slate-700">
                <span class="grid h-6 w-6 place-items-center rounded-md bg-emerald-600 text-white">
                    <i data-lucide="cross" class="h-3.5 w-3.5"></i>
                </span>
                SIM-UKS · SMK Wikrama Bogor
            </div>
            <p>© {{ date('Y') }} Unit Kesehatan Sekolah. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>