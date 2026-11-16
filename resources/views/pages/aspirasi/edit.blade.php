@extends('layouts.backend.master')

@section('title', 'Edit Tanggapan')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Tanggapan</h1>
        <a href="{{ route('inputaspirasi.show', $aspirasi->input_aspirasi_id) }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Tanggapan</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border small">
                        <strong>Pengaduan:</strong>
                        {{ $inputaspirasi->kategori->keterangan ?? '-' }} &mdash; {{ $inputaspirasi->lokasi }}
                        <br>
                        NIS {{ $inputaspirasi->nis }} ({{ $inputaspirasi->siswa->kelas ?? '-' }})
                    </div>

                    <form action="{{ route('aspirasi.update', $aspirasi->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="status" class="font-weight-bold small">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status"
                                class="form-control @error('status') is-invalid @enderror" required>
                                @foreach (['Menunggu', 'Proses', 'Selesai'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status', $aspirasi->status) === $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="feedback" class="font-weight-bold small">Feedback / Tanggapan <span class="text-danger">*</span></label>
                            <textarea name="feedback" id="feedback" rows="6" maxlength="2000"
                                class="form-control @error('feedback') is-invalid @enderror"
                                required>{{ old('feedback', $aspirasi->feedback) }}</textarea>
                            @error('feedback')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('inputaspirasi.show', $aspirasi->input_aspirasi_id) }}" class="btn btn-light">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
