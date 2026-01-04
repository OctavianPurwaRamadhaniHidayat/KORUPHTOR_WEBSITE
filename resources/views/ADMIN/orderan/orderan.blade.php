@extends('admin.orderan.master.master_orderan')
@section('content')

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama User</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach ($orders as $order)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $order->user->name ?? '-' }}</td> <!-- Ambil nama user -->
        <td>Rp {{ number_format($order->total_harga) }}</td>
        <td>{{ $order->status }}</td>
        <td>
            <form action="/admin/orders/{{ $order->id }}/status" method="POST">
                @csrf
                @method('PUT')

                <select name="status">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <button type="submit">Ubah</button>
            </form>
        </td>
    </tr>
    @endforeach
    <a href="/dashboard_admin" class="btn btn-success btn-sm"
        onclick="return confirm('Yakin ubah status order ini?')">Kembali
    </a>

</table>

@endsection