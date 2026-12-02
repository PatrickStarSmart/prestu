@extends('layouts.app')

@section('title', 'Instruksi pembayaran ' . $order->order_number)

@section('content')
    <a href="{{ route('checkout.pay', $order->access_token) }}"
       class="inline-block text-sm font-medium text-emerald-700 hover:underline mb-2">&larr; {{ __('Ubah metode pembayaran') }}</a>
    <h1 class="text-2xl font-bold mb-1">{{ __('Instruksi pembayaran') }}</h1>
    <p class="text-slate-600">{{ __('Nomor pesanan:') }} <strong>{{ $order->order_number }}</strong></p>
    <p class="text-slate-600 mb-5">{{ __('Metode pembayaran:') }} <strong>{{ __($method['label']) }}</strong></p>

    <div class="grid md:grid-cols-2 gap-6">
        {{-- Langkah 2: kode QRIS atau nomor tujuan sesuai metode yang dipilih --}}
        <div class="space-y-4">
            <div class="bg-white border rounded-xl p-4">
                @if ($methodKey === 'qris')
                    <p class="font-semibold mb-3">{{ __('Pindai kode QRIS di bawah ini') }}</p>
                    <div class="flex flex-col items-center gap-3 sm:flex-row sm:items-start">
                        <img src="{{ route('checkout.qris', $order->access_token) }}" alt="Kode QRIS pembayaran {{ $order->order_number }}"
                             width="512" height="512" class="h-44 w-44 shrink-0 rounded-lg border bg-white object-contain p-1">
                        <div class="text-sm text-slate-600 space-y-2">
                            <p>{{ __('Buka aplikasi mobile banking atau e-wallet yang mendukung QRIS, lalu pindai kode di samping.') }}</p>
                            <p>{{ __('Kode ini dibuat khusus untuk pesanan') }} <strong>{{ $order->order_number }}</strong>. {{ __('Pastikan nominal yang Anda bayar sama dengan total pesanan, yaitu') }} <strong>{{ $order->formatted_amount }}</strong>.</p>
                            <p>{{ __('Setelah pembayaran berhasil, tekan tombol') }} <strong>{{ __('Konfirmasi pembayaran berhasil') }}</strong> {{ __('agar pesanan dan tautan unduhan Anda diproses.') }}</p>
                        </div>
                    </div>
                @endif

                @isset($method['accounts'])
                    @php
                        $isVa         = $methodKey === 'virtual_account';
                        $firstChannel = array_key_first($method['accounts']);
                        $firstAccount = $method['accounts'][$firstChannel];
                    @endphp
                    <div class="rounded-lg border bg-slate-50 p-3" data-channel-group>
                        <p class="text-sm font-semibold text-slate-700">{{ __($isVa ? 'Pilih bank yang Anda gunakan' : 'Pilih dompet digital yang Anda gunakan') }}</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($method['accounts'] as $channel => $account)
                                <button type="button" data-channel="{{ $channel }}" title="{{ $channel }}"
                                        data-code="{{ $account['code'] }}" data-holder="{{ $account['holder'] }}"
                                        class="flex items-center rounded-lg border border-slate-300 bg-white px-2 py-1.5 hover:border-emerald-400">
                                    @isset($account['logo'])
                                        <img src="{{ asset($account['logo']) }}" alt="{{ $channel }}" class="h-6 w-auto">
                                    @else
                                        <span class="px-1 text-sm font-medium text-slate-700">{{ $channel }}</span>
                                    @endisset
                                </button>
                            @endforeach
                        </div>

                        <div class="mt-3 border-t pt-3">
                            <p class="text-xs text-slate-500">{{ __($isVa ? 'Nomor Virtual Account tujuan' : 'Nomor dompet digital tujuan') }}</p>
                            <p data-channel-code class="text-2xl font-bold tracking-wide text-slate-800">{{ $firstAccount['code'] }}</p>
                            <p data-channel-holder class="text-xs text-slate-500">{{ $firstChannel }} &middot; a/n {{ $firstAccount['holder'] }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <button type="button" data-channel-copy
                                        class="rounded-lg border border-emerald-600 px-3 py-1.5 text-sm font-medium text-emerald-700 hover:bg-emerald-50">{{ __('Salin nomor') }}</button>
                                <span class="text-xs text-slate-500">
                                    {{ $isVa
                                        ? __('Transfer tepat sebesar :amount ke nomor ini.', ['amount' => $order->formatted_amount])
                                        : __('Kirim pembayaran sebesar :amount ke nomor ini.', ['amount' => $order->formatted_amount]) }}
                                </span>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">{{ __('Nomor ini hanya untuk pesanan') }} <strong>{{ $order->order_number }}</strong>. {{ __('Setelah transfer berhasil, tekan tombol') }} <strong>{{ __('Konfirmasi pembayaran berhasil') }}</strong>.</p>
                        </div>
                    </div>
                @endisset

                <ol class="mt-4 list-decimal pl-5 text-sm text-slate-600 space-y-0.5 border-t pt-3">
                    @foreach ($method['steps'] as $step)<li>{{ $step }}</li>@endforeach
                </ol>
            </div>
        </div>

        {{-- Ringkasan & konfirmasi --}}
        <aside class="bg-white border rounded-xl p-5 h-fit">
            <h2 class="font-bold text-lg mb-3">{{ __('Ringkasan') }}</h2>
            <p class="font-semibold">{{ __($order->product_name) }}</p>
            <p class="text-sm text-slate-500">{{ $order->buyer_name }} &middot; {{ $order->buyer_email }}</p>
            <div class="border-t mt-4 pt-4 flex justify-between items-center mb-4">
                <span class="text-slate-600">{{ __('Total bayar') }}</span>
                <span class="text-2xl font-bold">{{ $order->formatted_amount }}</span>
            </div>

            <form method="POST" action="{{ route('checkout.simulate', $order->access_token) }}">
                @csrf
                <input type="hidden" name="method" value="{{ $methodKey }}">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg">
                    {{ __('Konfirmasi pembayaran berhasil') }}
                </button>
                @error('method')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </form>

            <a href="{{ \App\Support\Whatsapp::link($order->whatsappConfirmMessage()) }}" target="_blank" rel="noopener"
               class="mt-3 block text-center w-full border border-emerald-600 text-emerald-700 hover:bg-emerald-50 font-semibold py-2.5 rounded-lg text-sm">
                {{ __('Konfirmasi / tanya via WhatsApp') }}
            </a>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        // Pilih bank / dompet digital -> tampilkan nomor akun tujuan di bawahnya.
        document.querySelectorAll('[data-channel-group]').forEach(function (group) {
            var buttons  = group.querySelectorAll('[data-channel]');
            var codeEl   = group.querySelector('[data-channel-code]');
            var holderEl = group.querySelector('[data-channel-holder]');
            var copyBtn  = group.querySelector('[data-channel-copy]');

            var ACTIVE = ['border-emerald-600', 'bg-emerald-50', 'text-emerald-800', 'font-semibold'];
            var IDLE   = ['border-slate-300', 'bg-white', 'text-slate-700'];

            function select(btn) {
                buttons.forEach(function (b) {
                    b.classList.remove.apply(b.classList, ACTIVE);
                    b.classList.add.apply(b.classList, IDLE);
                    b.setAttribute('aria-pressed', 'false');
                });
                btn.classList.remove.apply(btn.classList, IDLE);
                btn.classList.add.apply(btn.classList, ACTIVE);
                btn.setAttribute('aria-pressed', 'true');
                codeEl.textContent = btn.dataset.code;
                holderEl.textContent = btn.dataset.channel + ' · ' + window.PresetStudioI18n.accountHolder + ' ' + btn.dataset.holder;
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () { select(btn); });
            });
            if (buttons.length) select(buttons[0]);

            if (copyBtn) {
                copyBtn.addEventListener('click', function () {
                    var done = function (label) {
                        copyBtn.textContent = label;
                        setTimeout(function () { copyBtn.textContent = window.PresetStudioI18n.copyNumber; }, 1500);
                    };
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(codeEl.textContent).then(function () { done(window.PresetStudioI18n.numberCopied); }, function () { done(window.PresetStudioI18n.copyManually); });
                    } else {
                        done(window.PresetStudioI18n.copyManually);
                    }
                });
            }
        });
    </script>
@endpush
