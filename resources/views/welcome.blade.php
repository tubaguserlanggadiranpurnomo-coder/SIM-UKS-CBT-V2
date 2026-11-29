<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-UKS · SMK Wikrama Bogor</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%23059669'/><path d='M42 22h16v20h20v16H58v20H42V58H22V42h20z' fill='white'/></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .bg-grid-slate {
            background-image: linear-gradient(to right, rgba(15, 23, 42, 0.04) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(15, 23, 42, 0.04) 1px, transparent 1px);
            background-size: 36px 36px;
        }
    </style>
</head>
<body class="bg-white font-sans text-slate-800 antialiased selection:bg-emerald-100 selection:text-emerald-900">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-sm shadow-emerald-600/20 transition group-hover:scale-105">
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
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 transition hover:bg-emerald-700">
                        Buka Dashboard <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 transition hover:bg-emerald-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="bg-grid-slate absolute inset-0 -z-20 [mask-image:radial-gradient(ellipse_at_center,black_40%,transparent_80%)]"></div>
        <div class="absolute -top-24 right-0 -z-10 h-[480px] w-[480px] rounded-full bg-emerald-100/70 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -z-10 h-[320px] w-[320px] rounded-full bg-teal-50/80 blur-3xl"></div>

        <div class="mx-auto grid max-w-6xl items-center gap-14 px-6 py-20 lg:grid-cols-2 lg:py-28">
            <div>
                <span class="hero-item inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                    </span>
                    Layanan UKS Digital · SMK Wikrama Bogor
                </span>

                <h1 class="hero-item mt-6 text-4xl font-extrabold leading-[1.15] tracking-tight text-slate-900 sm:text-5xl">
                    Sakit di sekolah? <span class="bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-500 bg-clip-text text-transparent">UKS siap membantu</span> dengan cepat.
                </h1>

                <p class="hero-item mt-5 max-w-lg text-base leading-relaxed text-slate-600 sm:text-lg">
                    Ajukan kunjungan UKS langsung dari HP, pantau status pemeriksaan secara real-time, cek riwayat obat, dan ikuti kegiatan PMR — semuanya tercatat rapi.
                </p>

                <div class="hero-item mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="group inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/25 transition hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-emerald-600/35">
                        Mulai Sekarang
                        <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-0.5"></i>
                    </a>
                    <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                        Lihat Fitur
                    </a>
                </div>

                <div class="hero-item mt-9 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-slate-200/80 pt-6 text-xs font-medium text-slate-500">
                    <span class="inline-flex items-center gap-1.5"><i data-lucide="shield-check" class="h-4 w-4 text-emerald-600"></i> Rekam Medis Aman</span>
                    <span class="inline-flex items-center gap-1.5"><i data-lucide="zap" class="h-4 w-4 text-emerald-600"></i> Tanpa Antre Manual</span>
                    <span class="inline-flex items-center gap-1.5"><i data-lucide="file-check" class="h-4 w-4 text-emerald-600"></i> Surat Keterangan Digital</span>
                </div>
            </div>

            {{-- MOCKUP KARTU STATUS (3D PERSPECTIVE) --}}
            <div class="card-3d-wrap relative lg:pl-4" style="perspective: 1200px;">
                <div class="absolute -inset-3 -z-10 rounded-[2rem] bg-gradient-to-tr from-emerald-200/70 via-teal-100/60 to-sky-100/50 blur-2xl"></div>

                <div class="card-3d-stage relative will-change-transform" style="transform-style: preserve-3d;">
                    {{-- Wrapper kedalaman Z untuk floating badge --}}
                    <div class="absolute -right-2 -top-5 z-20 hidden sm:block" style="transform: translateZ(52px);">
                        <div class="floating-badge flex items-center gap-2 rounded-2xl border border-slate-200/80 bg-white/95 px-3.5 py-2 shadow-xl shadow-slate-900/10 backdrop-blur">
                            <span class="grid h-7 w-7 place-items-center rounded-lg bg-emerald-50 text-emerald-600">
                                <i data-lucide="user-check" class="h-4 w-4"></i>
                            </span>
                            <div class="leading-tight">
                                <p class="text-[11px] font-bold text-slate-800">Petugas Jaga Aktif</p>
                                <p class="text-[10px] text-slate-500">Ruang UKS · Lantai 1</p>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu utama --}}
                    <div class="hero-card relative rounded-3xl border border-slate-200/90 bg-white p-6 shadow-2xl shadow-slate-900/10 sm:p-7" style="transform-style: preserve-3d;">
                        {{-- Layer kilauan cahaya (glare) mengikuti kursor --}}
                        <div class="card-3d-glare pointer-events-none absolute inset-0 rounded-3xl opacity-0 transition-opacity duration-300"></div>

                        <div class="relative flex items-center justify-between border-b border-slate-100 pb-4" style="transform: translateZ(16px);">
                            <div class="flex items-center gap-3">
                                <div class="grid h-10 w-10 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                                    <i data-lucide="activity" class="h-5 w-5"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Status Kunjungan</p>
                                    <p class="text-xs text-slate-500">Kunjungan Hari Ini</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200/60">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span> Istirahat
                            </span>
                        </div>

                        <div class="relative mt-5 space-y-4" style="transform: translateZ(20px);">
                            <div class="absolute bottom-5 left-[17px] top-5 w-px bg-slate-200"></div>

                            @foreach([
                                ['check-circle-2', 'Pengajuan dikirim', '07:42', 'bg-emerald-50 text-emerald-600 ring-emerald-100', 'text-slate-800'],
                                ['stethoscope', 'Diperiksa petugas UKS', '07:50', 'bg-emerald-50 text-emerald-600 ring-emerald-100', 'text-slate-800'],
                                ['bed', 'Istirahat di ruang UKS', '07:55', 'bg-indigo-50 text-indigo-600 ring-indigo-100', 'text-slate-900 font-semibold'],
                                ['home', 'Selesai / kembali ke kelas', '—', 'bg-slate-50 text-slate-400 ring-slate-100', 'text-slate-400'],
                            ] as [$icon, $title, $time, $badgeClass, $textClass])
                                <div class="status-step relative flex items-center gap-3.5">
                                    <div class="relative z-10 grid h-9 w-9 shrink-0 place-items-center rounded-xl ring-4 ring-white {{ $badgeClass }}">
                                        <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>
                                    </div>
                                    <p class="flex-1 text-sm font-medium {{ $textClass }}">{{ $title }}</p>
                                    <span class="rounded-md bg-slate-50 px-2 py-0.5 text-xs font-medium text-slate-400">{{ $time }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="relative mt-6 flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50/90 p-4 shadow-sm" style="transform: translateZ(28px);">
                            <div class="flex items-center gap-3">
                                <div class="grid h-9 w-9 place-items-center rounded-xl bg-white text-emerald-600 shadow-sm">
                                    <i data-lucide="pill" class="h-4 w-4"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Obat Diberikan</p>
                                    <p class="text-sm font-bold text-slate-800">Paracetamol 500mg · 1 tablet</p>
                                </div>
                            </div>
                            <span class="hidden rounded-lg bg-emerald-100/70 px-2 py-1 text-[11px] font-semibold text-emerald-700 sm:inline-block">Tercatat</span>
                        </div>
                    </div>
                </div>
            </div>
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
                    ['send', 'Pengajuan Online', 'Siswa mengajukan kunjungan UKS beserta keluhannya langsung dari HP tanpa antre.'],
                    ['clipboard-plus', 'Rekam Medis Digital', 'Diagnosa, tindakan, dan obat tercatat rapi serta mudah dilihat kembali kapan saja.'],
                    ['pill', 'Stok Obat Otomatis', 'Stok berkurang otomatis saat obat diberikan, lengkap dengan peringatan kadaluarsa.'],
                    ['heart-pulse', 'Manajemen PMR', 'Pendaftaran anggota, pembagian jabatan, dan pengaturan jadwal jaga UKS.'],
                    ['calendar-days', 'Agenda Kegiatan', 'Donor darah, penyuluhan, pelatihan P3K — kelola pendaftaran & absensi peserta.'],
                    ['file-spreadsheet', 'Laporan Excel & PDF', 'Rekap kunjungan, transaksi obat, dan surat keterangan siap cetak sekali klik.'],
                ] as [$icon, $title, $desc])
                    <div class="fitur-card group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm shadow-slate-900/[0.02] transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-900/5">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 transition duration-300 group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white">
                            <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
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
                <div class="absolute left-12 right-12 top-10 -z-10 hidden h-px bg-gradient-to-r from-emerald-200 via-teal-200 to-emerald-200 md:block"></div>

                @foreach([
                    ['log-in', 'Masuk / daftar akun', 'Gunakan akun siswa untuk mengakses layanan UKS.'],
                    ['file-pen-line', 'Ajukan kunjungan', 'Pilih keluhan dan kirim pengajuan dari kelas.'],
                    ['stethoscope', 'Pemeriksaan petugas', 'Petugas UKS memeriksa, mencatat, dan memberi obat.'],
                    ['file-badge', 'Selesai & surat izin', 'Unduh surat keterangan istirahat atau pulang bila perlu.'],
                ] as $n => [$icon, $title, $desc])
                    <div class="alur-step relative rounded-2xl border border-slate-200/80 bg-white p-6 transition hover:border-emerald-200 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-sm font-extrabold text-white shadow-sm shadow-emerald-600/20">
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
    <section id="agenda" class="relative overflow-hidden bg-gradient-to-br from-emerald-800 via-emerald-900 to-teal-950 py-20 text-white lg:py-24">
        <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-teal-400/15 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="inline-block rounded-full bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-200 ring-1 ring-white/15">Kegiatan PMR & UKS</span>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Agenda kegiatan terdekat</h2>
                    <p class="mt-2 text-emerald-100/90">Ikuti berbagai kegiatan kesehatan dan sosial di sekolah.</p>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-emerald-800 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-emerald-50">
                    Daftar Kegiatan <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @forelse($agenda as $a)
                    <div class="agenda-card group rounded-2xl bg-white/10 p-6 backdrop-blur-md ring-1 ring-white/15 transition duration-300 hover:-translate-y-1 hover:bg-white/15">
                        <div class="flex items-start gap-4">
                            <div class="shrink-0 rounded-xl bg-white px-3.5 py-2 text-center text-emerald-800 shadow-sm">
                                <p class="text-xl font-extrabold leading-none">{{ $a->tanggal->format('d') }}</p>
                                <p class="mt-0.5 text-[10px] font-bold uppercase tracking-wider">{{ $a->tanggal->translatedFormat('M') }}</p>
                            </div>
                            <p class="pt-0.5 text-base font-bold leading-snug">{{ $a->nama_agenda }}</p>
                        </div>
                        <p class="mt-5 flex items-center gap-2 border-t border-white/10 pt-4 text-sm text-emerald-100/90">
                            <i data-lucide="map-pin" class="h-4 w-4 shrink-0 text-emerald-300"></i>
                            <span class="truncate">{{ $a->lokasi }}</span>
                        </p>
                    </div>
                @empty
                    <div class="agenda-card col-span-full rounded-2xl border border-dashed border-white/20 bg-white/5 p-10 text-center">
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

    <script>lucide.createIcons();</script>
    <script type="module">
        import { animate, stagger, inView } from "https://cdn.jsdelivr.net/npm/motion@12/+esm";

        const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        const hasFinePointer = window.matchMedia("(pointer: fine)").matches;

        if (!reduceMotion) {
            // 1. Hero entrance
            animate(
                ".hero-item",
                { opacity: [0, 1], y: [22, 0] },
                { duration: 0.6, delay: stagger(0.09), ease: [0.22, 1, 0.36, 1] }
            );

            animate(
                ".hero-card",
                { opacity: [0, 1], y: [28, 0], scale: [0.97, 1] },
                { duration: 0.7, delay: 0.18, ease: [0.22, 1, 0.36, 1] }
            );

            animate(
                ".status-step",
                { opacity: [0, 1], x: [-12, 0] },
                { duration: 0.45, delay: stagger(0.09, { startDelay: 0.42 }), ease: "easeOut" }
            );

            // Floating badge naik-turun halus (tidak bentrok dengan translateZ parent-nya)
            const badge = document.querySelector(".floating-badge");
            if (badge) {
                animate(
                    badge,
                    { y: [0, -6, 0] },
                    { duration: 3.6, repeat: Infinity, ease: "easeInOut" }
                );
            }

            // 2. Efek 3D Perspective Tilt + Glare (khusus desktop / mouse)
            const wrap3d = document.querySelector(".card-3d-wrap");
            const stage3d = document.querySelector(".card-3d-stage");
            const glare = document.querySelector(".card-3d-glare");

            if (hasFinePointer && wrap3d && stage3d) {
                const maxTilt = 14;

                wrap3d.addEventListener("mousemove", (e) => {
                    const rect = wrap3d.getBoundingClientRect();
                    const px = (e.clientX - rect.left) / rect.width;
                    const py = (e.clientY - rect.top) / rect.height;

                    const rotateY = (px - 0.5) * maxTilt * 2;
                    const rotateX = -(py - 0.5) * maxTilt * 2;

                    animate(
                        stage3d,
                        { rotateX, rotateY },
                        { duration: 0.25, ease: "easeOut" }
                    );

                    if (glare) {
                        glare.style.opacity = "1";
                        glare.style.background = `radial-gradient(circle at ${px * 100}% ${py * 100}%, rgba(16, 185, 129, 0.12), transparent 60%)`;
                    }
                });

                wrap3d.addEventListener("mouseleave", () => {
                    animate(
                        stage3d,
                        { rotateX: 0, rotateY: 0 },
                        { duration: 0.65, ease: [0.22, 1, 0.36, 1] }
                    );

                    if (glare) {
                        glare.style.opacity = "0";
                    }
                });
            }

            // 3. Scroll reveal section bawah
            const revealGroup = (sectionSelector, itemSelector, delayStep = 0.08) => {
                const items = document.querySelectorAll(itemSelector);
                if (!items.length) return;

                items.forEach((el) => {
                    el.style.opacity = "0";
                    el.style.transform = "translateY(24px)";
                });

                inView(
                    sectionSelector,
                    () => {
                        animate(
                            itemSelector,
                            { opacity: [0, 1], y: [24, 0] },
                            { duration: 0.55, delay: stagger(delayStep), ease: [0.22, 1, 0.36, 1] }
                        );
                    },
                    { amount: 0.18 }
                );
            };

            revealGroup("#fitur", ".fitur-card", 0.07);
            revealGroup("#alur", ".alur-step", 0.1);
            revealGroup("#agenda", ".agenda-card", 0.1);
        }
    </script>
</body>
</html>