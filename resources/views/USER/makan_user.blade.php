@extends('user.master_user.master_minumMakan_user')
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@section('content')
<!-- untuk searchbar  -->
<form method="GET" action="">
    <div class="row mb-4">
        <div class="col-md-6">
            <input type="text"
                name="search"
                class="form-control"
                placeholder="Cari apa maumu..."
                value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Cari</button>
        </div>
    </div>
</form>
<!-- ini juga buat search bar kalau yang di cari gak ada -->
@if($produk->isEmpty())
    <div class="alert alert-warning">
        Menu tidak ditemukan
    </div>
@endif
    <section class="page-section bg-light" id="portfolio">
        <!-- style ini biar samas semua ukuran gambarnya, biar rapih -->
    <style>
        .menu_gambar{
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
    <div class="d-flex justify-content-between align-items-center mb-4">
    <div class="row">
        @foreach ($produk as $item)
            <div class="col-lg-4 col-sm-6 mb-4">
                <div class="portfolio-item">
                    <img class="menu_gambar img-fluid"
                        src="{{ asset('asset/img/'.$item->gambar) }}"
                        alt="{{ $item->nama_produk }}">

                    <div class="portfolio-caption">
                        <div class="portfolio-caption-heading">{{ $item->nama_produk }}</div>
                        <div class="portfolio-caption-heading">{{ $item->deskripsi }}</div>
                        <div class="portfolio-caption-heading">Stok : {{ $item->stok }}</div>
                        <div class="text-muted">Rp {{ number_format($item->harga) }}</div>
                        <form action="/keranjang/add/{{ $item->id }}" method="POST">
                            @csrf
                                <button class="btn btn-success btn-sm">
                                        + Keranjang
                                </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    </section>
@endsection