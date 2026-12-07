@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
<x-page-header title="Manajemen Akun Petugas & Admin" subtitle="Kelola kredensial akses pengguna dengan hak istimewa petugas UKS dan administrator.">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i data-lucide="user-plus" class="h-4 w-4"></i> Tambah Akun Baru
    </a>
</x-page-header>

{{-- Rekap Role Cards --}}
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <a href="{{ route('admin.users.index') }}" class="card p-4 transition hover:border-emerald-300 {{ !request('role') ? 'ring-2 ring-emerald-500' : '' }}">
        <p class="text-xs font-semibold text-slate-500">Semua Akun Staf</p>
        <p class="mt-1 text-2xl font-black text-slate-800">{{ $users->total() }}</p>
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'petugas']) }}" class="card p-4 transition hover:border-emerald-300 {{ request('role') === 'petugas' ? 'ring-2 ring-emerald-500' : '' }}">
        <p class="text-xs font-semibold text-emerald-700">Petugas UKS</p>
        <p class="mt-1 text-2xl font-black text-emerald-700">{{ $rekap['petugas'] ?? 0 }}</p>
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="card p-4 transition hover:border-slate-300 {{ request('role') === 'admin' ? 'ring-2 ring-emerald-500' : '' }}">
        <p class="text-xs font-semibold text-slate-600">Administrator</p>
        <p class="mt-1 text-2xl font-black text-slate-800">{{ $rekap['admin'] ?? 0 }}</p>
    </a>
</div>

{{-- Filter & Pencarian --}}
<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-3">
        @if(request('role'))
            <input type="hidden" name="role" value="{{ request('role') }}">
        @endif
        <div class="relative flex-1">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email akun..." class="input pl-10 text-xs">
        </div>
        <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
        @if(request()->hasAny(['q', 'role']))
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm" title="Reset filter">
                <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
            </a>
        @endif
    </form>
</div>

{{-- Tabel Data Pengguna --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50/75 text-xs">
                <tr>
                    <th class="th w-12 text-center">#</th>
                    <th class="th">Nama Pengguna</th>
                    <th class="th">Alamat Email</th>
                    <th class="th">Peran / Role</th>
                    <th class="th">Tanggal Dibuat</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($users as $u)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="td text-center font-semibold text-slate-400">
                            {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                        </td>
                        <td class="td font-bold text-slate-800">
                            <div class="flex items-center gap-2.5">
                                <div class="grid h-8 w-8 place-items-center rounded-xl bg-slate-100 font-bold text-xs text-slate-700">
                                    {{ substr($u->name, 0, 2) }}
                                </div>
                                <span>{{ $u->name }}</span>
                                @if($u->id === auth()->id())
                                    <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700 border border-emerald-200">Anda</span>
                                @endif
                            </div>
                        </td>
                        <td class="td text-slate-600">{{ $u->email }}</td>
                        <td class="td">
                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 font-bold text-[11px]
                                {{ $u->role === 'admin' ? 'bg-slate-100 text-slate-700 ring-1 ring-slate-200' : 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' }}">
                                <i data-lucide="{{ $u->role === 'admin' ? 'shield-check' : 'user' }}" class="h-3 w-3"></i>
                                {{ $u->role === 'admin' ? 'Administrator' : 'Petugas UKS' }}
                            </span>
                        </td>
                        <td class="td text-slate-500 whitespace-nowrap">
                            {{ $u->created_at->translatedFormat('d M Y') }}
                        </td>
                        <td class="td text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-secondary btn-sm p-1.5" title="Edit Akun">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                </a>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" data-confirm="Hapus akun {{ $u->name }}? Akses pengguna ini akan dicabut.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm p-1.5" title="Hapus Akun">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-empty icon="users" title="Tidak ada akun" message="Belum ada akun yang cocok dengan filter pencarian Anda." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="border-t border-slate-100 p-4">
            {{ $users->links('components.pagination') }}
        </div>
    @endif
</div>
@endsection
