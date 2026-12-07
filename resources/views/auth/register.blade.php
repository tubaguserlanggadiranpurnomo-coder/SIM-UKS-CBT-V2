@extends('layouts.guest')
@section('title', 'Daftar Akun')
@section('width', 'max-w-xl')

@php $oldRole = old('role', \App\Models\User::ROLE_SISWA); @endphp

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-800">Daftar Akun SIM-UKS</h1>
    <p class="mt-2 text-slate-500">Pilih jenis akun, lalu lengkapi data diri Anda.</p>

    @if($errors->any())
        <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
            <ul class="list-inside list-disc">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="mt-8"
          x-data="{ role: '{{ $oldRole }}', step: {{ $errors->hasAny(['nis', 'rayon', 'rombel', 'jenis_kelamin', 'golongan_darah', 'no_hp', 'kode_pendaftaran']) ? 2 : 1 }} }"
          @submit="if (!$refs.step1.querySelector('input:invalid')) return true; step = 1; $nextTick(() => $refs.step1.querySelector('input:invalid')?.reportValidity()); $event.preventDefault();">
        @csrf
        <input type="hidden" name="role" x-model="role">

        {{-- PEMILIHAN ROLE --}}
        <div class="grid gap-3 sm:grid-cols-2">
            <label class="cursor-pointer">
                <input type="radio" name="role_pilihan" value="siswa" class="peer sr-only" :checked="role==='siswa'" @change="role='siswa'; step=1">
                <span class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 transition peer-checked:border-emerald-600 peer-checked:bg-emerald-50/50">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700"><i data-lucide="graduation-cap" class="h-5 w-5"></i></span>
                    <span>
                        <span class="block text-sm font-bold text-slate-800">Siswa</span>
                        <span class="block text-xs text-slate-500">Ajukan kunjungan UKS, ikut agenda &amp; daftar PMR.</span>
                    </span>
                </span>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="role_pilihan" value="petugas" class="peer sr-only" :checked="role==='petugas'" @change="role='petugas'; step=1">
                <span class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 transition peer-checked:border-emerald-600 peer-checked:bg-emerald-50/50">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700"><i data-lucide="stethoscope" class="h-5 w-5"></i></span>
                    <span>
                        <span class="block text-sm font-bold text-slate-800">Petugas UKS</span>
                        <span class="block text-xs text-slate-500">Kelola kunjungan, obat, PMR &amp; laporan. Wajib kode pendaftaran.</span>
                    </span>
                </span>
            </label>
        </div>

        {{-- STEP INDICATOR --}}
        <div class="mt-8 mb-6 flex items-center gap-3 text-sm font-semibold">
            <button type="button" @click="step=1" class="flex items-center gap-2" :class="step===1 ? 'text-emerald-700' : 'text-slate-400'">
                <span class="grid h-7 w-7 place-items-center rounded-full" :class="step===1 ? 'bg-emerald-600 text-white' : 'bg-emerald-100 text-emerald-700'">1</span> Akun
            </button>
            <div class="h-px flex-1 bg-slate-200"></div>
            <button type="button" @click="if ([...$refs.step1.querySelectorAll('input')].every(i => i.reportValidity())) step=2" class="flex items-center gap-2" :class="step===2 ? 'text-emerald-700' : 'text-slate-400'">
                <span class="grid h-7 w-7 place-items-center rounded-full" :class="step===2 ? 'bg-emerald-600 text-white' : 'bg-emerald-100 text-emerald-700'">2</span>
                <span x-text="role==='petugas' ? 'Data Petugas' : 'Data Siswa'"></span>
            </button>
        </div>

        {{-- STEP 1: AKUN --}}
        <div x-ref="step1" x-show="step===1" class="space-y-4">
            <div><label class="label">Nama Lengkap</label><input name="name" value="{{ old('name') }}" required class="input" placeholder="Nama sesuai data sekolah"></div>
            <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="input" placeholder="nama@email.com"></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="label">Password</label><input type="password" name="password" required minlength="6" class="input" placeholder="Min. 6 karakter"></div>
                <div><label class="label">Ulangi Password</label><input type="password" name="password_confirmation" required class="input"></div>
            </div>
            <button type="button" @click="if ([...$refs.step1.querySelectorAll('input')].every(i => i.reportValidity())) step=2" class="w-full rounded-lg bg-emerald-600 py-3 font-bold text-white hover:bg-emerald-700">Lanjut →</button>
        </div>

        {{-- STEP 2a: DATA SISWA --}}
        <div x-show="step===2 && role==='siswa'" x-cloak class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="label">NIS</label><input name="nis" value="{{ old('nis') }}" :required="role==='siswa'" :disabled="role!=='siswa'" class="input" placeholder="Contoh: 12309876"></div>
                <div><label class="label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" :required="role==='siswa'" :disabled="role!=='siswa'" class="input">
                        <option value="">-- Pilih --</option>
                        @foreach(['Laki-laki', 'Perempuan'] as $jk)<option @selected(old('jenis_kelamin') === $jk)>{{ $jk }}</option>@endforeach
                    </select>
                </div>
                <div><label class="label">Rombel</label><input name="rombel" value="{{ old('rombel') }}" :required="role==='siswa'" :disabled="role!=='siswa'" class="input" placeholder="Contoh: PPLG XI-3"></div>
                <div><label class="label">Rayon</label><input name="rayon" value="{{ old('rayon') }}" :required="role==='siswa'" :disabled="role!=='siswa'" class="input" placeholder="Contoh: Cicurug 5"></div>
                <div class="sm:col-span-2"><label class="label">Golongan Darah <span class="font-normal text-slate-400">(opsional)</span></label>
                    <div class="grid grid-cols-5 gap-2">
                        @foreach(['A', 'B', 'AB', 'O', ''] as $gd)
                            <label class="cursor-pointer">
                                <input type="radio" name="golongan_darah" value="{{ $gd }}" :disabled="role!=='siswa'" class="peer sr-only" @checked(old('golongan_darah', '') === $gd)>
                                <span class="block rounded-xl border border-slate-200 py-2.5 text-center text-sm font-semibold text-slate-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700">{{ $gd ?: 'Tidak tahu' }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 2b: DATA PETUGAS UKS --}}
        <div x-show="step===2 && role==='petugas'" x-cloak class="space-y-4">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs text-slate-700">
                <p class="font-bold text-slate-800">Pendaftaran Petugas UKS</p>
                <p class="mt-1">Membutuhkan <b>kode pendaftaran</b> dari admin UKS.</p>
            </div>
            <div><label class="label">No. HP <span class="font-normal text-slate-400">(opsional)</span></label><input name="no_hp" value="{{ old('no_hp') }}" :disabled="role!=='petugas'" class="input" placeholder="Contoh: 081234567890" pattern="08[0-9]{8,12}"></div>
            <div><label class="label">Kode Pendaftaran Petugas</label><input name="kode_pendaftaran" value="{{ old('kode_pendaftaran') }}" :required="role==='petugas'" :disabled="role!=='petugas'" class="input" placeholder="Contoh: UKS-PETUGAS-XXXX"></div>
        </div>

        {{-- NAVIGASI STEP 2 --}}
        <div x-show="step===2" x-cloak class="mt-4 flex gap-3">
            <button type="button" @click="step=1" class="rounded-lg border border-slate-200 px-5 py-3 font-semibold text-slate-600 hover:bg-slate-50">← Kembali</button>
            <button type="submit" class="flex-1 rounded-lg bg-emerald-600 py-3 font-bold text-white hover:bg-emerald-700" x-text="role==='petugas' ? 'Daftar sebagai Petugas' : 'Daftar Sekarang'"></button>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:underline">Masuk di sini</a></p>
    <p class="mt-2 text-center text-xs text-slate-400">Role admin tetap dibuat hanya melalui panel Manajemen Akun oleh admin yang sudah ada.</p>
@endsection
