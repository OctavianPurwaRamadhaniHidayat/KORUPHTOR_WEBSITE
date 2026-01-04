<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function checkout()
{
    $cart = session('cart');

    if (!$cart) {
        return back()->with('error', 'Keranjang kosong');
    }

    $total = collect($cart)->sum(fn($i) => $i['harga'] * $i['qty']);

    $order = Order::create([
        'user_id' => Auth::id(),
        'total_harga' => $total,
        'status' => 'pending'
    ]);

    foreach ($cart as $produk_id => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'produk_id' => $produk_id,
            'qty' => $item['qty'],
            'harga' => $item['harga']
        ]);
    }

    session()->forget('cart');

    return redirect('/dashboard_user')->with('success', 'Pesanan terkirim');
}

public function myOrders()//untuk user melihat riwayat orderannya
{
    $orders = Order::where('user_id', auth()->id())
        ->latest()
        ->get();
    return view('user.order.order', compact('orders'));
}


}
