@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<x-page-header title="Profil Akun" subtitle="Kelola informasi profil, data diri, dan keamanan kata sandi Anda.">
</x-page-header>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    {{-- Info Ringkas Akun --}}
    <div class="lg:col-span-1">
        <div class="card p-6 text-center">
            <div class="mx-auto grid h-20 w-20 place-items-center rounded-xl bg-emerald-600 text-2xl font-black text-white">
                {{ $user->inisial }}
            </div>
            <h3 class="mt-4 text-lg font-bold text-slate-800">{{ $user->name }}</h3>
            <p class="text-xs text-slate-500">{{ $user->email }}</p>
            <div class="mt-3">
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wider
                    {{ $user->isPetugas() ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-700 ring-1 ring-slate-200' }}">
                    <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                    {{ $user->role === 'petugas' ? 'Petugas UKS' : ($user->role === 'admin' ? 'Administrator' : 'Siswa') }}
                </span>
            </div>

            @if($user->isSiswa() && $user->siswa)
                <div class="mt-6 border-t border-slate-100 pt-4 text-left text-xs space-y-2.5">
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">NIS</span>
                        <span class="font-bold text-slate-700">{{ $user->siswa->nis }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Rombel</span>
                        <span class="font-bold text-slate-700">{{ $user->siswa->rombel }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Rayon</span>
                        <span class="font-bold text-slate-700">{{ $user->siswa->rayon }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Golongan Darah</span>
                        <span class="font-bold text-slate-700">{{ $user->siswa->golongan_darah ?? '-' }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Form Edit Data & Ganti Password --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Form Ubah Data Profil --}}
        <div class="card p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-800 mb-1 flex items-center gap-2">
                <i data-lucide="user" class="h-5 w-5 text-emerald-600"></i>
                Informasi Data Diri
            </h3>
            <p class="text-xs text-slate-400 mb-6">Perbarui nama lengkap, alamat email, atau biodata siswa Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label text-xs">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="input text-xs" required>
                    </div>

                    <div>
                        <label for="email" class="label text-xs">Alamat Email <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="input text-xs" required>
                    </div>
                </div>

                @if($user->isSiswa())
                    @php $s = $user->siswa; @endphp
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-2 border-t border-slate-100">
                        <div>
                            <label for="rombel" class="label text-xs">Rombel <span class="text-rose-500">*</span></label>
                            <input type="text" name="rombel" id="rombel" value="{{ old('rombel', $s?->rombel) }}" placeholder="Contoh: PPLG XII-2" class="input text-xs" required>
                        </div>
                        <div>
                            <label for="rayon" class="label text-xs">Rayon <span class="text-rose-500">*</span></label>
                            <input type="text" name="rayon" id="rayon" value="{{ old('rayon', $s?->rayon) }}" placeholder="Contoh: Ciawi 1" class="input text-xs" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="jenis_kelamin" class="label text-xs">Jenis Kelamin <span class="text-rose-500">*</span></label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="input text-xs" required>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $s?->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $s?->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="golongan_darah" class="label text-xs">Golongan Darah</label>
                            <select name="golongan_darah" id="golongan_darah" class="input text-xs">
                                <option value="">-- Tidak Tahu / Belum Cek --</option>
                                @foreach(['A', 'B', 'AB', 'O'] as $goldar)
                                    <option value="{{ $goldar }}" {{ old('golongan_darah', $s?->golongan_darah) === $goldar ? 'selected' : '' }}>{{ $goldar }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @endif

                <div class="flex justify-end pt-3">
                    <button type="submit" class="btn btn-primary text-xs">
                        <i data-lucide="check" class="h-4 w-4"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        {{-- Form Ganti Password --}}
        <div class="card p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-800 mb-1 flex items-center gap-2">
                <i data-lucide="lock" class="h-5 w-5 text-emerald-600"></i>
                Keamanan Kata Sandi
            </h3>
            <p class="text-xs text-slate-400 mb-6">Ubah kata sandi secara berkala untuk menjaga keamanan akun Anda.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="password_lama" class="label text-xs">Kata Sandi Saat Ini <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_lama" id="password_lama" class="input text-xs" required>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="label text-xs">Kata Sandi Baru <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" id="password" minlength="6" placeholder="Minimal 6 karakter" class="input text-xs" required>
                    </div>

                    <div>
                        <label for="password_confirmation" class="label text-xs">Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" minlength="6" class="input text-xs" required>
                    </div>
                </div>

                <div class="flex justify-end pt-3">
                    <button type="submit" class="btn btn-primary text-xs">
                        <i data-lucide="shield-check" class="h-4 w-4"></i> Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
