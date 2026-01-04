@extends('user.keranjang.master.master_keranjang')

@section('content')
<h3>Keranjang Saya</h3>

@if(session('cart') && count(session('cart')) > 0)
<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Qty</th>
        <th>Harga Satuan</th>
        <th>Subtotal</th>
    </tr>

    @php $total = 0; @endphp

    @foreach(session('cart') as $key => $item)
    @php $subtotal = $item['harga'] * $item['qty']; @endphp
    @php $total += $subtotal; @endphp
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item['nama'] }}</td>
        <td>{{ $item['qty'] }}</td>
        <td>Rp {{ number_format($item['harga']) }}</td>
        <td>Rp {{ number_format($subtotal) }}</td>
    </tr>
    @endforeach

    <tr>
        <td colspan="4" style="text-align:right;"><strong>Total:</strong></td>
        <td><strong>Rp {{ number_format($total) }}</strong></td>
    </tr>
</table>

<form action="/checkout" method="POST" class="mt-3">
    @csrf
    <button class="btn btn-primary">Checkout</button>
</form>

@else
<p>Keranjang kosong</p>
@endif
@endsection
