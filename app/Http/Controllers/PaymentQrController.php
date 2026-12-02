<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\PaymentQr;
use Illuminate\Http\Response;

class PaymentQrController extends Controller
{
    /** Gambar pola QR demo; bukan kode QRIS yang dapat dipindai atau digunakan untuk pembayaran. */
    public function __invoke(string $token): Response
    {
        abort_unless(config('shop.payment_driver') === 'simulation', 404);

        $order = Order::where('access_token', $token)
            ->where('status', Order::PENDING)
            ->firstOrFail();

        return response(PaymentQr::svg($order->access_token . '|' . $order->order_number), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
