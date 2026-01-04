<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class KeranjangController extends Controller
{
    public function add($id)
    {
        $produk = Produk::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'nama' => $produk->nama_produk,
                'harga' => $produk->harga,
                'qty' => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect('/keranjang')->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function index()
    {
        return view('user.keranjang.keranjang');
    }
}
