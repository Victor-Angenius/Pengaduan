@extends('layouts.auth')

@section('title', 'Masuk')
@section('subtitle', 'Masuk untuk mengelola pengaduan sekolah')

@section('content')
    <form method="POST" action="{{ route('login.store') }}" class="user">
        @csrf

        <div class="form-group">
            <label for="email" class="small font-weight-bold text-gray-600">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                class="form-control form-control-user @error('email') is-invalid @enderror"
                placeholder="nama@sekolah.sch.id" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="small font-weight-bold text-gray-600">Password</label>
            <input type="password" name="password" id="password"
                class="form-control form-control-user @error('password') is-invalid @enderror"
                placeholder="Password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group custom-control custom-checkbox small">
            <input type="checkbox" class="custom-control-input" id="remember" name="remember">
            <label class="custom-control-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary btn-user btn-block">
            <i class="fas fa-sign-in-alt mr-1"></i> Masuk
        </button>
    </form>

    <hr>

    <div class="text-center">
        <a class="small" href="{{ route('register') }}">Belum punya akun? Daftar di sini</a>
    </div>
    <div class="text-center mt-2">
        <a class="small" href="{{ url('/') }}">&larr; Kembali ke halaman pengaduan</a>
    </div>

    <div class="alert alert-light border mt-4 mb-0 small">
        <strong>Akun demo admin:</strong><br>
        Email: admin@sekolah.sch.id<br>
        Password: password
    </div>
@endsection
