@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<x-page-header title="Laporan" subtitle="Unduh rekap data dalam format Excel atau PDF.">
</x-page-header>

{{-- Filter Rentang Periode Laporan --}}
<div class="card mb-6 p-5">
    <form method="GET" action="{{ route('petugas.laporan.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-4">
        <div class="grid grid-cols-2 gap-3 flex-1">
            <div>
                <label for="dari" class="label text-xs">Periode Mulai</label>
                <input type="date" name="dari" id="dari" value="{{ $dari }}" class="input text-xs" required>
            </div>
            <div>
                <label for="sampai" class="label text-xs">Periode Selesai</label>
                <input type="date" name="sampai" id="sampai" value="{{ $sampai }}" class="input text-xs" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-sm py-2.5">
            <i data-lucide="filter" class="h-4 w-4"></i> Terapkan Periode
        </button>
    </form>
</div>

{{-- Kartu Download Berkas Cepat --}}
<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    {{-- Export Kunjungan --}}
    <div class="card p-5 border-t-4 border-t-emerald-600 flex flex-col justify-between">
        <div>
            <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-100 text-emerald-700 mb-3">
                <i data-lucide="clipboard-list" class="h-5 w-5"></i>
            </div>
            <h4 class="font-bold text-slate-800 text-sm">Kunjungan UKS</h4>
            <p class="text-xs text-slate-500 mt-1">Keluhan, diagnosa, dan tindakan.</p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
            <a href="{{ route('petugas.laporan.kunjungan.excel', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-secondary btn-sm flex-1 text-xs">
                <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5 text-emerald-600"></i> Excel
            </a>
            <a href="{{ route('petugas.laporan.kunjungan.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-secondary btn-sm flex-1 text-xs">
                <i data-lucide="file-text" class="h-3.5 w-3.5 text-rose-600"></i> PDF
            </a>
        </div>
    </div>

    {{-- Export Obat --}}
    <div class="card p-5 border-t-4 border-t-emerald-600 flex flex-col justify-between">
        <div>
            <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-100 text-emerald-700 mb-3">
                <i data-lucide="pill" class="h-5 w-5"></i>
            </div>
            <h4 class="font-bold text-slate-800 text-sm">Stok Obat</h4>
            <p class="text-xs text-slate-500 mt-1">Sisa stok dan tanggal kadaluarsa.</p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
            <a href="{{ route('petugas.laporan.obat.excel') }}" class="btn btn-secondary btn-sm flex-1 text-xs">
                <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5 text-emerald-600"></i> Excel
            </a>
            <a href="{{ route('petugas.laporan.obat.pdf') }}" class="btn btn-secondary btn-sm flex-1 text-xs">
                <i data-lucide="file-text" class="h-3.5 w-3.5 text-rose-600"></i> PDF
            </a>
        </div>
    </div>

    {{-- Export Mutasi Transaksi --}}
    <div class="card p-5 border-t-4 border-t-emerald-600 flex flex-col justify-between">
        <div>
            <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-100 text-emerald-700 mb-3">
                <i data-lucide="arrow-left-right" class="h-5 w-5"></i>
            </div>
            <h4 class="font-bold text-slate-800 text-sm">Mutasi Stok</h4>
            <p class="text-xs text-slate-500 mt-1">Riwayat obat masuk dan keluar.</p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
            <a href="{{ route('petugas.laporan.transaksi.excel', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-secondary btn-sm flex-1 text-xs">
                <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5 text-emerald-600"></i> Excel
            </a>
            <a href="{{ route('petugas.laporan.transaksi.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-secondary btn-sm flex-1 text-xs">
                <i data-lucide="file-text" class="h-3.5 w-3.5 text-rose-600"></i> PDF
            </a>
        </div>
    </div>

    {{-- Export Cek Kesehatan --}}
    <div class="card p-5 border-t-4 border-t-emerald-600 flex flex-col justify-between">
        <div>
            <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-100 text-emerald-700 mb-3">
                <i data-lucide="heart-handshake" class="h-5 w-5"></i>
            </div>
            <h4 class="font-bold text-slate-800 text-sm">Cek Kesehatan</h4>
            <p class="text-xs text-slate-500 mt-1">Hasil pengukuran, IMT, dan status gizi.</p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
            <a href="{{ route('petugas.laporan.cek-kesehatan.excel', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-secondary btn-sm flex-1 text-xs">
                <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5 text-emerald-600"></i> Excel
            </a>
            <a href="{{ route('petugas.laporan.cek-kesehatan.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-secondary btn-sm flex-1 text-xs">
                <i data-lucide="file-text" class="h-3.5 w-3.5 text-rose-600"></i> PDF
            </a>
        </div>
    </div>
</div>

{{-- Analisis Statistik Database SQL --}}
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
    {{-- Keluhan Terbanyak --}}
    <div class="card p-5">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-1.5">
            <i data-lucide="activity" class="h-4 w-4 text-emerald-600"></i>
            5 Keluhan Siswa Terbanyak
        </h4>
        <div class="space-y-3">
            @php $maxKeluhan = max($keluhan->max('total') ?? 1, 1); @endphp
            @forelse($keluhan as $k)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-semibold text-slate-700 truncate">{{ $k->keluhan }}</span>
                        <span class="font-bold text-slate-800">{{ $k->total }}x</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ max(4, round(($k->total / $maxKeluhan) * 100)) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">Belum ada data keluhan.</p>
            @endforelse
        </div>
    </div>

    {{-- Obat Paling Banyak Diberikan --}}
    <div class="card p-5">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-1.5">
            <i data-lucide="pill" class="h-4 w-4 text-emerald-600"></i>
            5 Obat Paling Sering Diberikan
        </h4>
        <div class="space-y-3">
            @php $maxObat = max($obatTerbanyak->max('total') ?? 1, 1); @endphp
            @forelse($obatTerbanyak as $ot)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-semibold text-slate-700 truncate">{{ $ot->nama_obat }}</span>
                        <span class="font-bold text-slate-800">{{ $ot->total }} {{ $ot->satuan }}</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full" style="width: {{ max(4, round(($ot->total / $maxObat) * 100)) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">Belum ada obat yang diberikan.</p>
            @endforelse
        </div>
    </div>

    {{-- Siswa Tersering Berkunjung --}}
    <div class="card p-5">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-1.5">
            <i data-lucide="users" class="h-4 w-4 text-emerald-600"></i>
            Siswa Paling Sering Berkunjung
        </h4>
        <div class="space-y-3">
            @forelse($siswaTersering as $st)
                <div class="flex items-center justify-between text-xs pb-2 border-b border-slate-100 last:border-0 last:pb-0">
                    <div>
                        <p class="font-bold text-slate-800">{{ $st->name }}</p>
                        <p class="text-[11px] text-slate-400">{{ $st->rombel }} · {{ $st->rayon }}</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                        {{ $st->total }}x kunjungan
                    </span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">Belum ada kunjungan.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Tabel Rekapitulasi Mutasi Stok Obat --}}
<div class="card overflow-hidden">
    <div class="border-b border-slate-100 p-4">
        <h3 class="text-sm font-bold text-slate-800">Tabel Rekap Mutasi Stok Obat ({{ \Carbon\Carbon::parse($dari)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d M Y') }})</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50/75 text-xs">
                <tr>
                    <th class="th w-12 text-center">#</th>
                    <th class="th">Nama Obat</th>
                    <th class="th">Satuan</th>
                    <th class="th text-right">Stok Masuk</th>
                    <th class="th text-right">Stok Keluar</th>
                    <th class="th text-right">Sisa Stok Saat Ini</th>
                    <th class="th">Expired</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($rekapStok as $rs)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                        <td class="td font-bold text-slate-800">{{ $rs->nama_obat }}</td>
                        <td class="td text-slate-600">{{ $rs->satuan }}</td>
                        <td class="td text-right font-bold text-emerald-600">+{{ $rs->total_masuk }}</td>
                        <td class="td text-right font-bold text-rose-600">-{{ $rs->total_keluar }}</td>
                        <td class="td text-right font-black text-slate-800">{{ $rs->stok }}</td>
                        <td class="td text-slate-500 whitespace-nowrap">
                            {{ $rs->kadaluarsa ? \Carbon\Carbon::parse($rs->kadaluarsa)->format('d/m/Y') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty icon="pill" title="Belum ada data obat" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
