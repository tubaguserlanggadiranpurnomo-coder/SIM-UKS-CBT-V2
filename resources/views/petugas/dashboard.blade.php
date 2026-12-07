@extends('layouts.app')

@section('title', 'Dashboard Petugas UKS')

@section('content')
<x-page-header title="Ringkasan Hari Ini">
    <a href="{{ route('petugas.kunjungan.create') }}" class="btn btn-primary">
        <i data-lucide="plus-circle" class="h-4 w-4"></i> Catat Kunjungan
    </a>
</x-page-header>

{{-- Kartu Statistik Utama --}}
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <x-stat-card label="Total Siswa" :value="$totalSiswa" icon="users" :href="route('petugas.siswa.index')" />
    <x-stat-card label="Menunggu Validasi" :value="$pendingCount" icon="clock" :href="route('petugas.kunjungan.index', ['status' => 'Menunggu Validasi'])" />
    <x-stat-card label="Total Kunjungan" :value="$totalKunjungan" icon="clipboard-list" :href="route('petugas.kunjungan.index')" />
    <x-stat-card label="Inventaris Obat" :value="$totalObat" icon="pill" :href="route('petugas.obat.index')" />
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
    {{-- Antrean Kunjungan & Kunjungan Aktif --}}
    <div class="lg:col-span-2">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 p-4">
                <div class="flex items-center gap-2">
                    <div class="grid h-8 w-8 place-items-center rounded-lg bg-amber-100 text-amber-700">
                        <i data-lucide="user-check" class="h-4 w-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Kunjungan Aktif &amp; Antrean</h3>
                        <p class="text-xs text-slate-500">Menunggu validasi, sedang diperiksa, atau istirahat</p>
                    </div>
                </div>
                <a href="{{ route('petugas.kunjungan.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="border-b border-slate-200 bg-slate-50/75 text-xs">
                        <tr>
                            <th class="th">Siswa</th>
                            <th class="th">Waktu</th>
                            <th class="th">Keluhan</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($antrian as $a)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="td font-medium text-slate-800">
                                    <div class="flex items-center gap-2">
                                        <div class="grid h-7 w-7 place-items-center rounded-lg bg-emerald-100 font-bold text-[10px] text-emerald-700">
                                            {{ substr($a->user->name ?? 'S', 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $a->user->name ?? '-' }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $a->user->siswa->rombel ?? '' }} · {{ $a->user->siswa->rayon ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="td text-slate-500 whitespace-nowrap">
                                    {{ ($a->date ?? $a->created_at)->diffForHumans() }}
                                </td>
                                <td class="td text-slate-700">
                                    <p class="line-clamp-1 font-medium">{{ $a->keluhan }}</p>
                                </td>
                                <td class="td whitespace-nowrap">
                                    <x-badge :color="$a->status_color">{{ $a->status }}</x-badge>
                                </td>
                                <td class="td text-right whitespace-nowrap">
                                    <a href="{{ route('petugas.kunjungan.show', $a) }}" class="btn btn-primary btn-sm py-1 px-2.5 text-xs">
                                        <i data-lucide="stethoscope" class="h-3 w-3"></i> {{ $a->status === 'Menunggu Validasi' ? 'Periksa' : 'Kelola' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-500 text-xs">
                                    <i data-lucide="check-circle" class="mx-auto h-8 w-8 text-emerald-500 mb-2"></i>
                                    Tidak ada kunjungan aktif atau antrean saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Antrean Cek Kesehatan Menunggu Pemeriksaan --}}
        @if($cekKesehatanMenungguCount > 0)
            <div class="card overflow-hidden mt-6">
                <div class="flex items-center justify-between border-b border-slate-100 p-4">
                    <div class="flex items-center gap-2">
                        <div class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                            <i data-lucide="heart-handshake" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Antrean Cek Kesehatan ({{ $cekKesehatanMenungguCount }})</h3>
                            <p class="text-xs text-slate-500">Menunggu pengukuran &amp; pemeriksaan</p>
                        </div>
                    </div>
                    <a href="{{ route('petugas.cek-kesehatan.index', ['status' => \App\Models\CekKesehatan::STATUS_MENUNGGU]) }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($cekKesehatanMenunggu as $ck)
                        <div class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-slate-50/50 transition">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 truncate">{{ $ck->user->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $ck->user->siswa->rombel ?? '' }} · {{ $ck->tanggal_periksa?->translatedFormat('d M Y') ?? '-' }}</p>
                            </div>
                            <a href="{{ route('petugas.cek-kesehatan.show', $ck) }}" class="btn btn-secondary btn-sm py-1 px-2.5 text-xs shrink-0">
                                Periksa
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Statistik Grafik Kunjungan 7 Hari --}}
        <div class="card p-6 mt-6">
            <h3 class="text-sm font-bold text-slate-800 mb-1 flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="h-4 w-4 text-emerald-600"></i>
                Grafik Kunjungan 7 Hari Terakhir
            </h3>
            <p class="text-xs text-slate-500 mb-6">Jumlah kunjungan per hari.</p>

            <div class="flex items-end gap-3 h-44 pt-6 pb-2 border-b border-slate-100">
                @php $maxVal = max(max($grafik['data'] ?? [1]), 1); @endphp
                @foreach($grafik['data'] as $idx => $val)
                    @php
                        $heightPercent = ($val / $maxVal) * 100;
                        $label = $grafik['labels'][$idx] ?? '';
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                        <span class="text-[11px] font-bold text-slate-600 transition group-hover:text-emerald-700">{{ $val }}</span>
                        <div class="w-full max-w-[36px] rounded-t-lg bg-emerald-500/80 group-hover:bg-emerald-600 transition-all duration-300" style="height: {{ max($heightPercent, 8) }}%;"></div>
                        <span class="text-[10px] text-slate-500 font-medium truncate w-full text-center">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Jadwal Jaga PMR & Agenda Mendatang --}}
    <div class="space-y-6">
        {{-- Jadwal Jaga PMR Hari Ini --}}
        <div class="card p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="shield-check" class="h-4 w-4 text-emerald-600"></i>
                    <h4 class="text-sm font-bold text-slate-800">Petugas Jaga PMR Hari Ini</h4>
                </div>
                <span class="text-xs font-semibold text-emerald-700">{{ now()->locale('id')->dayName }}</span>
            </div>

            <div class="mt-4 space-y-3">
                @forelse($jagaHariIni as $jaga)
                    <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2.5 border border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="grid h-7 w-7 place-items-center rounded-lg bg-emerald-100 font-bold text-xs text-emerald-800">
                                {{ substr($jaga->anggotaPmr->siswa->user->name ?? 'P', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ $jaga->anggotaPmr->siswa->user->name ?? '-' }}</p>
                                <p class="text-[10px] text-slate-500">{{ $jaga->anggotaPmr->siswa->rombel ?? '' }} · {{ $jaga->anggotaPmr->jabatan }}</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-600 bg-white px-2 py-0.5 rounded border border-slate-200">
                            {{ $jaga->jam_jaga }}
                        </span>
                    </div>
                @empty
                    <p class="py-4 text-center text-xs text-slate-400">Tidak ada jadwal piket hari ini.</p>
                @endforelse
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                <a href="{{ route('petugas.jadwal.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Kelola Jadwal &rarr;
                </a>
            </div>
        </div>

        {{-- Agenda Kegiatan Mendatang --}}
        <div class="card p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="calendar" class="h-4 w-4 text-emerald-600"></i>
                    <h4 class="text-sm font-bold text-slate-800">Agenda UKS Mendatang</h4>
                </div>
                <a href="{{ route('petugas.agenda.create') }}" class="text-xs text-emerald-700 font-bold hover:underline">+ Baru</a>
            </div>

            <div class="mt-4 space-y-3">
                @forelse($agendaMendatang as $ag)
                    <a href="{{ route('petugas.agenda.show', $ag) }}" class="block rounded-xl border border-slate-100 bg-slate-50/50 p-3 hover:border-emerald-200 hover:bg-emerald-50/20 transition">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-emerald-700">{{ $ag->tanggal->translatedFormat('d F Y') }}</span>
                            <span class="text-slate-500">{{ $ag->peserta_count }} Peserta</span>
                        </div>
                        <p class="font-bold text-slate-800 text-xs truncate">{{ $ag->nama_agenda }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-1">
                            <i data-lucide="map-pin" class="h-3 w-3"></i> {{ $ag->lokasi }}
                        </p>
                    </a>
                @empty
                    <p class="py-4 text-center text-xs text-slate-400">Belum ada agenda.</p>
                @endforelse
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                <a href="{{ route('petugas.agenda.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Lihat Semua Agenda &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
