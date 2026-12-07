@extends('layouts.app')

@section('title', 'Kotak P3K & Alur Rujukan')

@section('content')
<x-page-header title="Kotak P3K & Alur Rujukan" subtitle="Inventaris peralatan medis P3K, lokasi penyimpanan di sekolah, dan prosedur alur rujukan ke faskes.">
    <a href="{{ route('petugas.p3k.create') }}" class="btn btn-primary">
        <i data-lucide="plus-circle" class="h-4 w-4"></i> Tambah Item P3K
    </a>
</x-page-header>

{{-- Rekap Ringkas P3K --}}
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="card p-5 border-l-4 border-l-emerald-500">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Item P3K</p>
        <p class="mt-1 text-3xl font-black text-slate-800">{{ $rekap['total'] }}</p>
    </div>
    <a href="{{ route('petugas.p3k.index', ['status' => 'habis']) }}" class="card p-5 border-l-4 border-l-rose-500 transition hover:border-slate-300 {{ request('status') === 'habis' ? 'ring-2 ring-rose-400' : '' }}">
        <p class="text-xs font-semibold text-rose-600 uppercase tracking-wider">Persediaan Habis</p>
        <p class="mt-1 text-3xl font-black text-rose-600">{{ $rekap['habis'] }}</p>
    </a>
    <a href="{{ route('petugas.p3k.index', ['status' => 'kadaluarsa']) }}" class="card p-5 border-l-4 border-l-amber-500 transition hover:border-slate-300 {{ request('status') === 'kadaluarsa' ? 'ring-2 ring-amber-400' : '' }}">
        <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Mendekati Kadaluarsa (≤30 hr)</p>
        <p class="mt-1 text-3xl font-black text-amber-600">{{ $rekap['kadaluarsa'] }}</p>
    </a>
</div>

{{-- Filter & Pencarian --}}
<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('petugas.p3k.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 items-end">
        <div class="lg:col-span-2">
            <label class="label text-xs">Cari Item P3K / Lokasi</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari perban, betadine, tandu, lokasi..." class="input pl-10 text-xs">
            </div>
        </div>

        <div>
            <label class="label text-xs">Kategori</label>
            <select name="kategori" class="input text-xs">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\DataP3k::KATEGORI as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-1">
                <i data-lucide="filter" class="h-3.5 w-3.5"></i> Filter
            </button>
            @if(request()->hasAny(['q', 'kategori', 'status']))
                <a href="{{ route('petugas.p3k.index') }}" class="btn btn-secondary btn-sm" title="Reset filter">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Item P3K --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50/75 text-xs">
                <tr>
                    <th class="th w-12 text-center">#</th>
                    <th class="th">Nama Perlengkapan P3K</th>
                    <th class="th">Kategori</th>
                    <th class="th">Jumlah & Satuan</th>
                    <th class="th">Status Persediaan</th>
                    <th class="th">Lokasi Simpan</th>
                    <th class="th">Alur Rujukan / Tindakan</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($items as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td text-center font-semibold text-slate-400">
                            {{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}
                        </td>
                        <td class="td font-bold text-slate-800">
                            <div class="flex items-center gap-2">
                                <i data-lucide="briefcase-medical" class="h-4 w-4 text-emerald-600 shrink-0"></i>
                                <span>{{ $item->nama_item }}</span>
                            </div>
                            @if($item->kadaluarsa)
                                <p class="text-[11px] font-normal text-slate-400 mt-0.5">
                                    Expired: {{ $item->kadaluarsa->format('d/m/Y') }}
                                </p>
                            @endif
                        </td>
                        <td class="td whitespace-nowrap text-slate-600">
                            <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                {{ $item->kategori }}
                            </span>
                        </td>
                        <td class="td whitespace-nowrap font-bold {{ $item->jumlah <= 0 ? 'text-rose-600' : 'text-slate-800' }}">
                            {{ $item->jumlah }} {{ $item->satuan }}
                        </td>
                        <td class="td whitespace-nowrap">
                            <x-badge :color="$item->status_color">{{ $item->status_item }}</x-badge>
                        </td>
                        <td class="td text-slate-600">
                            {{ $item->lokasi_simpan ?? 'Ruang UKS' }}
                        </td>
                        <td class="td text-slate-600 max-w-xs">
                            <p class="line-clamp-2">{{ $item->alur_rujukan ?? '-' }}</p>
                        </td>
                        <td class="td text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('petugas.p3k.edit', $item) }}" class="btn btn-secondary btn-sm p-1.5" title="Edit">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                </a>
                                <form action="{{ route('petugas.p3k.destroy', $item) }}" method="POST" data-confirm="Hapus item P3K {{ $item->nama_item }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm p-1.5" title="Hapus">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <x-empty icon="briefcase-medical" title="Belum ada data P3K" message="Tidak ada perlengkapan P3K yang cocok dengan filter pencarian Anda." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($items->hasPages())
        <div class="border-t border-slate-100 p-4">
            {{ $items->links('components.pagination') }}
        </div>
    @endif
</div>
@endsection
