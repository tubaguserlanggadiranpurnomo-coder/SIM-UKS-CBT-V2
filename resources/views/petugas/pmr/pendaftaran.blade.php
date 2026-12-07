@extends('layouts.app')

@section('title', 'Pendaftaran PMR')

@section('content')
<x-page-header title="Pendaftaran Calon Anggota PMR" subtitle="Verifikasi permohonan pendaftaran siswa yang ingin bergabung dengan Palang Merah Remaja.">
</x-page-header>

{{-- Tab Status Rekap --}}
<div class="mb-6 flex flex-wrap items-center gap-2">
    @php
        $tabs = [
            'Menunggu' => ['label' => 'Menunggu Verifikasi', 'color' => 'amber'],
            'Diterima' => ['label' => 'Diterima', 'color' => 'emerald'],
            'Ditolak' => ['label' => 'Ditolak', 'color' => 'rose'],
            'Semua' => ['label' => 'Semua Pendaftaran', 'color' => 'slate'],
        ];
    @endphp

    @foreach($tabs as $key => $tab)
        @php
            $count = $key === 'Semua' ? array_sum($rekap->toArray()) : ($rekap[$key] ?? 0);
            $isActive = $status === $key;
        @endphp
        <a href="{{ route('petugas.pmr.pendaftaran', ['status' => $key, 'q' => request('q')]) }}"
           class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-xs font-bold transition
                  {{ $isActive ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>{{ $tab['label'] }}</span>
            <span class="rounded-full px-2 py-0.5 text-[10px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                {{ $count }}
            </span>
        </a>
    @endforeach
</div>

{{-- Filter Pencarian --}}
<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('petugas.pmr.pendaftaran') }}" class="flex items-center gap-3">
        <input type="hidden" name="status" value="{{ $status }}">
        <div class="relative flex-1">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa pendaftar PMR..." class="input pl-10 text-xs">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">
            <i data-lucide="search" class="h-3.5 w-3.5"></i> Cari
        </button>
        @if(request('q'))
            <a href="{{ route('petugas.pmr.pendaftaran', ['status' => $status]) }}" class="btn btn-secondary btn-sm" title="Reset pencarian">
                <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
            </a>
        @endif
    </form>
</div>

{{-- Tabel Pendaftaran PMR --}}
<div class="card overflow-hidden" x-data="{ terimaModal: false, selectedP: null, namaSiswa: '' }">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50/75">
                <tr>
                    <th class="th w-12 text-center">#</th>
                    <th class="th">Siswa Pendaftar</th>
                    <th class="th">NIS & Rombel</th>
                    <th class="th">Rayon</th>
                    <th class="th">Alasan Bergabung</th>
                    <th class="th">Waktu Mendaftar</th>
                    <th class="th">Status</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($pendaftaran as $p)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td text-center font-semibold text-slate-400">
                            {{ $loop->iteration + ($pendaftaran->currentPage() - 1) * $pendaftaran->perPage() }}
                        </td>
                        <td class="td font-medium text-slate-800">
                            <div class="flex items-center gap-2.5">
                                <div class="grid h-8 w-8 place-items-center rounded-xl bg-emerald-100 font-bold text-xs text-emerald-800">
                                    {{ substr($p->siswa->user->name ?? 'S', 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $p->siswa->user->name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $p->siswa->user->email ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="td whitespace-nowrap">
                            <p class="font-semibold text-slate-800">{{ $p->siswa->nis }}</p>
                            <p class="text-slate-500">{{ $p->siswa->rombel }}</p>
                        </td>
                        <td class="td whitespace-nowrap text-slate-600">{{ $p->siswa->rayon }}</td>
                        <td class="td text-slate-700 max-w-xs">
                            <p class="line-clamp-2 italic">"{{ $p->alasan }}"</p>
                        </td>
                        <td class="td whitespace-nowrap text-slate-500">
                            {{ $p->created_at->translatedFormat('d M Y, H:i') }}
                        </td>
                        <td class="td whitespace-nowrap">
                            @php
                                $cMap = ['Menunggu' => 'amber', 'Diterima' => 'emerald', 'Ditolak' => 'rose'];
                            @endphp
                            <x-badge :color="$cMap[$p->status] ?? 'slate'">{{ $p->status }}</x-badge>
                        </td>
                        <td class="td text-right whitespace-nowrap">
                            @if($p->status === 'Menunggu')
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            @click="selectedP = {{ $p->id }}; namaSiswa = '{{ addslashes($p->siswa->user->name ?? '') }}'; terimaModal = true"
                                            class="btn btn-primary btn-sm py-1 px-2.5 text-xs">
                                        <i data-lucide="check" class="h-3.5 w-3.5"></i> Terima
                                    </button>
                                    <form action="{{ route('petugas.pmr.tolak', $p) }}" method="POST" data-confirm="Tolak permohonan pendaftaran PMR atas nama {{ $p->siswa->user->name ?? 'siswa ini' }}?">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm py-1 px-2.5 text-xs">
                                            <i data-lucide="x" class="h-3.5 w-3.5"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-slate-400 italic">Selesai diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <x-empty icon="user-plus" title="Tidak ada pendaftaran" message="Belum ada pendaftaran calon anggota PMR dengan kriteria ini." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pendaftaran->hasPages())
        <div class="border-t border-slate-100 p-4">
            {{ $pendaftaran->links('components.pagination') }}
        </div>
    @endif

    {{-- Modal Penerimaan PMR --}}
    <div x-show="terimaModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.outside="terimaModal = false" class="card w-full max-w-md p-6 bg-white">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="user-check" class="h-5 w-5 text-emerald-600"></i>
                    Terima Anggota PMR
                </h3>
                <button @click="terimaModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>

            <p class="text-xs text-slate-500 mb-4">
                Tetapkan jabatan dan nomor angkatan untuk calon anggota <strong class="text-slate-800" x-text="namaSiswa"></strong>.
            </p>

            <form :action="'{{ url('petugas/pmr/pendaftaran') }}/' + selectedP + '/terima'" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="jabatan" class="label text-xs">Pilih Jabatan PMR <span class="text-rose-500">*</span></label>
                    <select name="jabatan" id="jabatan" class="input text-xs" required>
                        @foreach(\App\Models\AnggotaPmr::JABATAN as $jab)
                            <option value="{{ $jab }}" {{ $jab === 'Anggota' ? 'selected' : '' }}>{{ $jab }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="angkatan" class="label text-xs">Tahun / Angkatan PMR <span class="text-rose-500">*</span></label>
                    <input type="text" name="angkatan" id="angkatan" value="{{ date('Y') }}" placeholder="Contoh: 2026 atau Angkatan 15" class="input text-xs" required>
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" @click="terimaModal = false" class="btn btn-secondary text-xs">Batal</button>
                    <button type="submit" class="btn btn-primary text-xs">
                        <i data-lucide="check-circle" class="h-4 w-4"></i> Konfirmasi Terima
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
