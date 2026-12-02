<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** Halaman keranjang. */
    public function index()
    {
        $cart  = session()->get('cart', []);
        $total = array_sum(array_column($cart, 'price'));

        return view('cart.index', compact('cart', 'total'));
    }

    /** Tambah satu preset ke keranjang. */
    public function add(Request $request, Product $product)
    {
        $alreadyInCart = $this->putInCart($product);

        // Tombol "Beli sekarang" memakai form yang sama, lalu langsung ke checkout.
        if ($request->boolean('checkout')) {
            return redirect()->route('checkout.create');
        }

        return back()->with(
            'success',
            $alreadyInCart
                ? "{$product->name} sudah ada di keranjang Anda."
                : "{$product->name} ditambahkan ke keranjang."
        );
    }

    /** "Beli sekarang" dari tabel perbandingan: masukkan ke keranjang lalu ke checkout. */
    public function buyNow(Product $product)
    {
        $this->putInCart($product);

        return redirect()->route('checkout.create');
    }

    /** Hapus satu preset dari keranjang. */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Preset dihapus dari keranjang.');
    }

    /** Simpan preset ke session (data & harga diambil dari database, bukan dari browser). */
    private function putInCart(Product $product): bool
    {
        $cart   = session()->get('cart', []);
        $exists = isset($cart[$product->id]);

        $cart[$product->id] = [
            'id'    => $product->id,
            'name'  => $product->name,
            'price' => (int) $product->price,
            'image' => $product->image,
        ];

        session()->put('cart', $cart);

        return $exists;
    }
}
