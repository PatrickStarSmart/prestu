@extends('layouts.app')

@section('title', __('Keranjang') . ' - ' . config('shop.name'))

@section('content')
    <div class="flex items-center justify-between gap-3 mb-5">
        <h1 class="text-2xl font-bold">{{ __('Keranjang') }}</h1>
        <a href="{{ route('catalog.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; {{ __('Lanjut belanja') }}</a>
    </div>

    @if (empty($cart))
        <div class="bg-white border rounded-xl p-10 text-center">
            <p class="font-medium">{{ __('Keranjang Anda masih kosong.') }}</p>
            <p class="text-sm text-slate-500 mt-1">{{ __('Pilih preset favorit Anda di katalog.') }}</p>
            <a href="{{ route('catalog.index') }}"
               class="inline-block mt-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-lg">
                {{ __('Lihat katalog') }}
            </a>
        </div>
    @else
        <div class="grid md:grid-cols-3 gap-5 items-start">
            {{-- Daftar item --}}
            <div class="md:col-span-2 space-y-3">
                @foreach ($cart as $item)
                    <div class="bg-white border rounded-xl p-3 flex items-center gap-3">
                        <img src="{{ $item['image'] ?? '' }}" alt="{{ $item['name'] }}" width="96" height="72"
                             loading="lazy" class="w-24 h-20 rounded-lg object-cover bg-slate-200 shrink-0">

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('catalog.show', $item['id']) }}"
                               class="font-semibold block truncate hover:text-emerald-700">{{ __($item['name']) }}</a>
                            <p class="text-sm text-slate-500">{{ __('Paket preset foto') }}</p>
                        </div>

                        <p class="font-bold whitespace-nowrap">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>

                        <form action="{{ route('cart.remove', $item['id']) }}" method="POST" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:underline px-2 py-1"
                                    aria-label="{{ __('Hapus :name dari keranjang', ['name' => __($item['name'])]) }}">{{ __('Hapus') }}</button>
                        </form>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan --}}
            <aside class="bg-white border rounded-xl p-5">
                <h2 class="font-bold text-lg mb-3">{{ __('Ringkasan') }}</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">{{ __('Jumlah preset') }}</dt>
                        <dd class="font-medium">{{ count($cart) }} {{ count($cart) === 1 ? __('item') : __('items') }}</dd>
                    </div>
                    <div class="flex justify-between items-center border-t pt-3">
                        <dt class="font-semibold">{{ __('Total') }}</dt>
                        <dd class="text-xl font-bold">Rp {{ number_format($total, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <a href="{{ route('checkout.create') }}"
                   class="mt-4 block text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg">
                    {{ __('Lanjut ke pembayaran') }}
                </a>
                <p class="text-xs text-slate-500 mt-3 text-center">
                    {{ __('Anda bisa membeli tanpa membuat akun.') }}
                </p>
            </aside>
        </div>
    @endif
@endsection
