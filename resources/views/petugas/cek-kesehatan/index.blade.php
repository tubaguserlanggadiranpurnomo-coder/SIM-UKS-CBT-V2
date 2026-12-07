@extends('layouts.app')

@section('title', 'Cek Kesehatan Siswa')

@section('content')
<x-page-header title="Cek Kesehatan Siswa" subtitle="Kelola antrean pengajuan cek kesehatan, input hasil antropometri &amp; IMT, dan cetak surat keterangan.">
    <a href="{{ route('petugas.cek-kesehatan.create') }}" class="btn btn-primary">
        <i data-lucide="plus-circle" class="h-4 w-4"></i> Input Cek Kesehatan Baru
    </a>
</x-page-header>

{{-- Rekap Status Mini Cards --}}
<div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
    <a href="{{ route('petugas.cek-kesehatan.index') }}" class="card flex flex-col p-3.5 transition hover:border-emerald-300 {{ !request('status') ? 'ring-2 ring-emerald-500 bg-emerald-50/30' : '' }}">
        <span class="text-xs font-semibold text-slate-500">Semua Pemeriksaan</span>
        <span class="mt-1 text-2xl font-black text-slate-800">{{ $rekapStatus->sum() }}</span>
    </a>
    @php
        $dotColors = [
            'slate' => 'bg-slate-500',
            'emerald' => 'bg-emerald-500',
            'amber' => 'bg-amber-500',
            'rose' => 'bg-rose-500',
        ];
    @endphp
    @foreach(\App\Models\CekKesehatan::STATUS as $st)
        @php
            $cnt = $rekapStatus[$st] ?? 0;
            $color = \App\Models\CekKesehatan::STATUS_COLOR[$st] ?? 'slate';
            $isActive = request('status') === $st;
        @endphp
        <a href="{{ route('petugas.cek-kesehatan.index', array_merge(request()->except(['page', 'status']), ['status' => $st])) }}"
           class="card flex flex-col p-3.5 transition hover:border-slate-300 {{ $isActive ? 'ring-2 ring-emerald-500 bg-emerald-50/30' : '' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-600 truncate">{{ $st }}</span>
                <span class="h-2 w-2 rounded-full {{ $dotColors[$color] ?? 'bg-slate-500' }}"></span>
            </div>
            <span class="mt-1 text-2xl font-black text-slate-800">{{ $cnt }}</span>
        </a>
    @endforeach
</div>

{{-- Filter & Search Card --}}
<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('petugas.cek-kesehatan.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6 items-end">
        <div class="lg:col-span-2">
            <label class="label text-xs">Pencarian</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa, NIS, atau keperluan..." class="input pl-10 text-xs">
            </div>
        </div>

        <div>
            <label class="label text-xs">Status</label>
            <select name="status" class="input text-xs">
                <option value="">Semua Status</option>
                @foreach(\App\Models\CekKesehatan::STATUS as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="label text-xs">Status Kesehatan</label>
            <select name="status_kesehatan" class="input text-xs">
                <option value="">Semua</option>
                @foreach(\App\Models\CekKesehatan::STATUS_KESEHATAN as $sk)
                    <option value="{{ $sk }}" {{ request('status_kesehatan') === $sk ? 'selected' : '' }}>{{ $sk }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <div>
                <label class="label text-xs">Dari</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="input text-xs px-2">
            </div>
            <div>
                <label class="label text-xs">Sampai</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="input text-xs px-2">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-secondary btn-sm flex-1">
                <i data-lucide="filter" class="h-3.5 w-3.5"></i> Filter
            </button>
            @if(request()->hasAny(['q', 'status', 'status_kesehatan', 'dari', 'sampai']))
                <a href="{{ route('petugas.cek-kesehatan.index') }}" class="btn btn-secondary btn-sm" title="Reset filter">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Data Cek Kesehatan --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50/75 border-b border-slate-200">
                <tr>
                    <th class="th">
                        <x-sort-link field="tanggal_periksa" label="Tanggal" :current="$sort" :dir="$dir" />
                    </th>
                    <th class="th">Siswa</th>
                    <th class="th">Antropometri &amp; IMT</th>
                    <th class="th">
                        <x-sort-link field="status_kesehatan" label="Kesimpulan" :current="$sort" :dir="$dir" />
                    </th>
                    <th class="th">
                        <x-sort-link field="status" label="Status" :current="$sort" :dir="$dir" />
                    </th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($cekKesehatan as $c)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td whitespace-nowrap text-xs">
                            <p class="font-semibold text-slate-800">{{ ($c->tanggal_periksa ?? $c->created_at)->translatedFormat('d M Y') }}</p>
                            <p class="text-slate-400">{{ ($c->tanggal_periksa ?? $c->created_at)->format('H:i') }} WIB</p>
                        </td>
                        <td class="td text-xs">
                            <p class="font-semibold text-slate-800">{{ $c->user->name ?? '-' }}</p>
                            <p class="text-[11px] text-slate-500">
                                {{ $c->user?->siswa?->nis ?? '-' }} · {{ $c->user?->siswa?->rombel ?? '-' }}
                            </p>
                            @if($c->keperluan)
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $c->keperluan }}</p>
                            @endif
                        </td>
                        <td class="td text-xs whitespace-nowrap">
                            @if($c->isSelesai())
                                <p class="font-semibold text-slate-800">
                                    {{ number_format($c->tinggi_badan, 1) }} cm / {{ number_format($c->berat_badan, 1) }} kg
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    IMT: <span class="font-semibold">{{ number_format($c->imt, 2) }}</span> ({{ $c->kategori_gizi }})
                                </p>
                            @else
                                <span class="text-slate-400 italic">Belum diperiksa</span>
                            @endif
                        </td>
                        <td class="td text-xs">
                            @if($c->status_kesehatan)
                                <x-badge :color="$c->status_kesehatan_color">{{ $c->status_kesehatan }}</x-badge>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="td text-xs">
                            <x-badge :color="$c->status_color">{{ $c->status }}</x-badge>
                        </td>
                        <td class="td text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('petugas.cek-kesehatan.show', $c) }}" class="btn btn-primary btn-sm">
                                    <i data-lucide="clipboard-check" class="h-3.5 w-3.5"></i>
                                    {{ $c->isSelesai() ? 'Detail / Edit' : 'Periksa' }}
                                </a>
                                @if($c->isSelesai())
                                    <a href="{{ route('petugas.cek-kesehatan.cetak.pdf', $c) }}" class="btn btn-secondary btn-sm text-rose-600" title="Cetak PDF">
                                        <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
                                    </a>
                                    <a href="{{ route('petugas.cek-kesehatan.cetak.excel', $c) }}" class="btn btn-secondary btn-sm text-emerald-600" title="Export Excel">
                                        <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6">
                            <x-empty title="Belum ada data cek kesehatan" message="Belum ada pengajuan atau catatan cek kesehatan siswa." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($cekKesehatan->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $cekKesehatan->links() }}
        </div>
    @endif
</div>
@endsection
