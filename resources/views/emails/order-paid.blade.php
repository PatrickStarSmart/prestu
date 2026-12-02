<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<body style="font-family: Arial, sans-serif; color:#1e293b; line-height:1.5;">
    <p>{{ __('Halo :name,', ['name' => $order->buyer_name]) }}</p>
<p>{{ __('Terima kasih! Pembayaran Anda untuk pesanan #:order telah kami terima.', ['order' => $order->order_number]) }}</p>

<p>{{ __('Berikut adalah daftar preset yang Anda beli beserta tautan unduhannya:') }}</p>

<table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f8f9fa;">
            <th align="left">{{ __('Nama Preset') }}</th>
            <th align="right">{{ __('Harga') }}</th>
            <th align="center">{{ __('Tautan Unduhan') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product->name ?? $order->product_name }}</td>
                <td align="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td align="center">
                    <a href="{{ route('download.item', ['order' => $order->order_number, 'item' => $item->id]) }}"
                       style="display: inline-block; padding: 6px 12px; background-color: #0d6efd; color: #ffffff; text-decoration: none; border-radius: 4px;">
                        {{ __('Download Preset') }}
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<p style="margin-top: 20px;">{{ __('Simpan email ini sebagai bukti pembelian jika Anda ingin mengunduh ulang file preset Anda di kemudian hari.') }}</p>
@if ($forSeller)
    <h2>{{ __('Pesanan baru sudah dibayar') }}</h2>
    <p>
        {{ __('Nomor pesanan:') }} <strong>{{ $order->order_number }}</strong><br>
        {{ __('Preset:') }} {{ $order->product_name }}<br>
        {{ __('Total:') }} {{ $order->formatted_amount }}<br>
        {{ __('Pembeli:') }} {{ $order->buyer_name }} ({{ $order->buyer_email }})<br>
        {{ __('Metode:') }} {{ $order->payment_method ?: '-' }}
    </p>
@else
    <h2>{{ __('Pembayaran berhasil, terima kasih :name!', ['name' => $order->buyer_name]) }}</h2>
    <p>
        {{ __('Nomor pesanan:') }} <strong>{{ $order->order_number }}</strong><br>
        {{ __('Preset:') }} {{ $order->product_name }}<br>
        {{ __('Total:') }} {{ $order->formatted_amount }}
    </p>
    <p><a href="{{ $order->downloadUrl() }}" style="background:#059669;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;">{{ __('Unduh preset') }}</a></p>
    <p>{{ __('Link berlaku sampai') }} {{ $order->download_expires_at->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}.<br>
       {{ __('Panduan pemasangan ada di halaman pesanan:') }} <a href="{{ route('checkout.success', $order->access_token) }}">{{ route('checkout.success', $order->access_token) }}</a></p>
@endif
</body>
</html>
