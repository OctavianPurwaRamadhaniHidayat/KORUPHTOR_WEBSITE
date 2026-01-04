@extends('user.order.master.master_order')

@section('content')
<h2>Pesanan Saya</h2>

@if($orders->isEmpty())
    <p>Belum ada pesanan.</p>
@else
<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Total Harga</th>
        <th>Status</th>
    </tr>
    @foreach($orders as $order)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>Rp {{ number_format($order->total_harga) }}</td>
        <td>
            @if($order->status == 'pending')
                <span class="badge bg-warning">Pending</span>
            @elseif($order->status == 'diproses')
                <span class="badge bg-primary">Diproses</span>
            @else
                <span class="badge bg-success">Selesai</span>
            @endif
        </td>
    </tr>
    @endforeach
</table>
@endif
@endsection
