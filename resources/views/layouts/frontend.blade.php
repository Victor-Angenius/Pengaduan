<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Aplikasi Pengaduan Sekolah - sampaikan aspirasi dan pengaduan Anda">
    <title>@yield('title', 'Beranda') - {{ config('app.name') }}</title>

    <link href="{{ asset('backend-template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800,900&display=swap" rel="stylesheet">
    <link href="{{ asset('backend-template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend-template/css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="frontend-body">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand font-weight-bold text-primary" href="{{ route('welcome') }}">
                <i class="fas fa-bullhorn mr-2"></i>{{ config('app.name') }}
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navFrontend">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navFrontend">
                <ul class="navbar-nav ml-auto align-items-lg-center">
                    <li class="nav-item {{ request()->routeIs('welcome') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('welcome') }}">Beranda</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('profil') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('profil') }}">Profil Sekolah</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('search') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('search') }}">Cari Pengaduan</a>
                    </li>
                    @auth
                        <li class="nav-item ml-lg-2">
                            <a class="btn btn-primary btn-sm px-3" href="{{ route('home') }}">
                                <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                            </a>
                        </li>
                    @else
                        <li class="nav-item ml-lg-2">
                            <a class="btn btn-outline-primary btn-sm px-3" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt mr-1"></i> Login Admin
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="frontend-footer">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-5 mb-4 mb-md-0">
                    <h5 class="font-weight-bold text-white mb-3">
                        <i class="fas fa-bullhorn mr-2"></i>{{ config('app.name') }}
                    </h5>
                    <p class="small mb-0">
                        Wadah aspirasi dan pengaduan siswa untuk lingkungan sekolah yang lebih aman,
                        nyaman, dan tertata. Sampaikan laporan Anda dengan data yang benar.
                    </p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="text-uppercase font-weight-bold text-white mb-3">Navigasi</h6>
                    <ul class="list-unstyled small mb-0">
                        <li><a href="{{ route('welcome') }}">Beranda</a></li>
                        <li><a href="{{ route('profil') }}">Profil Sekolah</a></li>
                        <li><a href="{{ route('search') }}">Cari Pengaduan</a></li>
                        <li><a href="{{ route('login') }}">Login Admin</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-uppercase font-weight-bold text-white mb-3">Kontak</h6>
                    <ul class="list-unstyled small mb-0">
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Jl. Pendidikan No. 1, Indonesia</li>
                        <li><i class="fas fa-envelope mr-2"></i>info@sekolah.sch.id</li>
                        <li><i class="fas fa-phone mr-2"></i>(021) 1234567</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-copyright py-3">
            <div class="container text-center small">
                &copy; {{ date('Y') }} {{ config('app.name') }}. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <script src="{{ asset('backend-template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend-template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
