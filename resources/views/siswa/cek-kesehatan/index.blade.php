@extends('layouts.app')

@section('title', 'Cek Kesehatan')

@section('content')
<x-page-header title="Cek Kesehatan Saya" subtitle="Ajukan pemeriksaan kesehatan berkala dan cetak surat hasil pemeriksaan dari Petugas UKS / PMR Piket.">
    <a href="{{ route('siswa.cek-kesehatan.export.excel', request()->only('status')) }}" class="btn btn-secondary">
        <i data-lucide="file-spreadsheet" class="h-4 w-4 text-emerald-600"></i> Export Excel Riwayat
    </a>
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
    {{-- Form Pengajuan Cek Kesehatan --}}
    <div class="lg:col-span-1">
        <div class="card p-6 sticky top-20">
            <h3 class="text-base font-bold text-slate-800 mb-2 flex items-center gap-2">
                <i data-lucide="heart-handshake" class="h-4 w-4 text-emerald-600"></i>
                Ajukan Cek Kesehatan
            </h3>
            <p class="text-xs text-slate-500 mb-4">Ajukan pemeriksaan antropometri &amp; status gizi, lalu menuju ruang UKS untuk diperiksa oleh Petugas UKS / PMR Piket.</p>

            <form method="POST" action="{{ route('siswa.cek-kesehatan.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="keperluan" class="label text-xs">Keperluan / Keterangan</label>
                    <input type="text" name="keperluan" id="keperluan" value="{{ old('keperluan') }}"
                           class="input text-xs" placeholder="Contoh: Cek Kesehatan Berkala / Syarat Lomba">
                    <p class="mt-1 text-[11px] text-slate-400">Opsional. Kosongkan jika untuk cek kesehatan berkala.</p>
                </div>

                <button type="submit" class="btn btn-primary w-full text-xs py-2.5">
                    <i data-lucide="send" class="h-4 w-4"></i> Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar Riwayat Cek Kesehatan --}}
    <div class="lg:col-span-2">
        <div class="card overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <h4 class="font-bold text-sm text-slate-800">Riwayat Cek Kesehatan</h4>
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('siswa.cek-kesehatan.index') }}"
                       class="text-xs font-semibold px-2.5 py-1 rounded {{ !request('status') ? 'bg-emerald-100 text-emerald-800' : 'text-slate-500 hover:bg-slate-100' }}">Semua</a>
                    <a href="{{ route('siswa.cek-kesehatan.index', ['status' => \App\Models\CekKesehatan::STATUS_MENUNGGU]) }}"
                       class="text-xs font-semibold px-2.5 py-1 rounded {{ request('status') === \App\Models\CekKesehatan::STATUS_MENUNGGU ? 'bg-amber-100 text-amber-800' : 'text-slate-500 hover:bg-slate-100' }}">Menunggu</a>
                    <a href="{{ route('siswa.cek-kesehatan.index', ['status' => \App\Models\CekKesehatan::STATUS_SELESAI]) }}"
                       class="text-xs font-semibold px-2.5 py-1 rounded {{ request('status') === \App\Models\CekKesehatan::STATUS_SELESAI ? 'bg-emerald-100 text-emerald-800' : 'text-slate-500 hover:bg-slate-100' }}">Selesai</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/75 border-b border-slate-200">
                        <tr>
                            <th class="th">Tanggal</th>
                            <th class="th">Keperluan</th>
                            <th class="th">TB / BB / IMT</th>
                            <th class="th">Status Kesehatan</th>
                            <th class="th">Status</th>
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
                                    <p class="font-medium text-slate-800">{{ $c->keperluan ?? 'Cek Kesehatan Berkala' }}</p>
                                    @if($c->petugas)
                                        <p class="text-[11px] text-slate-400">Pemeriksa: {{ $c->petugas->name }}</p>
                                    @endif
                                </td>
                                <td class="td text-xs whitespace-nowrap">
                                    @if($c->isSelesai())
                                        <p class="font-semibold text-slate-800">
                                            {{ number_format($c->tinggi_badan, 1) }} cm / {{ number_format($c->berat_badan, 1) }} kg
                                        </p>
                                        <p class="text-[11px] text-slate-500">IMT: {{ number_format($c->imt, 2) }} ({{ $c->kategori_gizi }})</p>
                                    @else
                                        <span class="text-slate-400 italic">Menunggu pemeriksaan</span>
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
                                        <a href="{{ route('siswa.cek-kesehatan.show', $c) }}" class="btn btn-secondary btn-sm" title="Detail">
                                            <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                        </a>
                                        @if($c->isSelesai())
                                            <a href="{{ route('siswa.cek-kesehatan.cetak.pdf', $c) }}" class="btn btn-secondary btn-sm text-rose-600" title="Cetak Surat PDF">
                                                <i data-lucide="file-text" class="h-3.5 w-3.5"></i> PDF
                                            </a>
                                            <a href="{{ route('siswa.cek-kesehatan.cetak.excel', $c) }}" class="btn btn-secondary btn-sm text-emerald-600" title="Download Excel">
                                                <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5"></i> Excel
                                            </a>
                                        @else
                                            <form method="POST" action="{{ route('siswa.cek-kesehatan.batal', $c) }}"
                                                  data-confirm="Batalkan pengajuan cek kesehatan ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-secondary btn-sm text-rose-600" title="Batalkan">
                                                    <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6">
                                    <x-empty title="Belum ada data cek kesehatan" message="Ajukan cek kesehatan melalui form di samping atau datang langsung ke ruang UKS." />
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
    </div>
</div>
@endsection
