@extends('layouts.app')

@section('title', 'Pemeriksaan Kunjungan')

@section('content')
<x-page-header title="Pemeriksaan & Rekam Medis" subtitle="Catat diagnosa, tindakan medis, dan berikan obat untuk siswa yang berkunjung.">
    <div class="flex items-center gap-2">
        <a href="{{ route('petugas.kunjungan.index') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
        @if($kunjungan->id)
            <a href="{{ route('petugas.kunjungan.cetak', $kunjungan) }}" target="_blank" class="btn btn-secondary">
                <i data-lucide="printer" class="h-4 w-4"></i> Cetak Surat
            </a>
        @endif
    </div>
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    {{-- Kolom Kiri: Form Rekam Medis --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Card Data Kunjungan --}}
        <div class="card p-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs font-semibold text-slate-400">ID Kunjungan #{{ $kunjungan->id }}</span>
                    <h3 class="text-lg font-bold text-slate-800">{{ $kunjungan->user->name ?? 'User' }}</h3>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500">{{ ($kunjungan->date ?? $kunjungan->created_at ?? now())->translatedFormat('d F Y, H:i') }} WIB</span>
                    <x-badge :color="$kunjungan->status_color">{{ $kunjungan->status }}</x-badge>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-slate-50 p-4 border border-slate-100">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Keluhan Siswa:</span>
                <p class="mt-1 font-semibold text-slate-800">{{ $kunjungan->keluhan }}</p>
            </div>
        </div>

        {{-- Form Pemeriksaan / Update Medis --}}
        <div class="card p-6" x-data="{
            obatRows: [],
            addRow() {
                this.obatRows.push({ obat_id: '', jumlah: 1 });
            },
            removeRow(idx) {
                this.obatRows.splice(idx, 1);
            }
        }">
            <h3 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i data-lucide="stethoscope" class="h-5 w-5 text-emerald-600"></i>
                Hasil Pemeriksaan & Tindakan Medis
            </h3>

            <form method="POST" action="{{ route('petugas.kunjungan.update', $kunjungan) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="label">Status Kunjungan <span class="text-rose-500">*</span></label>
                    <select name="status" id="status" class="input font-semibold" required>
                        @foreach(\App\Models\Kunjungan::STATUS as $st)
                            <option value="{{ $st }}" {{ old('status', $kunjungan->status) === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="diagnosa" class="label">Diagnosa</label>
                    <textarea name="diagnosa" id="diagnosa" rows="2" class="input" placeholder="Contoh: Cephalea (sakit kepala akibat kurang tidur), Dispepsia ringan...">{{ old('diagnosa', $kunjungan->diagnosa) }}</textarea>
                </div>

                <div>
                    <label for="tindakan" class="label">Tindakan Petugas UKS</label>
                    <textarea name="tindakan" id="tindakan" rows="2" class="input" placeholder="Contoh: Istirahat di ranjang UKS, kompres hangat, ukur suhu tubuh (37.2°C)...">{{ old('tindakan', $kunjungan->tindakan) }}</textarea>
                </div>

                {{-- Tambah Obat Baru --}}
                <div class="border-t border-slate-100 pt-5">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <label class="label mb-0">Berikan Resep Obat</label>
                            <p class="text-xs text-slate-400">Pilih obat dan jumlah yang akan diberikan kepada siswa.</p>
                        </div>
                        <button type="button" @click="addRow()" class="btn btn-secondary btn-sm">
                            <i data-lucide="plus" class="h-3.5 w-3.5"></i> Tambah Obat
                        </button>
                    </div>

                    <template x-if="obatRows.length === 0">
                        <div class="rounded-xl border border-dashed border-slate-200 p-4 text-center text-xs text-slate-400">
                            Klik tombol <strong>+ Tambah Obat</strong> di atas jika ingin memberikan obat dari persediaan UKS.
                        </div>
                    </template>

                    @php
                        $obatOptions = $obat->map(fn ($o) => [
                            'value' => $o->id,
                            'label' => $o->nama_obat,
                            'sub' => "Stok: {$o->stok} {$o->satuan}",
                        ])->values()->all();
                    @endphp
                    <div class="space-y-3">
                        <template x-for="(row, idx) in obatRows" :key="idx">
                            <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200/80">
                                <div class="flex-1">
                                    <x-searchable-select
                                        bind-name="'obat[' + idx + '][obat_id]'"
                                        x-model="row.obat_id"
                                        :options="$obatOptions"
                                        placeholder="-- Pilih Obat --"
                                        search-placeholder="Cari nama obat..."
                                        size="sm"
                                        :required="true"
                                    />
                                </div>
                                <div class="w-28">
                                    <input type="number" :name="'obat[' + idx + '][jumlah]'" x-model.number="row.jumlah" min="1" placeholder="Jumlah" class="input text-xs" required>
                                </div>
                                <button type="button" @click="removeRow(idx)" class="grid h-9 w-9 shrink-0 place-items-center rounded-lg text-rose-500 hover:bg-rose-50 transition cursor-pointer" title="Hapus baris obat">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" class="h-4 w-4"></i> Simpan Rekam Medis
                    </button>
                </div>
            </form>
        </div>

        {{-- Daftar Obat Yang Sudah Diberikan --}}
        @if($kunjungan->detailObat->isNotEmpty())
            <div class="card p-6">
                <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i data-lucide="pill" class="h-4 w-4 text-emerald-600"></i>
                    Obat yang Telah Diberikan Pada Kunjungan Ini
                </h4>
                <div class="divide-y divide-slate-100">
                    @foreach($kunjungan->detailObat as $detail)
                        <div class="flex items-center justify-between py-2.5">
                            <div>
                                <span class="font-semibold text-sm text-slate-800">{{ $detail->obat->nama_obat ?? 'Obat' }}</span>
                                <span class="ml-2 text-xs text-slate-500">{{ $detail->jumlah }} {{ $detail->obat->satuan ?? 'unit' }}</span>
                            </div>
                            <form action="{{ route('petugas.kunjungan.obat.hapus', [$kunjungan, $detail]) }}" method="POST" data-confirm="Batalkan pemberian obat ini? Stok obat akan otomatis dikembalikan ke inventaris.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm text-xs py-1 px-2.5">
                                    <i data-lucide="rotate-ccw" class="h-3 w-3"></i> Batalkan / Retur
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Kolom Kanan: Info Profil Siswa & Riwayat Medis --}}
    <div class="space-y-6">
        {{-- Detail Siswa --}}
        <div class="card p-6">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 text-slate-400">
                Biodata Siswa
            </h3>

            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="grid h-12 w-12 place-items-center rounded-lg bg-emerald-100 font-bold text-base text-emerald-800">
                    {{ substr($kunjungan->user->name ?? 'U', 0, 2) }}
                </div>
                <div>
                    <h4 class="font-bold text-slate-800">{{ $kunjungan->user->name ?? '-' }}</h4>
                    <p class="text-xs text-slate-500">{{ $kunjungan->user->email ?? '-' }}</p>
                </div>
            </div>

            <dl class="mt-4 space-y-3 text-xs">
                @if($kunjungan->user?->siswa)
                    <div class="flex justify-between">
                        <dt class="text-slate-400 font-medium">NIS</dt>
                        <dd class="font-bold text-slate-700">{{ $kunjungan->user->siswa->nis }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400 font-medium">Rombel</dt>
                        <dd class="font-bold text-slate-700">{{ $kunjungan->user->siswa->rombel }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400 font-medium">Rayon</dt>
                        <dd class="font-bold text-slate-700">{{ $kunjungan->user->siswa->rayon }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400 font-medium">Jenis Kelamin</dt>
                        <dd class="font-bold text-slate-700">{{ $kunjungan->user->siswa->jenis_kelamin }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400 font-medium">Golongan Darah</dt>
                        <dd class="font-bold text-slate-700">{{ $kunjungan->user->siswa->golongan_darah ?? '-' }}</dd>
                    </div>
                @endif
                <div class="flex justify-between">
                    <dt class="text-slate-400 font-medium">No. HP / WhatsApp</dt>
                    <dd class="font-bold text-slate-700">{{ $kunjungan->user->no_hp ?? '-' }}</dd>
                </div>
                @if($kunjungan->petugas)
                    <div class="flex justify-between border-t border-slate-100 pt-3">
                        <dt class="text-slate-400 font-medium">Petugas Pemeriksa</dt>
                        <dd class="font-bold text-emerald-700">{{ $kunjungan->petugas->name }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Riwayat Kunjungan Sebelumnya --}}
        <div class="card p-6">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 text-slate-400">
                Riwayat Medis Sebelumnya
            </h3>

            @if($riwayat->isEmpty())
                <p class="text-xs text-slate-400 italic">Belum ada riwayat kunjungan lain untuk siswa ini.</p>
            @else
                <div class="space-y-3">
                    @foreach($riwayat as $rw)
                        <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-3 text-xs">
                            <div class="flex items-center justify-between font-semibold">
                                <span class="text-slate-600">{{ ($rw->date ?? $rw->created_at)->translatedFormat('d M Y') }}</span>
                                <x-badge :color="$rw->status_color">{{ $rw->status }}</x-badge>
                            </div>
                            <p class="mt-1 font-medium text-slate-800">{{ $rw->keluhan }}</p>
                            @if($rw->diagnosa)
                                <p class="mt-0.5 text-slate-500">Diag: {{ $rw->diagnosa }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
