@props(['label', 'value', 'icon', 'color' => 'emerald', 'hint' => null, 'href' => null])
@php
    $c = [
        'emerald' => 'from-emerald-500 to-teal-500 shadow-emerald-500/30',
        'sky' => 'from-sky-500 to-blue-500 shadow-sky-500/30',
        'amber' => 'from-amber-400 to-orange-500 shadow-amber-500/30',
        'rose' => 'from-rose-500 to-pink-500 shadow-rose-500/30',
        'violet' => 'from-violet-500 to-purple-500 shadow-violet-500/30',
    ][$color];
    $tag = $href ? 'a' : 'div';
    $isNumeric = is_numeric($value);
@endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif class="stat-card-anim card group flex items-center gap-4 p-5 transition {{ $href ? 'hover:-translate-y-0.5 hover:shadow-md' : '' }}">
    <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br {{ $c }} text-white shadow-lg transition duration-300 group-hover:scale-105">
        <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
    </div>
    <div class="min-w-0">
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        <p class="text-2xl font-extrabold text-slate-800" @if($isNumeric) data-counter="{{ $value }}" @endif>{{ $value }}</p>
        @if($hint)<p class="truncate text-xs text-slate-400">{{ $hint }}</p>@endif
    </div>
</{{ $tag }}>