@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'message' => null])
<div class="flex flex-col items-center justify-center px-6 py-14 text-center">
    <div class="mb-4 grid h-16 w-16 place-items-center rounded-xl bg-slate-100 text-slate-400">
        <i data-lucide="{{ $icon }}" class="h-8 w-8"></i>
    </div>
    <p class="font-semibold text-slate-700">{{ $title }}</p>
    @if($message)<p class="mt-1 max-w-sm text-sm text-slate-500">{{ $message }}</p>@endif
    {{ $slot }}
</div>
