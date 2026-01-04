@extends('admin.crud.master.master_edit')
@section('content')
<div class="container">
<!-- ini form yang buat edit si produknya -->
    <form action="/produk/{{ $produk->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk"
                class="form-control"
                value="{{ $produk->nama_produk }}">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga"
                class="form-control"
                value="{{ $produk->harga }}">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok"
                class="form-control"
                value="{{ $produk->stok }}">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                <option value="makanan" {{ $produk->kategori == 'makanan' ? 'selected' : '' }}>Makanan</option>
                <option value="minuman" {{ $produk->kategori == 'minuman' ? 'selected' : '' }}>Minuman</option>
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection