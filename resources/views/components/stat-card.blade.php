@props(['label', 'value', 'icon', 'color' => 'slate', 'hint' => null, 'href' => null])
@php
    $tag = $href ? 'a' : 'div';
    $isNumeric = is_numeric($value);
@endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif class="stat-card-anim card group flex items-center gap-4 p-5 transition {{ $href ? 'hover:border-slate-300' : '' }}">
    <div class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-700 transition group-hover:bg-emerald-200/70">
        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
    </div>
    <div class="min-w-0">
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        <p class="text-2xl font-extrabold text-slate-800" @if($isNumeric) data-counter="{{ $value }}" @endif>{{ $value }}</p>
        @if($hint)<p class="truncate text-xs text-slate-400">{{ $hint }}</p>@endif
    </div>
</{{ $tag }}>