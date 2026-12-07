@extends('layouts.app')

@section('title', 'Kunjungan UKS')

@section('content')
<x-page-header title="Kunjungan & Rekam Medis" subtitle="Kelola antrean kunjungan siswa, rekam medis, tindakan, dan pemberian obat UKS.">
    <a href="{{ route('petugas.kunjungan.create') }}" class="btn btn-primary">
        <i data-lucide="plus-circle" class="h-4 w-4"></i> Catat Kunjungan Baru
    </a>
</x-page-header>

{{-- Rekap Status Mini Cards --}}
<div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
    <a href="{{ route('petugas.kunjungan.index') }}" class="card flex flex-col p-3.5 transition hover:border-emerald-300 {{ !request('status') ? 'ring-2 ring-emerald-500 bg-emerald-50/30' : '' }}">
        <span class="text-xs font-semibold text-slate-500">Semua Status</span>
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
    @foreach(\App\Models\Kunjungan::STATUS as $st)
        @php
            $cnt = $rekapStatus[$st] ?? 0;
            $color = \App\Models\Kunjungan::STATUS_COLOR[$st] ?? 'slate';
            $isActive = request('status') === $st;
        @endphp
        <a href="{{ route('petugas.kunjungan.index', array_merge(request()->except(['page', 'status']), ['status' => $st])) }}"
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
    <form method="GET" action="{{ route('petugas.kunjungan.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5 items-end">
        <div class="lg:col-span-2">
            <label class="label text-xs">Pencarian</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa, NIS, atau keluhan..." class="input pl-10 text-xs">
            </div>
        </div>

        <div>
            <label class="label text-xs">Status</label>
            <select name="status" class="input text-xs">
                <option value="">Semua Status</option>
                @foreach(\App\Models\Kunjungan::STATUS as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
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
            <button type="submit" class="btn btn-primary btn-sm flex-1">
                <i data-lucide="filter" class="h-3.5 w-3.5"></i> Filter
            </button>
            @if(request()->hasAny(['q', 'status', 'dari', 'sampai']))
                <a href="{{ route('petugas.kunjungan.index') }}" class="btn btn-secondary btn-sm" title="Reset filter">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Data Kunjungan --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50/75">
                <tr>
                    <th class="th w-12 text-center">#</th>
                    <th class="th">Siswa</th>
                    <th class="th">
                        <x-sort-link field="date" label="Waktu" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th">
                        <x-sort-link field="keluhan" label="Keluhan" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th">Diagnosa & Obat</th>
                    <th class="th">
                        <x-sort-link field="status" label="Status" :sort="$sort" :dir="$dir" />
                    </th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($kunjungan as $k)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td text-center text-xs font-semibold text-slate-400">
                            {{ $loop->iteration + ($kunjungan->currentPage() - 1) * $kunjungan->perPage() }}
                        </td>
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-emerald-100 font-bold text-xs text-emerald-800">
                                    {{ $k->user ? substr($k->user->name, 0, 2) : '?' }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $k->user->name ?? 'User dihapus' }}</p>
                                    @if($k->user?->siswa)
                                        <p class="text-xs text-slate-500">
                                            NIS {{ $k->user->siswa->nis }} · {{ $k->user->siswa->rombel }} ({{ $k->user->siswa->rayon }})
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="td whitespace-nowrap">
                            <p class="font-medium text-slate-700">
                                {{ ($k->date ?? $k->created_at)->translatedFormat('d M Y') }}
                            </p>
                            <p class="text-xs text-slate-400">
                                {{ ($k->date ?? $k->created_at)->format('H:i') }} WIB
                            </p>
                        </td>
                        <td class="td max-w-xs">
                            <p class="font-medium text-slate-800 line-clamp-2" title="{{ $k->keluhan }}">
                                {{ $k->keluhan }}
                            </p>
                        </td>
                        <td class="td">
                            <div>
                                @if($k->diagnosa)
                                    <p class="text-xs font-semibold text-slate-700">
                                        <span class="text-slate-400 font-normal">Diag:</span> {{ $k->diagnosa }}
                                    </p>
                                @else
                                    <span class="text-xs italic text-slate-400">Belum ada diagnosa</span>
                                @endif

                                @if($k->obat->isNotEmpty())
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @foreach($k->obat as $ob)
                                            <span class="inline-flex items-center gap-1 rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-600">
                                                <i data-lucide="pill" class="h-3 w-3 text-emerald-600"></i>
                                                {{ $ob->nama_obat }} ({{ $ob->pivot->jumlah }})
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="td whitespace-nowrap">
                            <x-badge :color="$k->status_color">
                                {{ $k->status }}
                            </x-badge>
                            
                            {{-- Fast status change --}}
                            <form action="{{ route('petugas.kunjungan.status', $k) }}" method="POST" class="mt-1.5">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-2 py-0.5 text-[11px] font-medium text-slate-600 shadow-sm focus:border-emerald-500 focus:outline-none">
                                    @foreach(\App\Models\Kunjungan::STATUS as $st)
                                        <option value="{{ $st }}" {{ $k->status === $st ? 'selected' : '' }}>
                                            Ubah: {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="td text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('petugas.kunjungan.show', $k) }}" class="btn btn-primary btn-sm" title="Pemeriksaan & Rekam Medis">
                                    <i data-lucide="stethoscope" class="h-3.5 w-3.5"></i>
                                    <span class="hidden sm:inline">Periksa</span>
                                </a>
                                <a href="{{ route('petugas.kunjungan.cetak', $k) }}" target="_blank" class="btn btn-secondary btn-sm" title="Cetak Surat Keterangan">
                                    <i data-lucide="printer" class="h-3.5 w-3.5"></i>
                                </a>
                                <form action="{{ route('petugas.kunjungan.destroy', $k) }}" method="POST" data-confirm="Hapus data kunjungan {{ $k->user->name ?? '' }}? Stok obat yang diberikan akan dikembalikan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm p-1.5" title="Hapus kunjungan">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty icon="stethoscope" title="Tidak ada data kunjungan" message="Tidak ada catatan kunjungan yang cocok dengan kriteria pencarian Anda." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kunjungan->hasPages())
        <div class="border-t border-slate-100 p-4">
            {{ $kunjungan->links('components.pagination') }}
        </div>
    @endif
</div>
@endsection
