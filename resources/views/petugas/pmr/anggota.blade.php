@extends('layouts.app')

@section('title', 'Anggota PMR')

@section('content')
<x-page-header title="Daftar Anggota PMR" subtitle="Direktori siswa aktif anggota Palang Merah Remaja (PMR) SMK Wikrama Bogor." />

{{-- Filter Pencarian --}}
<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('petugas.pmr.anggota') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 items-end">
        <div class="lg:col-span-2">
            <label class="label text-xs">Cari Anggota PMR</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama anggota PMR..." class="input pl-10 text-xs">
            </div>
        </div>

        <div>
            <label class="label text-xs">Jabatan</label>
            <select name="jabatan" class="input text-xs">
                <option value="">Semua Jabatan</option>
                @foreach(\App\Models\AnggotaPmr::JABATAN as $jab)
                    <option value="{{ $jab }}" {{ request('jabatan') === $jab ? 'selected' : '' }}>{{ $jab }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-1">
                <i data-lucide="filter" class="h-3.5 w-3.5"></i> Filter
            </button>
            @if(request()->hasAny(['q', 'jabatan', 'angkatan']))
                <a href="{{ route('petugas.pmr.anggota') }}" class="btn btn-secondary btn-sm" title="Reset filter">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Grid Kartu Anggota PMR --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 mb-6" x-data="{ editModal: false, editId: null, editNama: '', editJab: '', editAngk: '' }">
    @forelse($anggota as $a)
        <div class="card p-5 hover:border-emerald-300 transition flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-lg bg-emerald-600 font-bold text-white text-sm">
                            {{ substr($a->siswa->user->name ?? 'P', 0, 2) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm line-clamp-1">{{ $a->siswa->user->name ?? '-' }}</h4>
                            <p class="text-xs text-slate-400">{{ $a->siswa->rombel }} · {{ $a->siswa->rayon }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jabatan:</span>
                        <span class="font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                            {{ $a->jabatan }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Angkatan:</span>
                        <span class="font-bold text-slate-700">{{ $a->angkatan }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jadwal Jaga Aktif:</span>
                        <span class="font-bold text-slate-700">{{ $a->jadwal_jaga_count }} sesi per minggu</span>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button"
                        @click="editId = {{ $a->id }}; editNama = '{{ addslashes($a->siswa->user->name ?? '') }}'; editJab = '{{ $a->jabatan }}'; editAngk = '{{ $a->angkatan }}'; editModal = true"
                        class="btn btn-secondary btn-sm text-xs py-1 px-2.5">
                    <i data-lucide="pencil" class="h-3 w-3"></i> Edit
                </button>
                <form action="{{ route('petugas.pmr.anggota.destroy', $a) }}" method="POST" data-confirm="Keluarkan {{ $a->siswa->user->name ?? 'anggota ini' }} dari kepengurusan PMR?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm text-xs py-1 px-2.5">
                        <i data-lucide="user-minus" class="h-3 w-3"></i> Keluarkan
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-3">
            <div class="card p-8">
                <x-empty icon="users" title="Belum ada anggota PMR" message="Belum ada anggota PMR yang terdaftar atau cocok dengan pencarian Anda." />
            </div>
        </div>
    @endforelse

    {{-- Modal Edit Anggota PMR --}}
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.outside="editModal = false" class="card w-full max-w-md p-6 bg-white">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="user-cog" class="h-5 w-5 text-emerald-600"></i>
                    Ubah Jabatan & Angkatan PMR
                </h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>

            <p class="text-xs text-slate-500 mb-4">
                Mengubah data untuk: <strong class="text-slate-800" x-text="editNama"></strong>
            </p>

            <form :action="'{{ url('petugas/pmr/anggota') }}/' + editId" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_jabatan" class="label text-xs">Jabatan PMR <span class="text-rose-500">*</span></label>
                    <select name="jabatan" id="edit_jabatan" x-model="editJab" class="input text-xs" required>
                        @foreach(\App\Models\AnggotaPmr::JABATAN as $jab)
                            <option value="{{ $jab }}">{{ $jab }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit_angkatan" class="label text-xs">Angkatan PMR <span class="text-rose-500">*</span></label>
                    <input type="text" name="angkatan" id="edit_angkatan" x-model="editAngk" class="input text-xs" required>
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="btn btn-secondary text-xs">Batal</button>
                    <button type="submit" class="btn btn-primary text-xs">
                        <i data-lucide="check" class="h-4 w-4"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($anggota->hasPages())
    <div class="card p-4">
        {{ $anggota->links('components.pagination') }}
    </div>
@endif
@endsection
