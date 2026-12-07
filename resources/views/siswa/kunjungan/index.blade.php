@extends('layouts.app')

@section('title', 'Riwayat Kunjungan')

@section('content')
<x-page-header title="Kunjungan UKS Saya" subtitle="Ajukan izin periksa ke ruang UKS dan pantau riwayat rekam medis Anda.">
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
    {{-- Form Pengajuan Cepat --}}
    <div class="lg:col-span-1">
        <div class="card p-6 sticky top-20">
            <h3 class="text-base font-bold text-slate-800 mb-2 flex items-center gap-2">
                <i data-lucide="send" class="h-4 w-4 text-emerald-600"></i>
                Ajukan Kunjungan Baru
            </h3>
            <p class="text-xs text-slate-500 mb-4">Jika merasa kurang sehat saat jam KBM, isi form ini lalu segera menuju ruang UKS.</p>

            <form method="POST" action="{{ route('siswa.kunjungan.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="label text-xs">Pilihan Keluhan Cepat</label>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        @foreach(config('uks.keluhan_cepat', []) as $qc)
                            <label class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50/50 p-2 text-slate-700 cursor-pointer hover:bg-slate-100 transition">
                                <input type="checkbox" name="keluhan_cepat[]" value="{{ $qc }}" class="rounded text-emerald-600 focus:ring-emerald-500">
                                <span class="truncate">{{ $qc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="keluhan" class="label text-xs">Detail Keluhan Tambahan <span class="text-rose-500">*</span></label>
                    <textarea name="keluhan" id="keluhan" rows="3" class="input text-xs" placeholder="Ceritakan apa yang dirasakan..." required>{{ old('keluhan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-full text-xs py-2.5">
                    <i data-lucide="arrow-right" class="h-4 w-4"></i> Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar Riwayat Kunjungan --}}
    <div class="lg:col-span-2">
        <div class="card overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h4 class="font-bold text-sm text-slate-800">Daftar Riwayat Kunjungan</h4>
                <div class="flex items-center gap-2">
                    <a href="{{ route('siswa.kunjungan.index') }}" class="text-xs font-semibold px-2 py-1 rounded {{ !request('status') ? 'bg-emerald-100 text-emerald-800' : 'text-slate-500' }}">Semua</a>
                    <a href="{{ route('siswa.kunjungan.index', ['status' => 'Menunggu Validasi']) }}" class="text-xs font-semibold px-2 py-1 rounded {{ request('status') === 'Menunggu Validasi' ? 'bg-amber-100 text-amber-800' : 'text-slate-500' }}">Menunggu</a>
                    <a href="{{ route('siswa.kunjungan.index', ['status' => 'Selesai']) }}" class="text-xs font-semibold px-2 py-1 rounded {{ request('status') === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : 'text-slate-500' }}">Selesai</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/75 border-b border-slate-200">
                        <tr>
                            <th class="th">Waktu</th>
                            <th class="th">Keluhan</th>
                            <th class="th">Diagnosa & Terapi</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($kunjungan as $k)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="td whitespace-nowrap text-xs">
                                    <p class="font-semibold text-slate-800">{{ ($k->date ?? $k->created_at)->translatedFormat('d M Y') }}</p>
                                    <p class="text-slate-400">{{ ($k->date ?? $k->created_at)->format('H:i') }} WIB</p>
                                </td>
                                <td class="td text-xs">
                                    <p class="font-medium text-slate-800 line-clamp-2">{{ $k->keluhan }}</p>
                                </td>
                                <td class="td text-xs">
                                    @if($k->diagnosa)
                                        <p class="font-medium text-slate-700">{{ $k->diagnosa }}</p>
                                    @endif
                                    @if($k->obat->isNotEmpty())
                                        <p class="mt-0.5 text-slate-500">
                                            Obat: {{ $k->obat->pluck('nama_obat')->join(', ') }}
                                        </p>
                                    @elseif(!$k->diagnosa)
                                        <span class="text-slate-400 italic">Belum diperiksa</span>
                                    @endif
                                </td>
                                <td class="td whitespace-nowrap">
                                    <x-badge :color="$k->status_color">{{ $k->status }}</x-badge>
                                </td>
                                <td class="td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('siswa.kunjungan.show', $k) }}" class="btn btn-secondary btn-sm p-1.5" title="Detail">
                                            <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                        </a>
                                        @if($k->status === 'Menunggu Validasi')
                                            <form action="{{ route('siswa.kunjungan.batal', $k) }}" method="POST" data-confirm="Batalkan pengajuan kunjungan ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm p-1.5" title="Batalkan Pengajuan">
                                                    <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <x-empty icon="clipboard-list" title="Belum ada riwayat" message="Anda belum pernah melakukan kunjungan ke UKS." />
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
    </div>
</div>
@endsection
