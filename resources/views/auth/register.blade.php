@extends('layouts.auth')

@section('title', 'Daftar')
@section('subtitle', 'Buat akun admin baru')

@section('content')
    <form method="POST" action="{{ route('register.store') }}" class="user">
        @csrf

        <div class="form-group">
            <label for="name" class="small font-weight-bold text-gray-600">Nama Lengkap</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}"
                class="form-control form-control-user @error('name') is-invalid @enderror"
                placeholder="Nama lengkap" required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="small font-weight-bold text-gray-600">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                class="form-control form-control-user @error('email') is-invalid @enderror"
                placeholder="nama@sekolah.sch.id" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="small font-weight-bold text-gray-600">Password</label>
            <input type="password" name="password" id="password"
                class="form-control form-control-user @error('password') is-invalid @enderror"
                placeholder="Minimal 8 karakter" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="small font-weight-bold text-gray-600">Ulangi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                class="form-control form-control-user" placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-user btn-block">
            <i class="fas fa-user-plus mr-1"></i> Daftar
        </button>
    </form>

    <hr>

    <div class="text-center">
        <a class="small" href="{{ route('login') }}">Sudah punya akun? Masuk di sini</a>
    </div>
    <div class="text-center mt-2">
        <a class="small" href="{{ url('/') }}">&larr; Kembali ke halaman pengaduan</a>
    </div>
@endsection
