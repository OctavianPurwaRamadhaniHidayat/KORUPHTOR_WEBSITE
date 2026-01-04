<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Landing Koruphtor</title>
        <link rel="icon" type="image/x-icon" href="{{asset('asset_landing/assets/favicon.ico')}}" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{asset('asset_landing/css/styles.css')}}" rel="stylesheet" />
    </head>
    <body id="page-top">
        @yield('content')
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="#page-top">WELCOME TO KORUPHTOR</a>
                <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="#about">About This Website</a></li>
                        <li class="nav-item"><a class="nav-link" href="#projects">Best Menu</a></li>
                        <li class="nav-item"><a class="nav-link" href="#signup">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Masthead-->
        <header class="masthead">
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
                <div class="d-flex justify-content-center">
                    <div class="text-center">
                        <h1 class="mx-auto my-0 text-uppercase">KORUPHTOR</h1>
                        <h2 class="text-white-50 mx-auto mt-2 mb-5">Kopi Rupiah Torang</h2>
                        <a class="btn btn-primary" href="/register">Masuk</a>
                    </div>
                </div>
            </div>
        </header>
        <!-- About-->
        <section class="about-section text-center" id="about">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="text-white mb-4">KORUPHTOR</h2>
                        <p class="text-white-50">
                            Selamat datang di platform resmi KORUPHTOR (Kopi Rupiah Torang). Kami hadir untuk membawa pengalaman nongkrong yang lebih praktis ke ujung jari Anda. Melalui website ini, Anda tidak perlu lagi mengantre panjang atau merasa bingung memilih menu di depan kasir.
                            Dengan sistem pemesanan online kami, Anda dapat menjelajahi berbagai pilihan kopi khas dan hidangan lezat kami kapan saja dan di mana saja. Cukup pilih menu favorit Anda, lakukan pemesanan, dan pesanan akan segera kami siapkan. KORUPHTOR—karena menikmati kopi berkualitas seharusnya semudah satu klik saja.
                        </p>
                    </div>
                </div>
                <h2 class="text-white mb-4">CEO KITA</h2>
                <img class="img-fluid" src="{{ asset('asset_landing/assets/img/ipad.png') }}" alt="..." />
            </div>
        </section>
        <!-- Projects-->
        <section class="projects-section bg-light" id="projects">
            <div class="container px-4 px-lg-5">
                <!-- Featured Project Row-->
                <div class="row gx-0 mb-4 mb-lg-5 align-items-center">
                    <div class="col-xl-8 col-lg-7"><img class="img-fluid mb-3 mb-lg-0" src="{{asset('asset_landing/assets/img/double shot.jpg')}}" alt="..." /></div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="featured-text text-center text-lg-left">
                            <h4>Double Shot Coffe</h4>
                            <p class="text-black-50 mb-0">Nikmati karakter asli biji kopi pilihan kami dalam bentuk yang lebih berani. Dengan takaran espresso ganda, perpaduan rasa pahit yang seimbang dan crema yang kaya menciptakan pengalaman kopi yang mendalam dan berkesan. Pilihan tepat bagi Anda penikmat kopi sejati.</p>
                        </div>
                    </div>
                </div>
                <hr>
                <!-- Project One Row-->
                <div class="row gx-0 mb-5 mb-lg-0 justify-content-center">
                    <div class="col-lg-6"><img class="img-fluid" src="{{ asset('asset_landing/assets/img/makanan 1.webp')}}" alt="..." /></div>
                    <div class="col-lg-6">
                        <div class="bg-black text-center h-100 project">
                            <div class="d-flex h-100">
                                <div class="project-text w-100 my-auto text-center text-lg-left">
                                    <h4 class="text-white">Classic Butter Croissant</h4>
                                    <p class="mb-0 text-white-50">Pastri klasik khas Prancis yang dipanggang hingga berwarna keemasan, menghadirkan harmoni sempurna antara lapisan luar yang renyah (flaky) dan bagian dalam yang lembut dengan aroma premium butter yang kaya dan gurih di setiap gigitan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <!-- Project Two Row-->
                <div class="row gx-0 justify-content-center">
                    <div class="col-lg-6"><img class="img-fluid" src="{{asset('asset_landing/assets/img/makanan 2.jpeg')}}" alt="..." /></div>
                    <div class="col-lg-6 order-lg-first">
                        <div class="bg-black text-center h-100 project">
                            <div class="d-flex h-100">
                                <div class="project-text w-100 my-auto text-center text-lg-right">
                                    <h4 class="text-white">Lotus Biscoff Cheesecake</h4>
                                    <p class="mb-0 text-white-50">Cheesecake premium bertekstur lembut dan creamy yang dipadukan dengan renyahnya alas biskuit karamel, disempurnakan dengan lelehan selai serta taburan Lotus Biscoff yang memberikan sensasi rasa manis karamel dan rempah kayu manis yang ikonik.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact-->
        <section class="contact-section bg-black" id="signup">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="card py-4 h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-map-marked-alt text-primary mb-2"></i>
                                <h4 class="text-uppercase m-0">Address</h4>
                                <hr class="my-4 mx-auto" />
                                <div class="small text-black-50">Universitas Pendidikan Indonesia</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="card py-4 h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-envelope text-primary mb-2"></i>
                                <h4 class="text-uppercase m-0">Email</h4>
                                <hr class="my-4 mx-auto" />
                                <div class="small text-black-50"><a href="#!">octavianpurwarh@upi.edu</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="card py-4 h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-mobile-alt text-primary mb-2"></i>
                                <h4 class="text-uppercase m-0">Phone</h4>
                                <hr class="my-4 mx-auto" />
                                <div class="small text-black-50">+62 1287732821</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="social d-flex justify-content-center">
                    <a class="mx-2" href="https://www.instagram.com/octavianpurwarh/"><i class="fab fa-instagram"></i></a>
                    <a class="mx-2" href="https://www.linkedin.com/in/octavian-purwa-ramadhani-hidayat-06435b328/"><i class="fab fa-linkedin"></i></a>
                    <a class="mx-2" href="https://github.com/OctavianPurwaRamadhaniHidayat"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </section>
        <!-- Footer-->
        <footer class="footer bg-black small text-center text-white-50"><div class="container px-4 px-lg-5">Copyright &copy; KORUPHTOR 2025</div></footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="{{ asset('asset_landing/js/scripts.js') }}"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>
</html>
