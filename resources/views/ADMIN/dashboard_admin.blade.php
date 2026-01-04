@extends('admin.master_admin.master_dashboard_admin')
@section('content')

    <section class="dashboard_user">
        <style>
            .dashboard_judul{
                color: #4e73df;
            }
            .favorite_menu{
                color: #4e73df;
            }
        </style>
        <header>
            <h1 class="dashboard_judul" style=" text-align: center; font-weight: bold; font_size: 100px" >Hallo Selamat Datang di Koruphtor</h1>
            <hr>
            <p style="font-size: 30px;">Selamat datang di Koruphtor — Kopi Rupiah Torang! Nikmati cara baru menikmati kopi pilihan tanpa perlu mengantre. Cukup pesan melalui genggaman Anda, duduk santai, dan biarkan pesanan kami antarkan langsung ke meja. Kami menghadirkan filosofi 'Kopi Rupiah Torang' dalam setiap cangkir: kopi berkualitas yang dekat di hati dan terjangkau untuk kita semua. Pengalaman kuliner yang lebih cepat, mudah, dan nyaman.</p>
        </header>
<hr>
        <div>
            <h2 class="favorite_menu" style="text-align: center; font-weight: bold;">Favorite Menu in Koruphtor</h2>
            <!-- menampilkan produk pakai artikle aja -->
            <!-- ini untuk produk Cold brew Coffe -->
            <article>
                <img src="{{ asset('asset/img/cold brew.jpeg') }}" alt="" width="500" style="display:block; margin: 0 auto;">
                <p style="font-weight: bold; text-align: center;">Cold Brew Coffe</p>
                <p>Diseduh perlahan dengan air suhu ruang selama 12 hingga 24 jam, Cold Brew kami mengekstraksi sisi terbaik dari biji kopi pilihan. Hasilnya adalah kopi dengan tekstur yang sangat halus (smooth), tingkat keasaman yang rendah, dan sensasi manis alami yang tertinggal di lidah. Kesegaran murni untuk menemani hari Anda</p>
            </article>
<hr>
            <!-- ini buat double shot coffe -->
            <article>
                <img src="{{ asset('asset/img/double shot.jpg') }}" alt="" width="500" style="display: block; margin: 0 auto;">
                <p style="font-weight: bold; text-align: center;">Double Shot Coffe</p>
                <p>Nikmati karakter asli biji kopi pilihan kami dalam bentuk yang lebih berani. Dengan takaran espresso ganda, perpaduan rasa pahit yang seimbang dan crema yang kaya menciptakan pengalaman kopi yang mendalam dan berkesan. Pilihan tepat bagi Anda penikmat kopi sejati.</p>
            </article>
        </div>


    </section>

@endsection