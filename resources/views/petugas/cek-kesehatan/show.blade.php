@extends('layouts.app')

@section('title', 'Pemeriksaan Cek Kesehatan')

@section('content')
<x-page-header title="Pemeriksaan Cek Kesehatan" subtitle="Input atau perbarui hasil pengukuran antropometri &amp; status kesehatan siswa.">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('petugas.cek-kesehatan.index') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
        @if($cekKesehatan->isSelesai())
            <a href="{{ route('petugas.cek-kesehatan.cetak.excel', $cekKesehatan) }}" class="btn btn-secondary">
                <i data-lucide="file-spreadsheet" class="h-4 w-4 text-emerald-600"></i> Unduh Excel
            </a>
            <a href="{{ route('petugas.cek-kesehatan.cetak.pdf', $cekKesehatan) }}" class="btn btn-primary">
                <i data-lucide="printer" class="h-4 w-4"></i> Unduh PDF
            </a>
        @endif
    </div>
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    {{-- Kolom Kiri: Info Siswa & Riwayat --}}
    <div class="space-y-6">
        <div class="card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-slate-800 text-sm">Data Siswa</h3>
                <x-badge :color="$cekKesehatan->status_color">{{ $cekKesehatan->status }}</x-badge>
            </div>

            <dl class="space-y-2.5 text-xs">
                <div>
                    <dt class="text-slate-400">Nama Lengkap</dt>
                    <dd class="font-bold text-slate-800 text-sm">{{ $cekKesehatan->user->name ?? '-' }}</dd>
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
                    <dt class="text-slate-400">Keperluan</dt>
                    <dd class="font-medium text-slate-700">{{ $cekKesehatan->keperluan ?? 'Cek Kesehatan Berkala' }}</dd>
                </div>
                @if($cekKesehatan->petugas)
                    <div>
                        <dt class="text-slate-400">Petugas Pemeriksa</dt>
                        <dd class="font-medium text-slate-700">{{ $cekKesehatan->petugas->name }}</dd>
                    </div>
                @endif
            </dl>

            <div class="border-t border-slate-100 pt-3">
                <form method="POST" action="{{ route('petugas.cek-kesehatan.destroy', $cekKesehatan) }}"
                      data-confirm="Hapus data cek kesehatan ini?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary btn-sm w-full text-rose-600">
                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i> Hapus Data
                    </button>
                </form>
            </div>
        </div>

        @if($riwayat->isNotEmpty())
            <div class="card p-6">
                <h3 class="font-bold text-slate-800 text-sm mb-3">Riwayat Cek Sebelumnya</h3>
                <div class="space-y-2.5">
                    @foreach($riwayat as $r)
                        <a href="{{ route('petugas.cek-kesehatan.show', $r) }}" class="block rounded-lg border border-slate-200 p-3 hover:bg-slate-50 transition text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-slate-700">{{ ($r->tanggal_periksa ?? $r->created_at)->translatedFormat('d M Y') }}</span>
                                @if($r->status_kesehatan)
                                    <x-badge :color="$r->status_kesehatan_color">{{ $r->status_kesehatan }}</x-badge>
                                @endif
                            </div>
                            @if($r->isSelesai())
                                <p class="mt-1 text-slate-500">
                                    TB: {{ number_format($r->tinggi_badan, 1) }} cm · BB: {{ number_format($r->berat_badan, 1) }} kg · IMT: {{ number_format($r->imt, 2) }}
                                </p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Kolom Kanan: Form Input / Update Hasil --}}
    <div class="lg:col-span-2 card p-6">
        <h3 class="font-bold text-slate-800 text-base mb-4">Form Hasil Cek Kesehatan</h3>

        <form method="POST" action="{{ route('petugas.cek-kesehatan.update', $cekKesehatan) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="tanggal_periksa" class="label">Tanggal &amp; Waktu Periksa</label>
                    <input type="datetime-local" name="tanggal_periksa" id="tanggal_periksa"
                           value="{{ old('tanggal_periksa', ($cekKesehatan->tanggal_periksa ?? now())->format('Y-m-d\TH:i')) }}" class="input">
                </div>
                <div>
                    <label for="keperluan" class="label">Keperluan</label>
                    <input type="text" name="keperluan" id="keperluan"
                           value="{{ old('keperluan', $cekKesehatan->keperluan) }}" class="input">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="tinggi_badan" class="label">Tinggi Badan (cm) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.1" min="50" max="250" name="tinggi_badan" id="tinggi_badan"
                           value="{{ old('tinggi_badan', $cekKesehatan->tinggi_badan) }}" class="input" required>
                </div>
                <div>
                    <label for="berat_badan" class="label">Berat Badan (kg) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.1" min="15" max="300" name="berat_badan" id="berat_badan"
                           value="{{ old('berat_badan', $cekKesehatan->berat_badan) }}" class="input" required>
                </div>
                <div>
                    <label for="lingkar_perut" class="label">Lingkar Perut (cm)</label>
                    <input type="number" step="0.1" min="20" max="200" name="lingkar_perut" id="lingkar_perut"
                           value="{{ old('lingkar_perut', $cekKesehatan->lingkar_perut) }}" class="input">
                </div>
                <div>
                    <label for="lingkar_lengan" class="label">Lingkar Lengan (cm)</label>
                    <input type="number" step="0.1" min="10" max="100" name="lingkar_lengan" id="lingkar_lengan"
                           value="{{ old('lingkar_lengan', $cekKesehatan->lingkar_lengan) }}" class="input">
                </div>
            </div>

            <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 px-4 py-2.5 flex items-center justify-between text-xs">
                <span class="font-semibold text-emerald-800">IMT &amp; Kategori Gizi Otomatis:</span>
                <span id="imt-preview" class="font-bold text-emerald-900">
                    @if($cekKesehatan->imt)
                        {{ number_format($cekKesehatan->imt, 2) }} ({{ $cekKesehatan->kategori_gizi }})
                    @else
                        -
                    @endif
                </span>
            </div>

            <div>
                <label for="status_kesehatan" class="label">Status Kesehatan <span class="text-rose-500">*</span></label>
                <select name="status_kesehatan" id="status_kesehatan" class="input" required>
                    @foreach(\App\Models\CekKesehatan::STATUS_KESEHATAN as $sk)
                        <option value="{{ $sk }}" {{ old('status_kesehatan', $cekKesehatan->status_kesehatan) === $sk ? 'selected' : '' }}>{{ $sk }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="catatan_petugas" class="label">Catatan / Rekomendasi Petugas</label>
                <textarea name="catatan_petugas" id="catatan_petugas" rows="3" class="input"
                          placeholder="Tuliskan catatan hasil pemeriksaan atau saran untuk siswa...">{{ old('catatan_petugas', $cekKesehatan->catatan_petugas) }}</textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" class="h-4 w-4"></i> Simpan &amp; Selesaikan Pemeriksaan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tb = document.getElementById('tinggi_badan');
        const bb = document.getElementById('berat_badan');
        const out = document.getElementById('imt-preview');

        function updateImt() {
            const h = parseFloat(tb.value);
            const w = parseFloat(bb.value);
            if (!h || !w || h <= 0 || w <= 0) {
                out.textContent = '-';
                return;
            }
            const hm = h / 100;
            const imt = (w / (hm * hm)).toFixed(2);
            let kat = 'Obesitas';
            if (imt < 18.5) kat = 'Kurus';
            else if (imt < 25.0) kat = 'Normal';
            else if (imt < 30.0) kat = 'Gemuk';
            out.textContent = `${imt} (${kat})`;
        }

        tb.addEventListener('input', updateImt);
        bb.addEventListener('input', updateImt);
    })();
</script>
@endpush
