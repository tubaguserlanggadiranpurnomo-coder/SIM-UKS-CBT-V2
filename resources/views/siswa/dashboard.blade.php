@extends('layouts.app')

@section('title', 'Beranda Siswa')

@section('content')
<x-page-header :title="'Halo, ' . $user->name . '!'" subtitle="Selamat datang di Portal Layanan UKS SMK Wikrama Bogor.">
    <a href="{{ route('siswa.kunjungan.index') }}" class="btn btn-primary">
        <i data-lucide="plus-circle" class="h-4 w-4"></i> Ajukan Izin UKS
    </a>
</x-page-header>

{{-- Status Kunjungan Aktif / Berlangsung --}}
@if($kunjunganAktif)
<div class="mb-6 rounded-2xl border border-emerald-300 bg-emerald-50/80 p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-white shadow-md shadow-emerald-600/30">
                <i data-lucide="heart-pulse" class="h-5 w-5 animate-pulse"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Kunjungan Aktif Anda</span>
                    <x-badge :color="$kunjunganAktif->status_color">{{ $kunjunganAktif->status }}</x-badge>
                </div>
                <p class="mt-1 text-sm font-semibold text-emerald-950">
                    Keluhan: "{{ $kunjunganAktif->keluhan }}"
                </p>
                <p class="mt-0.5 text-xs text-emerald-700">
                    Diajukan pada {{ ($kunjunganAktif->date ?? $kunjunganAktif->created_at)->translatedFormat('d M Y, H:i') }} WIB
                </p>
            </div>
        </div>
        <a href="{{ route('siswa.kunjungan.show', $kunjunganAktif) }}" class="btn btn-primary btn-sm shrink-0">
            Lihat Detail & Instruksi
        </a>
    </div>
</div>
@endif

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
    {{-- Form Ajukan Kunjungan Cepat --}}
    <div class="lg:col-span-1">
        <div class="card p-6">
            <h3 class="text-base font-bold text-slate-800 mb-1 flex items-center gap-2">
                <i data-lucide="send" class="h-4 w-4 text-emerald-600"></i>
                Pengajuan Izin UKS Mandiri
            </h3>
            <p class="text-xs text-slate-400 mb-4">Jika merasa tidak enak badan selama KBM, sampaikan keluhan Anda di bawah ini.</p>

            <form method="POST" action="{{ route('siswa.kunjungan.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="label text-xs">Pilihan Gejala Umum</label>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        @foreach(['Pusing / Migrain', 'Sakit Perut / Maag', 'Demam Tinggi', 'Luka Fisik', 'Mual / Muntah', 'Sesak Nafas'] as $qc)
                        <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50/50 p-2 text-slate-700 cursor-pointer hover:bg-slate-100 transition">
                            <input type="checkbox" name="keluhan_cepat[]" value="{{ $qc }}" class="rounded text-emerald-600 focus:ring-emerald-500">
                            <span class="truncate text-[11px]">{{ $qc }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="keluhan" class="label text-xs">Detail Keluhan Tambahan <span class="text-rose-500">*</span></label>
                    <textarea name="keluhan" id="keluhan" rows="3" class="input text-xs" placeholder="Contoh: Perut kram dan mual sejak jam istirahat pertama..." required>{{ old('keluhan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-full text-xs py-2.5">
                    <i data-lucide="arrow-right" class="h-4 w-4"></i> Kirim Permohonan Izin
                </button>
            </form>
        </div>

        {{-- Status PMR Siswa --}}
        <div class="card p-5 mt-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="heart" class="h-4 w-4 text-rose-500"></i>
                    <h4 class="text-sm font-bold text-slate-800">Status Palang Merah Remaja</h4>
                </div>
            </div>

            <div class="mt-4">
                @if($user->siswa?->anggotaPmr)
                @php $pmr = $user->siswa->anggotaPmr; @endphp
                <div class="rounded-xl bg-emerald-50 p-3 border border-emerald-200 text-xs">
                    <p class="font-bold text-emerald-800">Anggota PMR Aktif</p>
                    <p class="mt-1 text-emerald-700">Jabatan: <strong>{{ $pmr->jabatan }}</strong> (Angkatan {{ $pmr->angkatan }})</p>
                    @if($pmr->jadwalJaga->isNotEmpty())
                    <p class="mt-2 text-slate-600">Jadwal Jaga:
                        {{ $pmr->jadwalJaga->map(fn($j) => "{$j->hari} ({$j->jam_jaga})")->join(', ') }}
                    </p>
                    @endif

                    <form action="{{ route('switch-mode') }}" method="POST" class="mt-3 pt-2 border-t border-emerald-200/60">
                        @csrf
                        <div class="mt-3 pt-2 border-t border-emerald-200/60">
                            @if($user->isPiketHariIni())
                            <form action="{{ route('switch-mode') }}" method="POST">
                                @csrf
                                <input type="hidden" name="mode" value="petugas">
                                <button type="submit" class="btn btn-primary btn-sm w-full text-xs">
                                    <i data-lucide="stethoscope" class="h-3.5 w-3.5"></i> Beralih ke Mode Petugas UKS
                                </button>
                            </form>
                            @else
                            <button type="button" disabled class="btn btn-secondary btn-sm w-full text-xs opacity-60 cursor-not-allowed">
                                <i data-lucide="lock" class="h-3.5 w-3.5"></i> Bukan Hari Piket Anda
                            </button>
                            @endif
                        </div>
                    </form>
                </div>
                @elseif($pendaftaranPmr && $pendaftaranPmr->status === 'Menunggu')
                <div class="rounded-xl bg-amber-50 p-3 border border-amber-200 text-xs text-amber-800">
                    <p class="font-bold">Pendaftaran PMR Sedang Diproses</p>
                    <p class="mt-1">Pendaftaran Anda telah dikirim dan menunggu verifikasi dari pembina PMR.</p>
                </div>
                @else
                <div class="text-center py-2">
                    <p class="text-xs text-slate-500 mb-3">Tertarik menjadi relawan kesehatan sekolah? Bergabunglah dengan PMR SMK Wikrama!</p>
                    <a href="{{ route('siswa.pmr.index') }}" class="btn btn-secondary btn-sm w-full text-xs">
                        <i data-lucide="user-plus" class="h-3.5 w-3.5"></i> Daftar Anggota PMR
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Riwayat Kunjungan Terakhir & Agenda --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 p-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="history" class="h-4 w-4 text-emerald-600"></i>
                    <h3 class="text-sm font-bold text-slate-800">Riwayat Kunjungan Terakhir</h3>
                </div>
                <a href="{{ route('siswa.kunjungan.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                    Lihat Semua ({{ $totalKunjungan }}) &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="border-b border-slate-200 bg-slate-50/75 text-xs">
                        <tr>
                            <th class="th">Tanggal</th>
                            <th class="th">Keluhan</th>
                            <th class="th">Diagnosa & Terapi</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($kunjungan as $k)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="td whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ ($k->date ?? $k->created_at)->translatedFormat('d M Y') }}</p>
                                <p class="text-[11px] text-slate-400">{{ ($k->date ?? $k->created_at)->format('H:i') }} WIB</p>
                            </td>
                            <td class="td text-slate-700">
                                <p class="line-clamp-2">{{ $k->keluhan }}</p>
                            </td>
                            <td class="td text-slate-600">
                                @if($k->diagnosa)
                                <p class="font-medium text-slate-800">{{ $k->diagnosa }}</p>
                                @endif
                                @if($k->obat->isNotEmpty())
                                <p class="text-[11px] text-slate-500">Obat: {{ $k->obat->pluck('nama_obat')->join(', ') }}</p>
                                @elseif(!$k->diagnosa)
                                <span class="text-slate-400 italic">Belum diperiksa</span>
                                @endif
                            </td>
                            <td class="td whitespace-nowrap">
                                <x-badge :color="$k->status_color">{{ $k->status }}</x-badge>
                            </td>
                            <td class="td text-right whitespace-nowrap">
                                <a href="{{ route('siswa.kunjungan.show', $k) }}" class="btn btn-secondary btn-sm p-1.5" title="Detail">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400 text-xs">
                                <i data-lucide="clipboard-x" class="mx-auto h-8 w-8 text-slate-300 mb-2"></i>
                                Anda belum memiliki riwayat kunjungan ke UKS.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Agenda Kegiatan Mendatang --}}
        <div class="card p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="calendar" class="h-4 w-4 text-emerald-600"></i>
                    <h4 class="text-sm font-bold text-slate-800">Agenda Kegiatan UKS Mendatang</h4>
                </div>
                <a href="{{ route('siswa.agenda.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse($agenda as $ag)
                @php $sudahIkut = in_array($ag->id, $agendaSaya); @endphp
                <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-3.5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-emerald-700">{{ $ag->tanggal->translatedFormat('d M Y') }}</span>
                            @if($sudahIkut)
                            <span class="rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 text-[10px] font-bold">Terdaftar</span>
                            @endif
                        </div>
                        <p class="font-bold text-slate-800 text-xs">{{ $ag->nama_agenda }}</p>
                        <p class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                            <i data-lucide="map-pin" class="h-3 w-3"></i> {{ $ag->lokasi }}
                        </p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] text-slate-400">{{ $ag->peserta_count }} Peserta</span>
                        @if(!$sudahIkut)
                        <form action="{{ route('siswa.agenda.ikut', $ag) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary btn-sm text-[11px] py-1 px-2.5">Ikut Serta</button>
                        </form>
                        @else
                        <form action="{{ route('siswa.agenda.batal', $ag) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm text-[11px] py-1 px-2.5">Batal Ikut</button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <p class="col-span-2 py-4 text-center text-xs text-slate-400">Belum ada agenda UKS dalam waktu dekat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection