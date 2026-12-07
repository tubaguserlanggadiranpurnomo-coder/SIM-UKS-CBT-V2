@extends('layouts.app')

@section('title', 'Detail Siswa - ' . ($siswa->user->name ?? 'Siswa'))

@section('content')
<x-page-header :title="'Detail Siswa: ' . ($siswa->user->name ?? 'Siswa')" subtitle="Informasi rekam medis, status PMR, dan riwayat kunjungan ke UKS.">
    <div class="flex items-center gap-2">
        <a href="{{ route('petugas.siswa.index') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
        <a href="{{ route('petugas.siswa.edit', $siswa) }}" class="btn btn-primary">
            <i data-lucide="pencil" class="h-4 w-4"></i> Edit Data
        </a>
    </div>
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    {{-- Biodata Siswa --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="card p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="grid h-12 w-12 place-items-center rounded-lg bg-emerald-100 font-bold text-base text-emerald-800">
                    {{ substr($siswa->user->name ?? 'S', 0, 2) }}
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">{{ $siswa->user->name ?? '-' }}</h3>
                    <p class="text-xs text-slate-400">{{ $siswa->user->email ?? '-' }}</p>
                </div>
            </div>

            <dl class="mt-4 space-y-3 text-xs">
                <div class="flex justify-between">
                    <dt class="text-slate-400 font-medium">NIS</dt>
                    <dd class="font-bold text-slate-800">{{ $siswa->nis }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400 font-medium">Rombel</dt>
                    <dd class="font-bold text-slate-800">{{ $siswa->rombel }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400 font-medium">Rayon</dt>
                    <dd class="font-bold text-slate-800">{{ $siswa->rayon }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400 font-medium">Jenis Kelamin</dt>
                    <dd class="font-bold text-slate-800">{{ $siswa->jenis_kelamin }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400 font-medium">Golongan Darah</dt>
                    <dd class="font-bold text-rose-600">{{ $siswa->golongan_darah ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400 font-medium">Total Kunjungan</dt>
                    <dd class="font-bold text-emerald-700">{{ $siswa->user?->kunjungan->count() ?? 0 }} kali</dd>
                </div>
            </dl>
        </div>

        {{-- Status PMR --}}
        <div class="card p-5">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Keanggotaan PMR</h4>
            @if($siswa->anggotaPmr)
                <div class="rounded-xl bg-emerald-50 p-3 border border-emerald-200 text-xs">
                    <p class="font-bold text-emerald-800">{{ $siswa->anggotaPmr->jabatan }}</p>
                    <p class="text-emerald-700 mt-0.5">Angkatan {{ $siswa->anggotaPmr->angkatan }}</p>
                    @if($siswa->anggotaPmr->jadwalJaga->isNotEmpty())
                        <div class="mt-2 pt-2 border-t border-emerald-200/60">
                            <span class="text-[10px] font-bold text-emerald-800 uppercase">Jadwal Jaga:</span>
                            <ul class="mt-1 list-disc list-inside text-emerald-700">
                                @foreach($siswa->anggotaPmr->jadwalJaga as $jj)
                                    <li>{{ $jj->hari }} ({{ $jj->jam_jaga }})</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @else
                <p class="text-xs text-slate-400">Siswa ini bukan anggota PMR.</p>
            @endif
        </div>
    </div>

    {{-- Riwayat Kunjungan & Rekam Medis --}}
    <div class="lg:col-span-2">
        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 p-4">
                <h3 class="text-sm font-bold text-slate-800">Riwayat Rekam Medis & Kunjungan UKS</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="border-b border-slate-200 bg-slate-50/75 text-xs">
                        <tr>
                            <th class="th">Waktu</th>
                            <th class="th">Keluhan</th>
                            <th class="th">Diagnosa & Tindakan</th>
                            <th class="th">Obat Diberikan</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($siswa->user?->kunjungan ?? [] as $k)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="td whitespace-nowrap">
                                    <p class="font-bold text-slate-800">{{ ($k->date ?? $k->created_at)->translatedFormat('d M Y') }}</p>
                                    <p class="text-slate-400">{{ ($k->date ?? $k->created_at)->format('H:i') }} WIB</p>
                                </td>
                                <td class="td text-slate-700">
                                    <p class="line-clamp-2">{{ $k->keluhan }}</p>
                                </td>
                                <td class="td text-slate-600">
                                    @if($k->diagnosa)<p class="font-semibold text-slate-800">{{ $k->diagnosa }}</p>@endif
                                    @if($k->tindakan)<p class="text-slate-500 mt-0.5">{{ $k->tindakan }}</p>@endif
                                    @if(!$k->diagnosa && !$k->tindakan)<span class="text-slate-400 italic">Belum dicatat</span>@endif
                                </td>
                                <td class="td text-slate-600">
                                    @if($k->obat->isNotEmpty())
                                        <p class="text-slate-700 font-medium">{{ $k->obat->pluck('nama_obat')->join(', ') }}</p>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="td whitespace-nowrap">
                                    <x-badge :color="$k->status_color">{{ $k->status }}</x-badge>
                                </td>
                                <td class="td text-right whitespace-nowrap">
                                    <a href="{{ route('petugas.kunjungan.show', $k) }}" class="btn btn-secondary btn-sm p-1.5" title="Detail Rekam Medis">
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <x-empty icon="clipboard-list" title="Belum ada riwayat kunjungan" message="Siswa ini belum pernah tercatat mengunjungi UKS." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
