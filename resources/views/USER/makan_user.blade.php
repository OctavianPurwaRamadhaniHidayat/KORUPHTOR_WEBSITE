@extends('user.master_user.master_minumMakan_user')
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@section('content')
    <section class="page-section bg-light" id="portfolio">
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