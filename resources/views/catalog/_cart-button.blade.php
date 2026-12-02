@php
    $cart = session('cart', []);
    $isAdded = isset($cart[$product->id]);
@endphp

@if ($isAdded)
    <a href="{{ route('cart.index') }}"
       class="block w-full rounded-lg border border-emerald-600 bg-emerald-50 px-3 py-2 text-center text-sm font-semibold text-emerald-700 hover:bg-emerald-100"
       aria-label="{{ __('Buka keranjang') }}">
        <span aria-hidden="true">✓</span> {{ __('Ditambahkan ke keranjang') }}
    </a>
@else
    <form action="{{ route('cart.add', $product->id) }}" method="POST">
        @csrf
        <button type="submit"
                class="w-full border border-emerald-600 text-emerald-700 hover:bg-emerald-50 font-semibold py-2 rounded-lg transition">
            {{ __('+ Keranjang') }}
        </button>
    </form>
@endif
