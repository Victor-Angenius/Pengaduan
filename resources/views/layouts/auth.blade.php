<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Masuk') - {{ config('app.name') }}</title>

    <link href="{{ asset('backend-template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('backend-template/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-8 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center mb-4">
                                <div class="text-primary mb-2">
                                    <i class="fas fa-bullhorn fa-3x"></i>
                                </div>
                                <h1 class="h4 text-gray-900 mb-1">{{ config('app.name') }}</h1>
                                <p class="text-muted small mb-0">@yield('subtitle', 'Masuk untuk mengelola pengaduan sekolah')</p>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0 pl-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @yield('content')
                        </div>
                    </div>
                </div>

                <div class="text-center text-white small mb-4">
                    &copy; {{ date('Y') }} {{ config('app.name') }}
                </div>

            </div>

        </div>

    </div>

    <script src="{{ asset('backend-template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend-template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('backend-template/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('backend-template/js/sb-admin-2.min.js') }}"></script>
</body>

</html>
