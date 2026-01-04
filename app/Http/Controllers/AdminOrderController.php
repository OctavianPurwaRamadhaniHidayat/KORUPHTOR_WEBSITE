<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;


class AdminOrderController extends Controller
{
        public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orderan.orderan', compact('orders'));//buat nampilin orderan user
    }

    //untuk ganti status oleh admin
        public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status order diperbarui');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
