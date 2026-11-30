@extends('layouts.app')

@section('title', 'Palang Merah Remaja (PMR)')

@section('content')
<x-page-header title="Palang Merah Remaja (PMR)" subtitle="Organisasi relawan kesehatan sekolah SMK Wikrama Bogor.">
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
    {{-- Status Keanggotaan Siswa --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="card p-6">
            <h3 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                <i data-lucide="heart" class="h-4 w-4 text-rose-500"></i>
                Status Keanggotaan Anda
            </h3>

            @if($siswa?->anggotaPmr)
            @php $pmr = $siswa->anggotaPmr; @endphp
            <div class="rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 p-5 text-white shadow-lg shadow-emerald-700/20">
                <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider">
                    Anggota Resmi
                </span>
                <h4 class="mt-2 text-lg font-black">{{ $siswa->user->name ?? '' }}</h4>
                <p class="text-xs text-emerald-100">{{ $siswa->rombel }} · {{ $siswa->rayon }}</p>

                <div class="mt-4 pt-3 border-t border-white/20 flex justify-between text-xs">
                    <div>
                        <span class="text-emerald-200">Jabatan:</span>
                        <p class="font-bold text-sm">{{ $pmr->jabatan }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-emerald-200">Angkatan:</span>
                        <p class="font-bold text-sm">{{ $pmr->angkatan }}</p>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-white/20">
                    @if(auth()->user()->isPiketHariIni())
                    <form action="{{ route('switch-mode') }}" method="POST">
                        @csrf
                        <input type="hidden" name="mode" value="petugas">
                        <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-emerald-800 shadow hover:bg-emerald-50 transition cursor-pointer">
                            <i data-lucide="stethoscope" class="h-4 w-4 text-emerald-600"></i>
                            Beralih ke Dashboard Petugas UKS
                        </button>
                    </form>
                    @else
                    <button type="button" disabled class="w-full flex items-center justify-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-xs font-semibold text-white/80 cursor-not-allowed">
                        <i data-lucide="lock" class="h-4 w-4"></i>
                        Mode Petugas (Di Luar Jadwal Piket)
                    </button>
                    <p class="mt-2 text-center text-[11px] text-emerald-100/80">
                        Hanya dapat diakses pada hari & jam jadwal jaga Anda.
                    </p>
                    @endif
                </div>
            </div>

            @if($pmr->jadwalJaga->isNotEmpty())
            <div class="mt-4 rounded-xl bg-slate-50 p-4 border border-slate-100 text-xs">
                <span class="font-bold text-slate-700">Jadwal Tugas Jaga Anda:</span>
                <ul class="mt-2 space-y-1 text-slate-600">
                    @foreach($pmr->jadwalJaga as $jj)
                    <li class="flex items-center gap-2">
                        <i data-lucide="clock" class="h-3.5 w-3.5 text-emerald-600"></i>
                        <strong>{{ $jj->hari }}</strong> pukul {{ $jj->jam_jaga }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
            @elseif($siswa?->pendaftaranPmr && $siswa->pendaftaranPmr->where('status', 'Menunggu')->isNotEmpty())
            <div class="rounded-2xl border border-amber-300 bg-amber-50 p-5 text-amber-900">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i data-lucide="clock" class="h-4 w-4 text-amber-600"></i>
                    Pendaftaran Sedang Diproses
                </div>
                <p class="mt-2 text-xs text-amber-700">
                    Formulir pendaftaran Anda sudah diterima oleh pembina PMR dan sedang dalam proses verifikasi.
                </p>
            </div>
            @else
            <div class="rounded-2xl bg-slate-50 p-5 border border-slate-200/80">
                <p class="text-xs text-slate-600 mb-4">
                    Isi formulir di bawah ini untuk mengajukan pendaftaran sebagai calon anggota PMR SMK Wikrama Bogor.
                </p>

                <form method="POST" action="{{ route('siswa.pmr.daftar') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="alasan" class="label text-xs">Alasan Mendaftar PMR <span class="text-rose-500">*</span></label>
                        <textarea name="alasan" id="alasan" rows="3" class="input text-xs" placeholder="Tuliskan motivasi Anda (minimal 10 karakter)..." required>{{ old('alasan') }}</textarea>
                        @error('alasan')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-full text-xs py-2.5">
                        <i data-lucide="send" class="h-3.5 w-3.5"></i> Kirim Formulir Pendaftaran
                    </button>
                </form>
            </div>
            @endif
        </div>

        {{-- Jadwal Jaga Petugas PMR Sekolah --}}
        <div class="lg:col-span-2">
            <div class="card p-6">
                <h3 class="text-sm font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i data-lucide="calendar-clock" class="h-4 w-4 text-emerald-600"></i>
                    Jadwal Jaga Anggota PMR di UKS
                </h3>
                <p class="text-xs text-slate-400 mb-6">Daftar giliran tugas anggota PMR setiap hari sekolah.</p>

                <div class="space-y-4">
                    @foreach(\App\Models\JadwalJaga::HARI as $hari)
                    @php $listJaga = $jadwalSemua->get($hari, collect()); @endphp
                    <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-200/60 mb-3">
                            <span class="font-bold text-xs text-emerald-800 uppercase tracking-wider">{{ $hari }}</span>
                            <span class="text-[11px] text-slate-400">{{ $listJaga->count() }} Petugas</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            @forelse($listJaga as $item)
                            <div class="flex items-center justify-between bg-white p-2.5 rounded-lg border border-slate-100 shadow-2xs">
                                <div>
                                    <p class="font-bold text-slate-800">{{ $item->anggotaPmr->siswa->user->name ?? '-' }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $item->anggotaPmr->siswa->rombel ?? '' }} · {{ $item->anggotaPmr->jabatan }}</p>
                                </div>
                                <span class="rounded bg-emerald-50 px-2 py-0.5 font-bold text-[10px] text-emerald-700">
                                    {{ $item->jam_jaga }}
                                </span>
                            </div>
                            @empty
                            <p class="col-span-2 text-slate-400 italic text-[11px] py-1">Tidak ada jadwal jaga hari ini.</p>
                            @endforelse
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endsection