@props([
    'options' => [],
    'name' => null,
    'bindName' => null,
    'value' => '',
    'id' => null,
    'placeholder' => '-- Pilih --',
    'searchPlaceholder' => 'Ketik untuk mencari...',
    'required' => false,
    'hasError' => false,
    'size' => 'md',
])

@php
    $inputSize = $size === 'sm' ? 'py-2 text-xs' : 'py-2.5 text-sm';
@endphp

<div
    x-data="{
        open: false,
        search: '',
        value: @js((string) $value),
        options: @js(array_values($options)),
        highlighted: 0,
        get filtered() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.options;
            return this.options.filter(o =>
                o.label.toLowerCase().includes(q) ||
                (o.sub && o.sub.toLowerCase().includes(q))
            );
        },
        get selectedOption() {
            return this.options.find(o => String(o.value) === String(this.value)) || null;
        },
        choose(opt) {
            this.value = String(opt.value);
            this.open = false;
            this.search = '';
        },
        clear() {
            this.value = '';
            this.search = '';
        },
        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.highlighted = 0;
                this.$nextTick(() => this.$refs.searchInput?.focus());
            }
        }
    }"
    x-modelable="value"
    {{ $attributes->merge(['class' => 'relative']) }}
    @click.outside="open = false"
    @keydown.escape.window="open = false"
>
    {{-- Hidden input untuk submit form & validasi required --}}
    <input
        type="text"
        @if($bindName) :name="{{ $bindName }}" @elseif($name) name="{{ $name }}" @endif
        @if($id) id="{{ $id }}" @endif
        :value="value"
        @if($required) required @endif
        tabindex="-1"
        aria-hidden="true"
        class="pointer-events-none absolute bottom-0 left-1/2 h-px w-px -translate-x-1/2 opacity-0"
    >

    {{-- Trigger button --}}
    <button
        type="button"
        @click="toggle()"
        class="input flex items-center justify-between gap-2 text-left {{ $inputSize }} {{ $hasError ? 'border-rose-500' : '' }}"
        :aria-expanded="open.toString()"
    >
        <span class="min-w-0 flex-1 truncate">
            <template x-if="selectedOption">
                <span class="text-slate-800">
                    <span class="font-medium" x-text="selectedOption.label"></span>
                    <template x-if="selectedOption.sub">
                        <span class="ml-1 text-xs text-slate-400" x-text="'(' + selectedOption.sub + ')'"></span>
                    </template>
                </span>
            </template>
            <template x-if="!selectedOption">
                <span class="text-slate-400">{{ $placeholder }}</span>
            </template>
        </span>

        <span class="flex shrink-0 items-center gap-1 text-slate-400">
            <template x-if="value && !{{ $required ? 'true' : 'false' }}">
                <span @click.stop="clear()" class="rounded p-0.5 hover:bg-slate-100 hover:text-slate-600" title="Hapus pilihan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </span>
            </template>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </span>
    </button>

    {{-- Dropdown panel --}}
    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.100ms
        class="absolute z-30 mt-1.5 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg"
    >
        <div class="border-b border-slate-100 p-2">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input
                    x-ref="searchInput"
                    x-model="search"
                    @input="highlighted = 0"
                    @keydown.arrow-down.prevent="highlighted = Math.min(highlighted + 1, filtered.length - 1)"
                    @keydown.arrow-up.prevent="highlighted = Math.max(highlighted - 1, 0)"
                    @keydown.enter.prevent="if (filtered[highlighted]) choose(filtered[highlighted])"
                    type="text"
                    placeholder="{{ $searchPlaceholder }}"
                    class="w-full rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none"
                >
            </div>
        </div>

        <ul class="max-h-60 overflow-y-auto py-1 text-xs">
            <template x-if="filtered.length === 0">
                <li class="px-3 py-4 text-center text-slate-400">Tidak ada hasil yang cocok.</li>
            </template>
            <template x-for="(opt, i) in filtered" :key="opt.value">
                <li>
                    <button
                        type="button"
                        @click="choose(opt)"
                        @mouseenter="highlighted = i"
                        class="flex w-full items-center justify-between gap-2 px-3 py-2 text-left transition"
                        :class="{
                            'bg-emerald-50 text-emerald-800 font-semibold': String(value) === String(opt.value),
                            'bg-slate-50': highlighted === i && String(value) !== String(opt.value),
                        }"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-slate-800" x-text="opt.label"></p>
                            <template x-if="opt.sub">
                                <p class="truncate text-[11px] text-slate-400" x-text="opt.sub"></p>
                            </template>
                        </div>
                        <template x-if="String(value) === String(opt.value)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </template>
                    </button>
                </li>
            </template>
        </ul>
    </div>
</div>
