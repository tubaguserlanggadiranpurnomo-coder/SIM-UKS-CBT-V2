@extends('layouts.app')

@section('title', 'Input Cek Kesehatan Baru')

@section('content')
<x-page-header title="Input Cek Kesehatan Baru" subtitle="Catat hasil pemeriksaan antropometri &amp; status kesehatan siswa secara langsung.">
    <a href="{{ route('petugas.cek-kesehatan.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
</x-page-header>

<div class="card p-6 max-w-3xl">
    <form method="POST" action="{{ route('petugas.cek-kesehatan.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="user_id" class="label">Pilih Siswa <span class="text-rose-500">*</span></label>
                @php
                    $siswaOptions = $siswa->map(fn ($s) => [
                        'value' => $s->id,
                        'label' => $s->name,
                        'sub' => ($s->siswa?->nis ?? '-') . ' · ' . ($s->siswa?->rombel ?? '-'),
                    ])->values()->all();
                @endphp
                <x-searchable-select
                    name="user_id"
                    id="user_id"
                    :options="$siswaOptions"
                    :value="old('user_id', '')"
                    placeholder="-- Pilih Siswa --"
                    search-placeholder="Cari nama, NIS, atau rombel..."
                    :required="true"
                    :has-error="$errors->has('user_id')"
                />
            </div>

            <div>
                <label for="tanggal_periksa" class="label">Tanggal &amp; Waktu Periksa</label>
                <input type="datetime-local" name="tanggal_periksa" id="tanggal_periksa"
                       value="{{ old('tanggal_periksa', now()->format('Y-m-d\TH:i')) }}" class="input">
            </div>
        </div>

        <div>
            <label for="keperluan" class="label">Keperluan</label>
            <input type="text" name="keperluan" id="keperluan" value="{{ old('keperluan', 'Cek Kesehatan Berkala') }}"
                   class="input" placeholder="Contoh: Cek Kesehatan Berkala / Syarat Lomba">
        </div>

        <div class="border-t border-slate-100 pt-4">
            <h3 class="text-sm font-bold text-slate-800 mb-3">Pengukuran Antropometri &amp; IMT</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="tinggi_badan" class="label">Tinggi Badan (cm) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.1" min="50" max="250" name="tinggi_badan" id="tinggi_badan"
                           value="{{ old('tinggi_badan') }}" class="input" placeholder="165" required>
                </div>
                <div>
                    <label for="berat_badan" class="label">Berat Badan (kg) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.1" min="15" max="300" name="berat_badan" id="berat_badan"
                           value="{{ old('berat_badan') }}" class="input" placeholder="55" required>
                </div>
                <div>
                    <label for="lingkar_perut" class="label">Lingkar Perut (cm)</label>
                    <input type="number" step="0.1" min="20" max="200" name="lingkar_perut" id="lingkar_perut"
                           value="{{ old('lingkar_perut') }}" class="input" placeholder="Opsional">
                </div>
                <div>
                    <label for="lingkar_lengan" class="label">Lingkar Lengan (cm)</label>
                    <input type="number" step="0.1" min="10" max="100" name="lingkar_lengan" id="lingkar_lengan"
                           value="{{ old('lingkar_lengan') }}" class="input" placeholder="Opsional">
                </div>
            </div>

            <div class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50/60 px-4 py-2.5 flex items-center justify-between text-xs">
                <span class="font-semibold text-emerald-800">Estimasi IMT Otomatis:</span>
                <span id="imt-preview" class="font-bold text-emerald-900">-</span>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4 space-y-4">
            <h3 class="text-sm font-bold text-slate-800">Kesimpulan &amp; Rekomendasi Petugas</h3>

            <div>
                <label for="status_kesehatan" class="label">Status Kesehatan <span class="text-rose-500">*</span></label>
                <select name="status_kesehatan" id="status_kesehatan" class="input" required>
                    @foreach(\App\Models\CekKesehatan::STATUS_KESEHATAN as $sk)
                        <option value="{{ $sk }}" {{ old('status_kesehatan') === $sk ? 'selected' : '' }}>{{ $sk }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="catatan_petugas" class="label">Catatan / Saran Petugas</label>
                <textarea name="catatan_petugas" id="catatan_petugas" rows="3" class="input"
                          placeholder="Tuliskan saran pola makan, istirahat, atau tindak lanjut bila perlu...">{{ old('catatan_petugas') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('petugas.cek-kesehatan.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="save" class="h-4 w-4"></i> Simpan Hasil Cek Kesehatan
            </button>
        </div>
    </form>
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
        updateImt();
    })();
</script>
@endpush
