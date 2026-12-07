@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Masuk ke SIM-UKS</h1>
    <p class="mt-2 text-sm text-slate-500">Masukkan email dan password akun Anda.</p>

    @if($errors->any())
        <div class="mt-6 flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
            <i data-lucide="alert-circle" class="h-4 w-4"></i> {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-5" x-data="{ show: false, loading: false }" @submit="loading = true">
        @csrf
        <div>
            <label class="label">Email</label>
            <div class="relative">
                <i data-lucide="mail" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="input pl-10" placeholder="nama@email.com">
            </div>
        </div>
        <div>
            <label class="label">Password</label>
            <div class="relative">
                <i data-lucide="lock" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input :type="show ? 'text' : 'password'" name="password" required class="input pl-10 pr-11" placeholder="••••••••">
                <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-500 hover:text-emerald-600" x-text="show ? 'Sembunyi' : 'Lihat'"></button>
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-emerald-600"> Ingat saya
        </label>
        <button type="submit" :disabled="loading" class="flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 py-3 font-bold text-white transition hover:bg-emerald-700 disabled:opacity-70">
            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/><path fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" class="opacity-75"/></svg>
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">Siswa belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:underline">Daftar sekarang</a></p>
@endsection
