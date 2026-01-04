<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('asset/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('asset/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-korupt"></i>
                </div>
                <div class="sidebar-brand-text mx-3">KORUPHTOR</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="dashboard_user">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">Interface</div>

            <!-- Nav Item - Components -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-book"></i>
                    <span>MENU</span>
                </a>
                <div id="collapseTwo" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kategori Menu:</h6>
                        <a class="collapse-item" href="minum_user">Minuman</a>
                        <a class="collapse-item" href="makan_user">Makanan</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Utilities -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Service</span>
                </a>
                <div id="collapseUtilities" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Service for You:</h6>
                        <a class="collapse-item" href="register">Register</a>
                        <a class="collapse-item" href="login_user">Login</a>
                        <a class="collapse-item" href="#">Setting</a>
                        <form action="/logout" method="POST">
                        @csrf
                            <button class="collapse-item btn btn-danger btn-sm" >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">
        </ul>
        <!-- End Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">

                    <!-- Sidebar Toggle -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">
                        <!-- guide book -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link" href="https://drive.google.com/file/d/1vct0ZZLpQKL232DrdxxcG4L6oVcmjpO2/view?usp=sharing" id="alertsDropdown" role="button">
                                <i class="fas fa-bell fa-book"></i>
                                <span>Guide Book</span>
                            </a>
                        </li>

                        <!-- pesanan -->
                        <li class="nav-item mx-1">
                            <a class="nav-link" href="/my-orders">
                                <i class="fas fa-list"></i>
                                <span class="badge badge-danger badge-counter"></span>
                            </a>
                        </li>

                        <!-- keranjang -->
                        <li class="nav-item mx-1">
                            <a class="nav-link" href="/keranjang">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="badge badge-danger badge-counter"></span>
                            </a>
                        </li>


                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- User session -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"></span>
                                @if(session()->has('name'))
                                    {{ session('name') }}
                                @endif
                                <img class="img-profile rounded-circle" src="{{ asset('asset/img/undraw_profile.svg') }}">
                            </a>
                        </li>
                    </ul>

                </nav>
                <!-- End Topbar -->

                <div class="container-fluid">

                    @yield('content')

                </div>

            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto text-center">
                    <span>Copyright © KORUPHTOR 2025</span>
                </div>
            </footer>

        </div>

    </div>

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#"><i class="fas fa-angle-up"></i></a>

    <!-- jQuery -->
    <script src="{{ asset('asset/vendor/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('asset/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('asset/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('asset/js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('asset/vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('asset/js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('asset/js/demo/chart-pie-demo.js') }}"></script>

</body>
</html>
