@extends('layouts.app')

@section('title', 'Transaksi Stok Obat')

@section('content')
<x-page-header title="Transaksi Stok Obat" subtitle="Catat mutasi persediaan obat masuk (pengadaan/donasi) dan keluar secara manual.">
    <button @click="$dispatch('open-transaksi-modal')" class="btn btn-primary">
        <i data-lucide="plus-circle" class="h-4 w-4"></i> Catat Transaksi Stok
    </button>
</x-page-header>

{{-- Kartu Ringkasan Mutasi --}}
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-2">
    <div class="card p-5 border-l-4 border-l-emerald-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Stok Masuk</p>
                <p class="mt-1 text-3xl font-black text-emerald-600">+{{ number_format($total['masuk']) }} <span class="text-sm font-semibold text-slate-500">unit</span></p>
            </div>
            <div class="grid h-11 w-11 place-items-center rounded-lg bg-emerald-100 text-emerald-700">
                <i data-lucide="arrow-down-left" class="h-5 w-5"></i>
            </div>
        </div>
    </div>

    <div class="card p-5 border-l-4 border-l-rose-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Stok Keluar</p>
                <p class="mt-1 text-3xl font-black text-rose-600">-{{ number_format($total['keluar']) }} <span class="text-sm font-semibold text-slate-500">unit</span></p>
            </div>
            <div class="grid h-11 w-11 place-items-center rounded-lg bg-rose-100 text-rose-700">
                <i data-lucide="arrow-up-right" class="h-5 w-5"></i>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('petugas.transaksi.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5 items-end">
        <div>
            <label class="label text-xs">Jenis Transaksi</label>
            <select name="jenis" class="input text-xs">
                <option value="">Semua Jenis</option>
                <option value="masuk" {{ request('jenis') === 'masuk' ? 'selected' : '' }}>Masuk (Pengadaan)</option>
                <option value="keluar" {{ request('jenis') === 'keluar' ? 'selected' : '' }}>Keluar (Penggunaan)</option>
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="label text-xs">Obat</label>
            <select name="obat_id" class="input text-xs">
                <option value="">Semua Obat</option>
                @foreach($obat as $o)
                    <option value="{{ $o->id }}" {{ request('obat_id') == $o->id ? 'selected' : '' }}>
                        {{ $o->nama_obat }} (Sisa Stok: {{ $o->stok }} {{ $o->satuan }})
                    </option>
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
            @if(request()->hasAny(['jenis', 'obat_id', 'dari', 'sampai']))
                <a href="{{ route('petugas.transaksi.index') }}" class="btn btn-secondary btn-sm" title="Reset filter">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Data Transaksi Stok --}}
<div class="card overflow-hidden" x-data="{ modalOpen: false }" @open-transaksi-modal.window="modalOpen = true">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50/75">
                <tr>
                    <th class="th w-12 text-center">#</th>
                    <th class="th">Tanggal</th>
                    <th class="th">Nama Obat</th>
                    <th class="th">Jenis Transaksi</th>
                    <th class="th text-right">Jumlah</th>
                    <th class="th">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($transaksi as $t)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td text-center font-semibold text-slate-400">
                            {{ $loop->iteration + ($transaksi->currentPage() - 1) * $transaksi->perPage() }}
                        </td>
                        <td class="td whitespace-nowrap font-medium text-slate-800">
                            {{ $t->tanggal->translatedFormat('d F Y') }}
                        </td>
                        <td class="td font-bold text-slate-800">
                            <div class="flex items-center gap-2">
                                <i data-lucide="pill" class="h-4 w-4 text-emerald-600 shrink-0"></i>
                                {{ $t->obat->nama_obat ?? 'Obat Dihapus' }}
                            </div>
                        </td>
                        <td class="td">
                            @if($t->jenis_transaksi === 'masuk')
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                    <i data-lucide="arrow-down-left" class="h-3 w-3"></i> Masuk
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-bold text-rose-700 ring-1 ring-inset ring-rose-200">
                                    <i data-lucide="arrow-up-right" class="h-3 w-3"></i> Keluar
                                </span>
                            @endif
                        </td>
                        <td class="td text-right font-bold text-sm {{ $t->jenis_transaksi === 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $t->jenis_transaksi === 'masuk' ? '+' : '-' }}{{ $t->jumlah }} {{ $t->obat->satuan ?? '' }}
                        </td>
                        <td class="td text-slate-600">
                            {{ $t->keterangan ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-empty icon="arrow-left-right" title="Belum ada transaksi stok" message="Tidak ada mutasi obat yang cocok dengan kriteria pencarian." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transaksi->hasPages())
        <div class="border-t border-slate-100 p-4">
            {{ $transaksi->links('components.pagination') }}
        </div>
    @endif

    {{-- Modal Tambah Transaksi Stok --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.outside="modalOpen = false" class="card w-full max-w-lg p-6 sm:p-8 bg-white">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="h-5 w-5 text-emerald-600"></i>
                    Catat Transaksi Stok Obat
                </h3>
                <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>

            <form method="POST" action="{{ route('petugas.transaksi.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="obat_id" class="label text-xs">Pilih Obat <span class="text-rose-500">*</span></label>
                    <select name="obat_id" id="obat_id" class="input text-xs" required>
                        <option value="">-- Pilih Obat --</option>
                        @foreach($obat as $o)
                            <option value="{{ $o->id }}">
                                {{ $o->nama_obat }} (Tersedia: {{ $o->stok }} {{ $o->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_transaksi" class="label text-xs">Jenis Transaksi <span class="text-rose-500">*</span></label>
                        <select name="jenis_transaksi" id="jenis_transaksi" class="input text-xs" required>
                            <option value="masuk">Masuk (Pengadaan / Tambah Stok)</option>
                            <option value="keluar">Keluar (Pengurangan / Rusak)</option>
                        </select>
                    </div>

                    <div>
                        <label for="jumlah" class="label text-xs">Jumlah Unit <span class="text-rose-500">*</span></label>
                        <input type="number" name="jumlah" id="jumlah" min="1" value="1" class="input text-xs" required>
                    </div>
                </div>

                <div>
                    <label for="tanggal" class="label text-xs">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ date('Y-m-d') }}" class="input text-xs" required>
                </div>

                <div>
                    <label for="keterangan" class="label text-xs">Keterangan / Catatan</label>
                    <input type="text" name="keterangan" id="keterangan" placeholder="Contoh: Pengadaan Dinkes, Obat Kadaluarsa, dll." class="input text-xs">
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="modalOpen = false" class="btn btn-secondary text-xs">Batal</button>
                    <button type="submit" class="btn btn-primary text-xs">
                        <i data-lucide="check" class="h-4 w-4"></i> Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
