@extends('layouts.app')

@section('title', 'Detail Cek Kesehatan')

@section('content')
<x-page-header title="Detail Hasil Cek Kesehatan" subtitle="Informasi lengkap hasil pemeriksaan antropometri &amp; rekomendasi petugas UKS.">
    <div class="flex flex-wrap items-center gap-2">
        @if($cekKesehatan->isSelesai())
            <a href="{{ route('siswa.cek-kesehatan.cetak.pdf', $cekKesehatan) }}" class="btn btn-primary">
                <i data-lucide="printer" class="h-4 w-4"></i> Cetak Surat (PDF)
            </a>
            <a href="{{ route('siswa.cek-kesehatan.cetak.excel', $cekKesehatan) }}" class="btn btn-secondary">
                <i data-lucide="file-spreadsheet" class="h-4 w-4 text-emerald-600"></i> Download Excel
            </a>
        @endif
        <a href="{{ route('siswa.cek-kesehatan.index') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </div>
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    {{-- Identitas & Status --}}
    <div class="card p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-slate-800 text-sm">Informasi Pemeriksaan</h3>
            <x-badge :color="$cekKesehatan->status_color">{{ $cekKesehatan->status }}</x-badge>
        </div>

        <dl class="space-y-3 text-xs">
            <div>
                <dt class="text-slate-400">Nama Siswa</dt>
                <dd class="font-semibold text-slate-800">{{ $cekKesehatan->user->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-400">NIS / Rombel / Rayon</dt>
                <dd class="font-medium text-slate-700">
                    {{ $cekKesehatan->user?->siswa?->nis ?? '-' }} /
                    {{ $cekKesehatan->user?->siswa?->rombel ?? '-' }} /
                    {{ $cekKesehatan->user?->siswa?->rayon ?? '-' }}
                </dd>
            </div>
            <div>
                <dt class="text-slate-400">Tanggal Periksa</dt>
                <dd class="font-medium text-slate-700">{{ ($cekKesehatan->tanggal_periksa ?? $cekKesehatan->created_at)->translatedFormat('d F Y, H:i') }} WIB</dd>
            </div>
            <div>
                <dt class="text-slate-400">Keperluan</dt>
                <dd class="font-medium text-slate-700">{{ $cekKesehatan->keperluan ?? 'Cek Kesehatan Berkala' }}</dd>
            </div>
            <div>
                <dt class="text-slate-400">Petugas Pemeriksa</dt>
                <dd class="font-medium text-slate-700">{{ $cekKesehatan->petugas->name ?? 'Belum ditentukan' }}</dd>
            </div>
        </dl>
    </div>

    {{-- Hasil Antropometri & Kesimpulan --}}
    <div class="lg:col-span-2 card p-6 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-sm">Hasil Pengukuran Antropometri &amp; IMT</h3>
            @if($cekKesehatan->status_kesehatan)
                <x-badge :color="$cekKesehatan->status_kesehatan_color">{{ $cekKesehatan->status_kesehatan }}</x-badge>
            @endif
        </div>

        @if($cekKesehatan->isSelesai())
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <p class="text-xs text-slate-500">Tinggi Badan</p>
                    <p class="mt-1 text-xl font-black text-slate-800">{{ number_format($cekKesehatan->tinggi_badan, 1) }} <span class="text-xs font-semibold text-slate-500">cm</span></p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <p class="text-xs text-slate-500">Berat Badan</p>
                    <p class="mt-1 text-xl font-black text-slate-800">{{ number_format($cekKesehatan->berat_badan, 1) }} <span class="text-xs font-semibold text-slate-500">kg</span></p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4">
                    <p class="text-xs text-emerald-700">IMT &amp; Kategori Gizi</p>
                    <p class="mt-1 text-xl font-black text-emerald-800">{{ number_format($cekKesehatan->imt, 2) }}</p>
                    <p class="text-xs font-semibold text-emerald-700">{{ $cekKesehatan->kategori_gizi }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <p class="text-xs text-slate-500">Lingkar Perut</p>
                    <p class="mt-1 text-lg font-bold text-slate-800">
                        {{ $cekKesehatan->lingkar_perut !== null ? number_format($cekKesehatan->lingkar_perut, 1).' cm' : '-' }}
                    </p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <p class="text-xs text-slate-500">Lingkar Lengan (LILA)</p>
                    <p class="mt-1 text-lg font-bold text-slate-800">
                        {{ $cekKesehatan->lingkar_lengan !== null ? number_format($cekKesehatan->lingkar_lengan, 1).' cm' : '-' }}
                    </p>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-bold text-slate-700 mb-1">Catatan &amp; Rekomendasi Petugas</p>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $cekKesehatan->catatan_petugas ?: 'Tidak ada catatan tambahan.' }}</p>
            </div>
        @else
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-6 text-center">
                <i data-lucide="clock" class="mx-auto h-8 w-8 text-amber-500 mb-2"></i>
                <h4 class="font-bold text-amber-900 text-sm">Menunggu Pemeriksaan Petugas UKS / PMR Piket</h4>
                <p class="mt-1 text-xs text-amber-700">Silakan menuju ruang UKS. Setelah hasil pemeriksaan diinput, Anda dapat mencetak surat hasil pemeriksaan dalam format PDF atau Excel.</p>
            </div>
        @endif
    </div>
</div>
@endsection
