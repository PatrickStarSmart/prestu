<p>Halo <strong>{{ $order->buyer_name }}</strong>,</p>
<p>Terima kasih! Pembayaran Anda untuk pesanan <strong>#{{ $order->order_number }}</strong> telah kami terima.</p>

<p>Berikut adalah daftar preset yang Anda beli beserta tautan unduhannya:</p>

<table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f8f9fa;">
            <th align="left">Nama Preset</th>
            <th align="right">Harga</th>
            <th align="center">Tautan Unduhan</th>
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
                        Download Preset
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<p style="margin-top: 20px;">Simpan email ini sebagai bukti pembelian jika Anda ingin mengunduh ulang file preset Anda di kemudian hari.</p>