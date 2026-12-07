@extends('layouts.app')

@section('title', 'Jadwal Jaga PMR')

@section('content')
<x-page-header title="Jadwal Jaga PMR" subtitle="Pengaturan giliran jaga siswa PMR di ruang UKS selama jam sekolah.">
    <button @click="$dispatch('open-jadwal-modal')" class="btn btn-primary">
        <i data-lucide="plus-circle" class="h-4 w-4"></i> Tambah Jadwal Jaga
    </button>
</x-page-header>

{{-- Tampilan Grid Hari --}}
<div class="grid grid-cols-1 gap-6 lg:grid-cols-5" x-data="{ modalOpen: false }" @open-jadwal-modal.window="modalOpen = true">
    @foreach(\App\Models\JadwalJaga::HARI as $hari)
        @php
            $listHari = $jadwal->get($hari, collect());
        @endphp
        <div class="card overflow-hidden flex flex-col">
            <div class="bg-emerald-600 p-3.5 text-white flex items-center justify-between">
                <span class="font-extrabold text-sm tracking-wide">{{ $hari }}</span>
                <span class="rounded-full bg-white/20 px-2 py-0.5 text-[11px] font-bold">
                    {{ $listHari->count() }} Petugas
                </span>
            </div>

            <div class="p-3 space-y-3 flex-1 overflow-y-auto max-h-[500px]">
                @forelse($listHari as $item)
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3 hover:border-emerald-300 hover:bg-white transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="rounded-md bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800">
                                    {{ $item->jam_jaga }}
                                </span>
                                <form action="{{ route('petugas.jadwal.destroy', $item->id) }}" method="POST" data-confirm="Hapus {{ $item->name }} dari jadwal jaga {{ $hari }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-rose-600 transition" title="Hapus jadwal">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    </button>
                                </form>
                            </div>
                            <p class="font-bold text-xs text-slate-800 line-clamp-1">{{ $item->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $item->rombel }} · {{ $item->jabatan }}</p>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-xs text-slate-400">
                        <i data-lucide="calendar-x" class="mx-auto h-6 w-6 text-slate-300 mb-1"></i>
                        Belum ada jadwal
                    </div>
                @endforelse
            </div>
        </div>
    @endforeach

    {{-- Modal Tambah Jadwal Jaga --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.outside="modalOpen = false" class="card w-full max-w-md p-6 bg-white">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="calendar-plus" class="h-5 w-5 text-emerald-600"></i>
                    Tambah Jadwal Jaga PMR
                </h3>
                <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>

            <form method="POST" action="{{ route('petugas.jadwal.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="anggota_pmr_id" class="label text-xs">Pilih Anggota PMR <span class="text-rose-500">*</span></label>
                    <select name="anggota_pmr_id" id="anggota_pmr_id" class="input text-xs" required>
                        <option value="">-- Pilih Anggota PMR --</option>
                        @foreach($anggota as $ag)
                            <option value="{{ $ag->id }}">
                                {{ $ag->siswa->user->name ?? 'User' }} ({{ $ag->siswa->rombel }} - {{ $ag->jabatan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="hari" class="label text-xs">Hari <span class="text-rose-500">*</span></label>
                        <select name="hari" id="hari" class="input text-xs" required>
                            @foreach(\App\Models\JadwalJaga::HARI as $h)
                                <option value="{{ $h }}">{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="jam_jaga" class="label text-xs">Jam Jaga <span class="text-rose-500">*</span></label>
                        <select name="jam_jaga" id="jam_jaga" class="input text-xs" required>
                            @foreach(\App\Models\JadwalJaga::JAM as $j)
                                <option value="{{ $j }}">{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" @click="modalOpen = false" class="btn btn-secondary text-xs">Batal</button>
                    <button type="submit" class="btn btn-primary text-xs">
                        <i data-lucide="check" class="h-4 w-4"></i> Tambahkan ke Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
