@extends('layouts.backend.master')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Siswa</h1>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Data Siswa</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('siswa.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nis" class="font-weight-bold small">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" id="nis" value="{{ old('nis') }}"
                                class="form-control @error('nis') is-invalid @enderror"
                                placeholder="Contoh: 2024001" required>
                            @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">NIS harus unik dan belum terdaftar.</small>
                        </div>

                        <div class="form-group">
                            <label for="kelas" class="font-weight-bold small">Kelas <span class="text-danger">*</span></label>
                            <input type="text" name="kelas" id="kelas" value="{{ old('kelas') }}"
                                class="form-control @error('kelas') is-invalid @enderror"
                                placeholder="Contoh: XI RPL 1" required>
                            @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                        <a href="{{ route('siswa.index') }}" class="btn btn-light">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
