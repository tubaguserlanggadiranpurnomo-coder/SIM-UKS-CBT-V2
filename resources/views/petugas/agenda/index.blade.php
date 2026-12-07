@extends('layouts.app')

@section('title', 'Agenda Kegiatan UKS')

@section('content')
<x-page-header title="Agenda Kegiatan UKS" subtitle="Kelola jadwal kegiatan kesehatan, donor darah, penyuluhan, pemeriksaan berkala, dan partisipasi peserta.">
    <a href="{{ route('petugas.agenda.create') }}" class="btn btn-primary">
        <i data-lucide="plus-circle" class="h-4 w-4"></i> Buat Agenda Baru
    </a>
</x-page-header>

{{-- Tabs Waktu --}}
<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div class="flex items-center gap-2">
        <a href="{{ route('petugas.agenda.index', ['waktu' => 'mendatang', 'q' => request('q')]) }}"
           class="rounded-lg px-4 py-2 text-xs font-bold transition {{ $waktu === 'mendatang' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Akan Datang
        </a>
        <a href="{{ route('petugas.agenda.index', ['waktu' => 'selesai', 'q' => request('q')]) }}"
           class="rounded-lg px-4 py-2 text-xs font-bold transition {{ $waktu === 'selesai' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Sudah Selesai
        </a>
        <a href="{{ route('petugas.agenda.index', ['waktu' => 'semua', 'q' => request('q')]) }}"
           class="rounded-lg px-4 py-2 text-xs font-bold transition {{ $waktu === 'semua' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Semua Agenda
        </a>
    </div>

    <form method="GET" action="{{ route('petugas.agenda.index') }}" class="flex items-center gap-2">
        <input type="hidden" name="waktu" value="{{ $waktu }}">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama agenda / lokasi..." class="input pl-9 text-xs py-2 w-64">
        </div>
        <button type="submit" class="btn btn-secondary btn-sm py-2">Cari</button>
    </form>
</div>

{{-- Grid Kartu Agenda --}}
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-6">
    @forelse($agenda as $ag)
        <div class="card p-6 flex flex-col justify-between hover:border-emerald-300 transition">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 text-xs">
                    <span class="inline-flex items-center gap-1 font-bold {{ $ag->is_upcoming ? 'text-emerald-700' : 'text-slate-400' }}">
                        <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                        {{ $ag->tanggal->translatedFormat('d F Y') }}
                    </span>
                    <span class="rounded-full px-2.5 py-0.5 font-bold text-[10px] {{ $ag->is_upcoming ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                        {{ $ag->is_upcoming ? 'Mendatang' : 'Selesai' }}
                    </span>
                </div>

                <h3 class="mt-3 text-base font-bold text-slate-800 line-clamp-2">{{ $ag->nama_agenda }}</h3>
                <p class="mt-1 text-xs text-slate-500 flex items-center gap-1">
                    <i data-lucide="map-pin" class="h-3.5 w-3.5 text-slate-400 shrink-0"></i>
                    <span>{{ $ag->lokasi }}</span>
                </p>

                @if($ag->keterangan)
                    <p class="mt-3 text-xs text-slate-600 line-clamp-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                        {{ $ag->keterangan }}
                    </p>
                @endif
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                <div class="text-xs">
                    <span class="font-bold text-slate-700">{{ $ag->peserta_count }} Peserta</span>
                    @if($ag->hadir_count > 0)
                        <span class="text-emerald-600 font-semibold">({{ $ag->hadir_count }} hadir)</span>
                    @endif
                </div>

                <div class="flex items-center gap-1">
                    <a href="{{ route('petugas.agenda.show', $ag) }}" class="btn btn-primary btn-sm text-xs py-1 px-2.5">
                        <i data-lucide="users" class="h-3.5 w-3.5"></i> Kelola
                    </a>
                    <a href="{{ route('petugas.agenda.edit', $ag) }}" class="btn btn-secondary btn-sm p-1.5" title="Edit Agenda">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    <form action="{{ route('petugas.agenda.destroy', $ag) }}" method="POST" data-confirm="Hapus agenda {{ $ag->nama_agenda }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm p-1.5" title="Hapus Agenda">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-3">
            <div class="card p-12">
                <x-empty icon="calendar-x" title="Tidak ada agenda" message="Belum ada agenda kegiatan UKS yang terdaftar untuk periode ini." />
            </div>
        </div>
    @endforelse
</div>

@if($agenda->hasPages())
    <div class="card p-4">
        {{ $agenda->links('components.pagination') }}
    </div>
@endif
@endsection
