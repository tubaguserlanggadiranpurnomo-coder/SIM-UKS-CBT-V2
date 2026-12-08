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
    <nav x-data="{ mobileMenu: false }" class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                <div class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-600 text-white transition group-hover:bg-emerald-700">
                    <i data-lucide="cross" class="h-5 w-5"></i>
                </div>
                <div class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-slate-900">SIM-UKS</span>
                </div>
            </a>

            <div class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                <a href="#fitur" class="transition hover:text-emerald-700">Fitur</a>
                <a href="#alur" class="transition hover:text-emerald-700">Alur Layanan</a>
                <a href="#agenda" class="transition hover:text-emerald-700">Agenda</a>
                <a href="#faq" class="transition hover:text-emerald-700">FAQ</a>
            </div>

            <div class="flex items-center gap-2">
                <div class="hidden items-center gap-2 sm:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            Buka Dashboard <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Masuk</a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">Daftar</a>
                    @endauth
                </div>

                <button
                    type="button"
                    @click="mobileMenu = !mobileMenu"
                    aria-label="Toggle menu navigasi"
                    class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 md:hidden cursor-pointer"
                >
                    <i data-lucide="menu" x-show="!mobileMenu" class="h-5 w-5"></i>
                    <i data-lucide="x" x-show="mobileMenu" x-cloak class="h-5 w-5"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Dropdown --}}
        <div x-show="mobileMenu" x-cloak x-transition class="border-t border-slate-200/70 bg-white px-6 py-4 md:hidden">
            <div class="flex flex-col gap-2 text-sm font-medium text-slate-700">
                <a href="#fitur" @click="mobileMenu = false" class="rounded-lg px-3 py-2 hover:bg-slate-50">Fitur</a>
                <a href="#alur" @click="mobileMenu = false" class="rounded-lg px-3 py-2 hover:bg-slate-50">Alur Layanan</a>
                <a href="#agenda" @click="mobileMenu = false" class="rounded-lg px-3 py-2 hover:bg-slate-50">Agenda</a>
                <a href="#faq" @click="mobileMenu = false" class="rounded-lg px-3 py-2 hover:bg-slate-50">FAQ</a>
            </div>
            <div class="mt-3 flex flex-col gap-2 border-t border-slate-100 pt-3 sm:hidden">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                        Buka Dashboard <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-emerald-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-emerald-700">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO (SPLIT 2 KOLOM) --}}
    <section class="relative overflow-hidden bg-slate-900 text-white">
        <div class="bg-grid-dark absolute inset-0 [mask-image:radial-gradient(ellipse_at_center,black_45%,transparent_85%)]"></div>

        <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-6 py-16 lg:grid-cols-12 lg:py-24">
            {{-- Kolom Kiri: Headline & CTA --}}
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-semibold {{ $isUksBuka ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-slate-700 bg-slate-800/80 text-slate-300' }}">
                    <span class="h-2 w-2 rounded-full {{ $isUksBuka ? 'bg-emerald-400 animate-pulse' : 'bg-slate-400' }}"></span>
                    {{ $isUksBuka ? 'Layanan UKS Buka' : 'Di Luar Jam Layanan' }} · {{ config('uks.info.jam_layanan') }}
                </div>

                <h1 class="mt-5 text-4xl font-extrabold leading-[1.12] tracking-tight text-white sm:text-5xl">
                    Sakit di sekolah? <span class="text-emerald-400">UKS siap membantu</span> dengan cepat.
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    Ajukan kunjungan UKS, pantau status pemeriksaan, cek riwayat pemberian obat, dan lihat jadwal kegiatan PMR di sekolah dalam satu portal terpadu.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-500">
                            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-500">
                            <i data-lucide="send" class="h-4 w-4"></i>
                            Masuk &amp; Ajukan Kunjungan
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-700 bg-slate-800/70 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:border-slate-600 hover:bg-slate-800">
                            Daftar Akun Siswa
                        </a>
                    @endauth
                    <a href="#alur" class="inline-flex items-center gap-1.5 px-3 py-3 text-sm font-semibold text-slate-300 transition hover:text-emerald-400">
                        Lihat Alur <i data-lucide="arrow-down" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Kartu Status Layanan & Piket UKS Hari Ini --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-slate-700/80 bg-slate-800/70 p-6 shadow-2xl backdrop-blur-sm">
                    <div class="flex items-center justify-between border-b border-slate-700/80 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-600/20 text-emerald-400 ring-1 ring-emerald-500/30">
                                <i data-lucide="heart-pulse" class="h-5 w-5"></i>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Operasional</p>
                                <p class="text-sm font-bold text-white">{{ config('uks.info.lokasi') }}</p>
                            </div>
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $isUksBuka ? 'bg-emerald-500/20 text-emerald-300 ring-1 ring-emerald-500/30' : 'bg-slate-700 text-slate-300' }}">
                            {{ $isUksBuka ? 'Aktif' : 'Tutup' }}
                        </span>
                    </div>

                    <div class="mt-4 space-y-3 text-xs">
                        <div class="flex items-center justify-between rounded-xl border border-slate-700/60 bg-slate-900/60 px-3.5 py-3">
                            <span class="flex items-center gap-2 text-slate-300">
                                <i data-lucide="clock" class="h-4 w-4 text-emerald-400"></i>
                                Hari &amp; Jam Layanan
                            </span>
                            <span class="font-semibold text-white">{{ config('uks.info.hari_layanan') }}, {{ config('uks.info.jam_layanan') }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-slate-700/60 bg-slate-900/60 px-3.5 py-3">
                            <span class="flex items-center gap-2 text-slate-300">
                                <i data-lucide="shield-check" class="h-4 w-4 text-emerald-400"></i>
                                Petugas PMR Piket Hari Ini
                            </span>
                            <span class="font-bold {{ $piketHariIniCount > 0 ? 'text-emerald-300' : 'text-slate-400' }}">
                                {{ $piketHariIniCount > 0 ? $piketHariIniCount . ' Petugas Terjadwal' : 'Tidak ada jadwal' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-slate-700/80 pt-4">
                        <p class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Ringkasan Alur Cepat</p>
                        <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                            <div class="rounded-lg border border-slate-700/60 bg-slate-900/40 p-2.5">
                                <i data-lucide="send" class="mx-auto mb-1 h-4 w-4 text-emerald-400"></i>
                                <span class="font-semibold text-slate-200">1. Ajukan</span>
                            </div>
                            <div class="rounded-lg border border-slate-700/60 bg-slate-900/40 p-2.5">
                                <i data-lucide="stethoscope" class="mx-auto mb-1 h-4 w-4 text-emerald-400"></i>
                                <span class="font-semibold text-slate-200">2. Diperiksa</span>
                            </div>
                            <div class="rounded-lg border border-slate-700/60 bg-slate-900/40 p-2.5">
                                <i data-lucide="file-badge" class="mx-auto mb-1 h-4 w-4 text-emerald-400"></i>
                                <span class="font-semibold text-slate-200">3. Surat Izin</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section id="fitur" class="border-b border-slate-100 bg-slate-50/70 py-20 lg:py-24">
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
                    <span class="inline-block rounded-full bg-slate-800 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-400 ring-1 ring-slate-700">Kegiatan PMR &amp; UKS</span>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Agenda kegiatan terdekat</h2>
                    <p class="mt-2 text-slate-300">Ikuti berbagai kegiatan kesehatan dan sosial di sekolah.</p>
                </div>
                @php
                    $agendaUrl = auth()->check()
                        ? (auth()->user()->isSiswa() ? route('siswa.agenda.index') : route('petugas.agenda.index'))
                        : route('login');
                @endphp
                <a href="{{ $agendaUrl }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700">
                    {{ auth()->check() ? 'Lihat Semua Agenda' : 'Daftar Kegiatan' }} <i data-lucide="arrow-right" class="h-4 w-4"></i>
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
                        <p class="mt-1 text-sm text-emerald-100/80">Pantau terus halaman ini untuk info kegiatan UKS &amp; PMR berikutnya.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- FAQ / PANDUAN SINGKAT --}}
    <section id="faq" class="border-b border-slate-100 bg-slate-50/60 py-20 lg:py-24">
        <div class="mx-auto max-w-3xl px-6">
            <div class="text-center">
                <span class="inline-block rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700 ring-1 ring-emerald-200/70">Panduan Singkat</span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Pertanyaan yang sering ditanyakan</h2>
                <p class="mt-3 text-slate-600">Informasi praktis sebelum mengakses layanan UKS atau mendaftar PMR.</p>
            </div>

            <div class="mt-12 space-y-3" x-data="{ open: 0 }">
                @foreach([
                    [
                        'Apakah harus izin guru mata pelajaran sebelum ke UKS?',
                        'Ya. Ajukan permohonan kunjungan melalui SIM-UKS terlebih dahulu, lalu sampaikan izin kepada guru yang sedang mengajar sebelum menuju ruang UKS.'
                    ],
                    [
                        'Bagaimana cara mendapatkan surat keterangan istirahat atau izin pulang?',
                        'Setelah diperiksa oleh Petugas UKS dan status kunjungan selesai atau istirahat, Anda dapat mengunduh surat keterangan resmi dalam format PDF langsung dari halaman detail kunjungan.'
                    ],
                    [
                        'Apakah siswa bisa mengajukan cek kesehatan berkala & cek IMT?',
                        'Bisa. Masuk ke menu Cek Kesehatan di portal siswa, ajukan permohonan, lalu datang ke ruang UKS untuk pengukuran tinggi badan, berat badan, dan perhitungan IMT otomatis.'
                    ],
                    [
                        'Bagaimana cara mendaftar menjadi anggota PMR?',
                        'Buka menu PMR setelah masuk dengan akun siswa, isi formulir pendaftaran, dan tunggu verifikasi dari Pembina PMR / Petugas UKS.'
                    ],
                ] as $idx => [$q, $ans])
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <button
                            type="button"
                            @click="open = open === {{ $idx }} ? null : {{ $idx }}"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-bold text-slate-800 transition hover:bg-slate-50 cursor-pointer"
                            :aria-expanded="(open === {{ $idx }}).toString()"
                        >
                            <span>{{ $q }}</span>
                            <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200" :class="open === {{ $idx }} ? 'rotate-180 text-emerald-600' : ''"></i>
                        </button>
                        <div x-show="open === {{ $idx }}" x-cloak x-transition class="border-t border-slate-100 px-5 py-4 text-sm leading-relaxed text-slate-600">
                            {{ $ans }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FOOTER INFORMATIF --}}
    <footer class="bg-white py-12">
        <div class="mx-auto max-w-6xl px-6">
            <div class="grid gap-8 border-b border-slate-100 pb-10 md:grid-cols-3">
                <div>
                    <div class="flex items-center gap-2.5 font-extrabold text-slate-900">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-600 text-white">
                            <i data-lucide="cross" class="h-4 w-4"></i>
                        </span>
                        <span>SIM-UKS · SMK Wikrama Bogor</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">
                        Sistem Informasi Manajemen Usaha Kesehatan Sekolah untuk layanan kesehatan siswa, rekam medis digital, inventaris obat, dan kegiatan PMR.
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Tautan Cepat</h3>
                    <ul class="mt-3 space-y-2 text-sm text-slate-600">
                        <li><a href="#fitur" class="hover:text-emerald-700">Fitur Utama</a></li>
                        <li><a href="#alur" class="hover:text-emerald-700">Alur Layanan</a></li>
                        <li><a href="#agenda" class="hover:text-emerald-700">Agenda Kegiatan</a></li>
                        <li><a href="#faq" class="hover:text-emerald-700">Panduan &amp; FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Layanan UKS</h3>
                    <ul class="mt-3 space-y-2.5 text-sm text-slate-600">
                        <li class="flex items-start gap-2">
                            <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
                            <span>{{ config('uks.info.lokasi') }}</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="clock" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
                            <span>{{ config('uks.info.hari_layanan') }}, {{ config('uks.info.jam_layanan') }}</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="phone" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
                            <span>{{ config('uks.info.kontak') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col items-center justify-between gap-3 pt-6 text-xs text-slate-400 sm:flex-row">
                <p>© {{ date('Y') }} Unit Kesehatan Sekolah SMK Wikrama Bogor. All rights reserved.</p>
                <p>Dibangun untuk layanan kesehatan sekolah yang cepat &amp; tertib.</p>
            </div>
        </div>
    </footer>

</body>
</html>
