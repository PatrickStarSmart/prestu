@extends('layouts.app')

@section('title', 'Pembayaran ' . $order->order_number)

@section('content')
    <h1 class="text-2xl font-bold mb-1">{{ __('Pembayaran') }}</h1>
    <p class="text-slate-600 mb-5">{{ __('Nomor pesanan:') }} <strong>{{ $order->order_number }}</strong></p>

    @if ($error)
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">{{ __($error) }}</div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">
        {{-- Pilih metode pembayaran --}}
        <div class="space-y-4">
            @if ($driver === 'simulation')
                <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-lg p-3 text-sm">
                    {{ __('Pilih metode pembayaran yang paling nyaman untuk Anda, lalu tekan') }} <strong>{{ __('Lanjut ke pembayaran') }}</strong>.
                    {{ __('Kode QRIS atau nomor tujuan akan muncul di halaman berikutnya.') }}
                </div>

                <form id="method-form" method="GET" action="{{ route('checkout.instructions', $order->access_token) }}" class="space-y-3">
                    @foreach ($methods as $key => $method)
                        <div class="bg-white border rounded-xl p-4 has-[:checked]:border-emerald-600 has-[:checked]:ring-1 has-[:checked]:ring-emerald-600">
                            <label class="flex items-center gap-2 font-semibold cursor-pointer">
                                <input type="radio" name="method" value="{{ $key }}" {{ $loop->first ? 'checked' : '' }} required>
                                {{ __($method['label']) }}
                            </label>
                            <ol class="list-decimal pl-9 text-sm text-slate-600 mt-2 space-y-0.5">
                                @foreach ($method['steps'] as $step)<li>{{ __($step) }}</li>@endforeach
                            </ol>
                        </div>
                    @endforeach
                    @error('method')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </form>
            @else
                @foreach ($methods as $method)
                    <details class="bg-white border rounded-xl p-4" {{ $loop->first ? 'open' : '' }}>
                        <summary class="font-semibold cursor-pointer">{{ __($method['label']) }}</summary>
                        <ol class="list-decimal pl-5 text-sm text-slate-600 mt-2 space-y-0.5">
                            @foreach ($method['steps'] as $step)<li>{{ __($step) }}</li>@endforeach
                        </ol>
                    </details>
                @endforeach
            @endif
        </div>

        {{-- Ringkasan & tombol lanjut --}}
        <aside class="bg-white border rounded-xl p-5 h-fit">
            <h2 class="font-bold text-lg mb-3">{{ __('Ringkasan') }}</h2>
            <ul class="divide-y text-sm">
                @forelse ($order->items as $item)
                    <li class="py-2 flex justify-between gap-3">
                        <span class="min-w-0 truncate">{{ __($item->product->name ?? $order->product_name) }}</span>
                        <span class="whitespace-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="py-2 flex justify-between gap-3">
                        <span>{{ __($order->product_name) }}</span>
                        <span class="whitespace-nowrap">Rp {{ number_format($order->amount, 0, ',', '.') }}</span>
                    </li>
                @endforelse
            </ul>
            <p class="text-sm text-slate-500 mt-2">{{ $order->buyer_name }} · {{ $order->buyer_email }}</p>
            <div class="border-t mt-4 pt-4 flex justify-between items-center mb-4">
                <span class="text-slate-600">{{ __('Total bayar') }}</span>
                <span class="text-2xl font-bold">{{ $order->formatted_amount }}</span>
            </div>

            @if ($driver === 'simulation')
                <button type="submit" form="method-form" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg">
                    {{ __('Lanjut ke pembayaran') }}
                </button>
            @elseif ($snapToken)
                <button type="button" id="pay-button" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg">
                    {{ __('Pilih metode & bayar') }}
                </button>
            @endif

            <a href="{{ \App\Support\Whatsapp::link($order->whatsappConfirmMessage()) }}" target="_blank" rel="noopener"
               class="mt-3 block text-center w-full border border-emerald-600 text-emerald-700 hover:bg-emerald-50 font-semibold py-2.5 rounded-lg text-sm">
                {{ __('Konfirmasi / tanya via WhatsApp') }}
            </a>
        </aside>
    </div>
@endsection

@push('scripts')
    @if ($driver === 'midtrans' && $snapToken)
        <script src="{{ $snapJsUrl }}" data-client-key="{{ config('shop.midtrans.client_key') }}"></script>
        <script>
            // Pesanan baru dianggap lunas setelah server menerima notifikasi Midtrans,
            // jadi semua hasil (sukses/pending) diarahkan ke halaman status pesanan.
            const successUrl = @json(route('checkout.success', $order->access_token));
            document.getElementById('pay-button').addEventListener('click', () => {
                window.snap.pay(@json($snapToken), {
                    onSuccess: () => (window.location.href = successUrl),
                    onPending: () => (window.location.href = successUrl),
                    onError: () => alert(@json(__('Pembayaran gagal. Silakan coba lagi.'))),
                    onClose: () => {},
                });
            });
        </script>
    @endif
@endpush
