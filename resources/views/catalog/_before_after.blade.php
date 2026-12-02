{{-- Slider sebelum-sesudah. Variabel: $source (URL foto sumber), $caption, dan $name. --}}
@php
    $presetStyle = \App\Support\PresetStyle::forProduct($name);
    $previewFilter = \App\Support\PresetStyle::previewFilter($presetStyle);
@endphp
<figure>
    <div class="js-compare relative overflow-hidden rounded-xl border bg-slate-200 select-none cursor-ew-resize"
         style="--pos:50%; touch-action:pan-y"
         data-preset-style="{{ $presetStyle ?? 'unmapped' }}"
         role="slider" tabindex="0" aria-label="{{ __('Geser untuk membandingkan sebelum dan sesudah preset :name', ['name' => __($name)]) }}"
         aria-valuemin="0" aria-valuemax="100" aria-valuenow="50">

        <img src="{{ $source }}" alt="{{ __('Foto asli :name', ['name' => __($name)]) }}" loading="lazy" draggable="false"
             class="block w-full aspect-[4/3] object-cover">

        <img src="{{ $source }}" alt="{{ __('Pratinjau efek preset :name', ['name' => __($name)]) }}" loading="lazy" draggable="false"
             class="absolute inset-0 w-full h-full object-cover"
             style="clip-path: inset(0 0 0 var(--pos)); filter: {{ $previewFilter }}">

        <span class="absolute top-2 left-2 bg-black/60 text-white text-xs px-2 py-1 rounded">{{ __('Sebelum After') }}</span>
        <span class="absolute top-2 right-2 bg-black/60 text-white text-xs px-2 py-1 rounded">{{ __('Setelah Before') }}</span>

        {{-- Garis & pegangan --}}
        <div class="absolute inset-y-0 w-0.5 bg-white shadow pointer-events-none" style="left:var(--pos)">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-sm text-slate-700">↔</div>
        </div>
    </div>
    @if ($caption)
        <figcaption class="text-sm text-slate-500 mt-1">{{ __($caption) }}</figcaption>
    @endif
    <p class="text-xs text-slate-500 mt-1">{{ __('Pratinjau visual; hasil di Lightroom dapat berbeda sesuai foto.') }}</p>
</figure>
