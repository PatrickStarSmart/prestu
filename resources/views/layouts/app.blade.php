<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('shop.name'))</title>
    <meta name="description" content="@yield('description', __(config('shop.tagline')))">

    <script>
        (() => {
            try {
                const preference = localStorage.getItem('presetstudio.theme') || 'system';
                const dark = preference === 'dark'
                    || (preference === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.dataset.theme = dark ? 'dark' : 'light';
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>
    {{-- Tailwind via CDN: cukup untuk tugas kuliah. Untuk produksi, pakai Vite + Tailwind build. --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body class="bg-slate-50 text-slate-800 antialiased" data-image-fallback="{{ asset('images/image-placeholder.svg') }}">
    @php
        $isAdmin  = auth()->check() && request()->routeIs('admin.*');
        $cartCount = count(session('cart', []));
        $presetStudioI18n = [
            'minCompare' => __('Pilih minimal :count preset', ['count' => 2]),
            'maxCompare' => __('Maksimal :count preset yang bisa dibandingkan. Hapus salah satu dulu.', ['count' => 3]),
            'removeFromCompare' => __('Hapus dari perbandingan'),
            'exampleResult' => __('Contoh hasil :name'),
            'cheapest' => __('Termurah'),
            'mostPresets' => __('Terbanyak'),
            'price' => __('Harga'),
            'style' => __('Gaya'),
            'presetCount' => __('Jumlah preset'),
            'apps' => __('Aplikasi yang didukung'),
            'fileFormat' => __('Format file'),
            'fileSize' => __('Ukuran file'),
            'preset' => __('preset'),
            'presets' => __('presets'),
            'buyNow' => __('Beli sekarang'),
            'linkCopied' => __('Link tersalin ✓'),
            'copyLinkPrompt' => __('Salin link berikut:'),
            'loadCatalogError' => __('Gagal memuat preset. Periksa koneksi lalu coba lagi.'),
            'numberCopied' => __('Tersalin'),
            'copyManually' => __('Salin manual'),
            'copyNumber' => __('Salin nomor'),
            'accountHolder' => __('a/n'),
        ];
    @endphp

    @if ($isAdmin)
        {{-- ===== Header ADMIN ===== --}}
        <header class="bg-slate-900 text-white sticky top-0 z-10">
            <div class="max-w-6xl mx-auto px-4 py-2 min-h-14 flex flex-wrap items-center justify-between gap-3">
                <span class="font-bold">{{ __('Admin') }}</span>
                <div class="flex flex-wrap items-center justify-end gap-3">
                    <nav class="flex items-center gap-3 text-sm font-medium overflow-x-auto">
                        <a href="{{ route('admin.products.index') }}" class="whitespace-nowrap hover:text-emerald-300 {{ request()->routeIs('admin.products.*') ? 'text-emerald-300' : '' }}">{{ __('Preset') }}</a>
                        <a href="{{ route('admin.orders.index') }}" class="whitespace-nowrap hover:text-emerald-300 {{ request()->routeIs('admin.orders.*') ? 'text-emerald-300' : '' }}">{{ __('Pesanan') }}</a>
                        <a href="{{ route('catalog.index') }}" target="_blank" class="whitespace-nowrap hover:text-emerald-300">{{ __('Lihat toko') }} ↗</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="whitespace-nowrap text-slate-300 hover:text-white">{{ __('Keluar') }}</button>
                        </form>
                    </nav>
                    @include('layouts._preferences')
                </div>
            </div>
        </header>
    @else
        {{-- ===== Header PUBLIK ===== --}}
        <header class="bg-white border-b sticky top-0 z-10">
            <div class="max-w-5xl mx-auto px-4 py-2 min-h-14 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('catalog.index') }}" class="font-bold text-emerald-700 text-lg shrink-0">{{ config('shop.name') }}</a>
                <div class="flex flex-wrap items-center justify-end gap-2">
                    <nav class="flex items-center gap-2 sm:gap-4 text-sm font-medium">
                        <a href="{{ route('catalog.index') }}" class="hover:text-emerald-700 {{ request()->routeIs('catalog.index') ? 'text-emerald-700' : '' }}">{{ __('Katalog') }}</a>
                        <a href="{{ route('catalog.info') }}" class="hover:text-emerald-700 {{ request()->routeIs('catalog.info') ? 'text-emerald-700' : '' }}">{{ __('Cara Beli') }}</a>
                        <a href="{{ route('cart.index') }}" class="relative hover:text-emerald-700 {{ request()->routeIs('cart.*', 'checkout.*') ? 'text-emerald-700' : '' }}">
                            {{ __('Keranjang') }}
                            @if ($cartCount > 0)
                                <span class="ml-0.5 inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-emerald-600 text-white text-xs font-bold align-middle">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </nav>
                    @include('layouts._preferences')
                </div>
            </div>
        </header>
    @endif

    <main class="{{ $isAdmin ? 'max-w-6xl' : 'max-w-5xl' }} mx-auto px-4 py-6">
        {{-- Pesan dari controller (success / info / error / status) --}}
        @foreach (['success' => 'emerald', 'status' => 'emerald', 'info' => 'sky', 'error' => 'red'] as $type => $color)
            @if (session($type))
                <div class="mb-4 rounded-lg border px-4 py-3 border-{{ $color }}-200 bg-{{ $color }}-50 text-{{ $color }}-800"
                     role="{{ $type === 'error' ? 'alert' : 'status' }}">
                    {{ __(session($type)) }}
                </div>
            @endif
        @endforeach

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-700 px-4 py-3" role="alert">
                <ul class="list-disc pl-5 space-y-0.5 text-sm">
                    @foreach ($errors->all() as $message)
                        <li>{{ __($message) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @unless ($isAdmin)
        <footer class="border-t bg-white mt-10">
            <div class="max-w-5xl mx-auto px-4 py-6 text-sm text-slate-500 text-center">
                &copy; {{ date('Y') }} {{ config('shop.name') }}. {{ __('Pembayaran aman diproses payment gateway.') }}
            </div>
        </footer>

        <script src="{{ asset('js/catalog.js') }}" defer></script>
        <script src="{{ asset('js/before-after.js') }}" defer></script>

        @if (request()->routeIs('catalog.index', 'catalog.show'))
            {{-- Bar & modal bandingkan produk hanya pada halaman katalog dan detail preset. --}}
            @include('catalog._compare')
            <script src="{{ asset('js/compare.js') }}" defer></script>
        @endif
    @endunless

    <script src="{{ asset('js/image-fallback.js') }}" defer></script>
    <script>
        window.PresetStudioI18n = @json($presetStudioI18n);
    </script>
    <script src="{{ asset('js/preferences.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
