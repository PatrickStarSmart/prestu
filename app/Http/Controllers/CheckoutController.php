<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    /** Form isi nama & email untuk seluruh isi keranjang. */
    public function create()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('info', 'Keranjang Anda masih kosong.');
        }

        $total = array_sum(array_column($cart, 'price'));

        return view('checkout.create', compact('cart', 'total'));
    }

    /** Simpan pesanan multi-item lalu arahkan ke halaman pembayaran. */
    public function store(Request $request, MidtransService $midtrans)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('info', 'Keranjang Anda masih kosong.');
        }

        $validated = $request->validate([
            'buyer_name'  => ['required', 'string', 'max:255'],
            'buyer_email' => ['required', 'email', 'max:255'],
        ]);

        // Harga & ketersediaan diambil ulang dari database agar tidak bisa dimanipulasi.
        $products = Product::active()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        if ($products->count() !== count($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Salah satu preset di keranjang sudah tidak tersedia. Silakan periksa keranjang Anda.');
        }

        $items = $products->map(fn (Product $product) => [
            'product_id' => $product->id,
            'price'      => (int) $product->price,
            'name'       => $product->name,
        ])->values();

        $total = $items->sum('price');
        $first = $items->first();

        $order = DB::transaction(function () use ($validated, $items, $total, $first) {
            $order = Order::create([
                'order_number'  => 'INV-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                'access_token'  => Str::random(40),
                'product_id'    => $first['product_id'],
                'product_name'  => $items->count() === 1
                    ? $first['name']
                    : $first['name'] . ' + ' . ($items->count() - 1) . ' preset lain',
                'buyer_name'    => $validated['buyer_name'],
                'buyer_email'   => $validated['buyer_email'],
                'locale'        => app()->getLocale(),
                'amount'        => $total,
                'status'        => Order::PENDING,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'price'      => $item['price'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('checkout.pay', $order->access_token);
    }

    /** Halaman pembayaran (simulasi atau Midtrans Snap). */
    public function pay(string $token, MidtransService $midtrans)
    {
        $order = Order::where('access_token', $token)->with('items.product')->firstOrFail();

        if ($order->status !== Order::PENDING) {
            return redirect()->route('checkout.success', $order->access_token);
        }

        $driver    = config('shop.payment_driver') === 'midtrans' ? 'midtrans' : 'simulation';
        $methods   = config('shop.payment_methods');
        $snapToken = null;
        $snapJsUrl = null;
        $error     = null;

        if ($driver === 'midtrans') {
            try {
                $snapToken = $midtrans->snapToken($order);
                $snapJsUrl = $midtrans->snapJsUrl();
            } catch (\Throwable $e) {
                report($e);
                $error = 'Gagal menghubungi payment gateway. Silakan coba lagi atau konfirmasi lewat WhatsApp.';
            }
        }

        return view('checkout.pay', compact('order', 'driver', 'methods', 'snapToken', 'snapJsUrl', 'error'));
    }

    /** Detail metode pembayaran hanya tersedia untuk checkout simulasi. */
    public function instructions(Request $request, string $token)
    {
        abort_unless(config('shop.payment_driver') === 'simulation', 404);

        $order = Order::where('access_token', $token)->firstOrFail();

        if ($order->status !== Order::PENDING) {
            return redirect()->route('checkout.success', $token);
        }

        $methods = config('shop.payment_methods');
        $methodKey = (string) $request->query('method', '');

        if (! array_key_exists($methodKey, $methods)) {
            return redirect()->route('checkout.pay', $token);
        }

        return view('checkout.pay-detail', [
            'order' => $order,
            'methodKey' => $methodKey,
            'method' => $methods[$methodKey],
        ]);
    }

    /** Konfirmasi pembayaran pada mode simulasi. */
    public function simulate(Request $request, string $token)
    {
        abort_unless(config('shop.payment_driver') === 'simulation', 404);

        $order = Order::where('access_token', $token)->firstOrFail();

        if ($order->status !== Order::PENDING) {
            return redirect()->route('checkout.success', $order->access_token);
        }

        $validated = $request->validate([
            'method' => ['required', Rule::in(array_keys(config('shop.payment_methods')))],
        ]);

        $order->markAsPaid($validated['method']);

        return redirect()->route('checkout.success', $order->access_token);
    }

    /** Status pesanan setelah pembayaran. */
    public function success(string $token, MidtransService $midtrans)
    {
        $order = Order::where('access_token', $token)->with('items.product')->firstOrFail();

        // Untuk driver Midtrans, tanyakan status langsung ke server (webhook bisa terlambat di localhost).
        if ($order->status === Order::PENDING && config('shop.payment_driver') === 'midtrans') {
            $midtrans->syncStatus($order);
            $order->refresh();
        }

        return view('checkout.success', compact('order'));
    }
}
