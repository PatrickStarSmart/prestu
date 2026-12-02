@extends('layouts.app')

@section('title', __($product->name) . ' - ' . config('shop.name'))
@section('description', \Illuminate\Support\Str::limit(__($product->description), 150))

@section('content')
    @php $url = route('catalog.show', $product->id); @endphp

    <a href="{{ route('catalog.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; {{ __('Kembali ke katalog') }}</a>

    <div class="mt-4 grid md:grid-cols-2 gap-6">
        {{-- Galeri sebelum-sesudah (geser untuk membandingkan) --}}
        <div class="space-y-4">
            @include('catalog._before_after', ['source' => $product->image, 'caption' => null, 'name' => $product->name])
            @foreach ($product->images as $image)
                @include('catalog._before_after', ['source' => $image->before_src, 'caption' => $image->caption, 'name' => $product->name])
            @endforeach
        </div>

        {{-- Info utama --}}
        <div>
            <div class="flex gap-1 mb-1">
                @if ($product->is_new)<span class="bg-sky-500 text-white text-xs font-bold px-2 py-1 rounded">{{ __('Baru') }}</span>@endif
                @if ($product->is_featured)<span class="bg-amber-400 text-amber-950 text-xs font-bold px-2 py-1 rounded">{{ __('Terlaris') }}</span>@endif
            </div>
            <span class="text-sm text-emerald-700 font-medium">{{ __($product->category) }}</span>
            <h1 class="text-2xl font-bold mt-1">{{ __($product->name) }}</h1>
            <p class="text-3xl font-bold mt-3">{{ $product->formatted_price }}</p>

            <div class="mt-5 grid grid-cols-2 gap-2">
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="checkout" value="1">
                    <button type="submit"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg">
                        {{ __('Beli sekarang') }}
                    </button>
                </form>

                @include('catalog._cart-button', ['product' => $product])
            </div>

            <a href="{{ \App\Support\Whatsapp::link($product->whatsappOrderMessage()) }}" target="_blank" rel="noopener"
               class="mt-2 block text-center w-full border border-emerald-600 text-emerald-700 hover:bg-emerald-50 font-semibold py-3 rounded-lg">
                {{ __('Pesan via WhatsApp') }}
            </a>

            {{-- Tombol bagikan --}}
            <div class="mt-3 flex gap-2 text-sm">
                <button type="button" class="js-copy flex-1 border border-slate-300 rounded-lg py-2 hover:bg-slate-100"
                        data-url="{{ $url }}">{{ __('Salin link') }}</button>
                <a href="https://wa.me/?text={{ urlencode(__($product->name) . ' - ' . $url) }}" target="_blank" rel="noopener"
                   class="flex-1 text-center border border-slate-300 rounded-lg py-2 hover:bg-slate-100">{{ __('Bagikan ke WhatsApp') }}</a>
            </div>

            <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                <div class="bg-white border rounded-lg p-3"><dt class="text-slate-500">{{ __('Jumlah preset') }}</dt><dd class="font-semibold">{{ $product->preset_count }} {{ __('preset') }}</dd></div>
                <div class="bg-white border rounded-lg p-3"><dt class="text-slate-500">{{ __('Aplikasi') }}</dt><dd class="font-semibold">{{ __($product->supported_apps ?: '-') }}</dd></div>
                <div class="bg-white border rounded-lg p-3"><dt class="text-slate-500">{{ __('Format file') }}</dt><dd class="font-semibold">{{ __($product->file_format ?: '-') }}</dd></div>
                <div class="bg-white border rounded-lg p-3"><dt class="text-slate-500">{{ __('Ukuran file') }}</dt><dd class="font-semibold">{{ __($product->file_size ?: '-') }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- Deskripsi --}}
    <section class="mt-8">
        <h2 class="font-bold text-lg mb-2">{{ __('Deskripsi') }}</h2>
        <p class="text-slate-700 leading-relaxed">{!! nl2br(e(__($product->description ?: 'Belum ada deskripsi.'))) !!}</p>
    </section>

    {{-- Panduan pemasangan --}}
    <section class="mt-8 bg-white border rounded-xl p-5">
        <h2 class="font-bold text-lg mb-3">{{ __('Panduan pemasangan') }}</h2>
        @if ($product->install_guide)
            <p class="text-slate-700 leading-relaxed">{!! nl2br(e(__($product->install_guide))) !!}</p>
        @else
            @include('catalog._install')
        @endif
    </section>

    {{-- Testimoni --}}
    @if ($testimonials->isNotEmpty())
        <section class="mt-8">
            <h2 class="font-bold text-lg mb-3">{{ __('Kata pembeli') }}</h2>
            <div class="grid md:grid-cols-3 gap-4">
                @foreach ($testimonials as $t)
                    @include('catalog._testimonial', ['t' => $t])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Preset terkait --}}
    @if ($related->isNotEmpty())
        <section class="mt-10">
            <h2 class="font-bold text-lg mb-3">{{ __('Preset lain bergaya :category', ['category' => __($product->category)]) }}</h2>
            <div class="grid grid-cols-1 min-[480px]:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($related as $item)
                    @include('catalog._card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif
@endsection
