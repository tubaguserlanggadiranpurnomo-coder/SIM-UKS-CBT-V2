@extends('layouts.app')

@section('title', 'Agenda Kegiatan UKS')

@section('content')
<x-page-header title="Agenda Kegiatan UKS" subtitle="Daftar kegiatan kesehatan, donor darah, dan pemeriksaan kesehatan berkala SMK Wikrama Bogor.">
</x-page-header>

{{-- Filter Waktu --}}
<div class="mb-6 flex items-center gap-2">
    <a href="{{ route('siswa.agenda.index', ['waktu' => 'mendatang']) }}"
       class="rounded-lg px-4 py-2 text-xs font-bold transition {{ request('waktu') !== 'selesai' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
        Akan Datang
    </a>
    <a href="{{ route('siswa.agenda.index', ['waktu' => 'selesai']) }}"
       class="rounded-lg px-4 py-2 text-xs font-bold transition {{ request('waktu') === 'selesai' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
        Riwayat Selesai
    </a>
</div>

{{-- Grid Agenda --}}
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-6">
    @forelse($agenda as $ag)
        @php
            $kehadiranStatus = $saya->get($ag->id);
            $sudahIkut = $kehadiranStatus !== null;
        @endphp
        <div class="card p-6 flex flex-col justify-between hover:border-emerald-300 transition">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 text-xs">
                    <span class="inline-flex items-center gap-1 font-bold {{ $ag->is_upcoming ? 'text-emerald-700' : 'text-slate-400' }}">
                        <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                        {{ $ag->tanggal->translatedFormat('d F Y') }}
                    </span>
                    @if($sudahIkut)
                        <span class="rounded-full bg-emerald-100 text-emerald-800 px-2.5 py-0.5 text-[10px] font-bold">
                            {{ $kehadiranStatus }}
                        </span>
                    @else
                        <span class="rounded-full px-2.5 py-0.5 font-bold text-[10px] {{ $ag->is_upcoming ? 'bg-slate-100 text-slate-600' : 'bg-slate-100 text-slate-400' }}">
                            {{ $ag->is_upcoming ? 'Terbuka' : 'Selesai' }}
                        </span>
                    @endif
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
                <span class="text-xs text-slate-400">{{ $ag->peserta_count }} Peserta Terdaftar</span>

                @if($ag->is_upcoming)
                    @if(!$sudahIkut)
                        <form action="{{ route('siswa.agenda.ikut', $ag) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm text-xs py-1.5 px-3">
                                <i data-lucide="user-plus" class="h-3.5 w-3.5"></i> Ikut Serta
                            </button>
                        </form>
                    @else
                        <form action="{{ route('siswa.agenda.batal', $ag) }}" method="POST" data-confirm="Batalkan pendaftaran agenda ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm text-xs py-1.5 px-3">
                                <i data-lucide="x" class="h-3.5 w-3.5"></i> Batal Ikut
                            </button>
                        </form>
                    @endif
                @else
                    <span class="text-xs text-slate-400 italic">Kegiatan berakhir</span>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-3">
            <div class="card p-12">
                <x-empty icon="calendar-x" title="Tidak ada agenda" message="Belum ada agenda kegiatan UKS pada kategori ini." />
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
