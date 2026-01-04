@extends('admin.master_admin.master_minumMakan_admin')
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

    <a href="/tambah" class="btn btn-primary">
    + Tambah Produk
    </a>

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
                    </div>

                    <!-- TOMBOL EDIT & HAPUS -->
                    <div class="mt-2 text-center">
                        <a href="/produk/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                        <form action="/produk/{{ $item->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus produk ini?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
