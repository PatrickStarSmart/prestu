@extends('layouts.app')

@section('title', __('Checkout') . ' - ' . config('shop.name'))

@section('content')
    <div class="flex items-center justify-between gap-3 mb-5">
        <h1 class="text-2xl font-bold">Checkout</h1>
        <a href="{{ route('cart.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; {{ __('Ubah keranjang') }}</a>
    </div>

    <div class="grid md:grid-cols-5 gap-5 items-start">
        {{-- Data pembeli --}}
        <section class="md:col-span-3 bg-white border rounded-xl p-5">
            <h2 class="font-bold text-lg mb-1">{{ __('Informasi pembeli') }}</h2>
            <p class="text-sm text-slate-500 mb-4">{{ __('Tidak perlu membuat akun. Cukup isi data di bawah.') }}</p>

            <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="buyer_name" class="block text-sm font-medium mb-1">{{ __('Nama lengkap') }}</label>
                    <input type="text" name="buyer_name" id="buyer_name" required maxlength="255"
                           value="{{ old('buyer_name') }}" autocomplete="name"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('buyer_name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="buyer_email" class="block text-sm font-medium mb-1">{{ __('Alamat email') }}</label>
                    <input type="email" name="buyer_email" id="buyer_email" required maxlength="255"
                           value="{{ old('buyer_email') }}" autocomplete="email"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <p class="text-xs text-slate-500 mt-1">{{ __('Tautan unduhan preset dikirim ke email ini setelah pembayaran berhasil.') }}</p>
                    @error('buyer_email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg">
                    {{ __('Lanjut ke pembayaran') }}
                </button>
            </form>
        </section>

        {{-- Ringkasan pesanan --}}
        <aside class="md:col-span-2 bg-white border rounded-xl p-5">
            <h2 class="font-bold text-lg mb-3">{{ __('Ringkasan pesanan') }}</h2>

            <ul class="divide-y text-sm">
                @foreach ($cart as $item)
                    <li class="py-2.5 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium truncate">{{ $item['name'] }}</p>
                            <p class="text-slate-500">{{ __('Paket preset foto') }}</p>
                        </div>
                        <span class="font-medium whitespace-nowrap">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="border-t mt-3 pt-3 flex justify-between items-center">
                <span class="font-semibold">{{ __('Total') }}</span>
                <span class="text-xl font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </aside>
    </div>
@endsection
