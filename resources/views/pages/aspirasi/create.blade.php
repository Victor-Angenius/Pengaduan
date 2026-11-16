@extends('layouts.backend.master')

@section('title', 'Beri Tanggapan')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Beri Tanggapan</h1>
        <a href="{{ route('inputaspirasi.show', $inputaspirasi->id) }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pengaduan yang Ditanggapi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th class="text-muted small text-uppercase" width="100">Tanggal</th>
                            <td>{{ $inputaspirasi->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">NIS</th>
                            <td>{{ $inputaspirasi->nis }} ({{ $inputaspirasi->siswa->kelas ?? '-' }})</td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">Kategori</th>
                            <td>{{ $inputaspirasi->kategori->keterangan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">Lokasi</th>
                            <td>{{ $inputaspirasi->lokasi }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">Keterangan</th>
                            <td>{{ $inputaspirasi->keterangan }}</td>
                        </tr>
                    </table>
                    <img src="{{ asset('foto/'.$inputaspirasi->foto) }}" alt="Foto pengaduan"
                        class="img-fluid rounded mt-3">
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Tanggapan</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('aspirasi.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="input_aspirasi_id" value="{{ $inputaspirasi->id }}">

                        <div class="form-group">
                            <label for="status" class="font-weight-bold small">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status"
                                class="form-control @error('status') is-invalid @enderror" required>
                                <option value="Menunggu" {{ old('status') === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Proses" {{ old('status') === 'Proses' ? 'selected' : '' }}>Proses</option>
                                <option value="Selesai" {{ old('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="feedback" class="font-weight-bold small">Feedback / Tanggapan <span class="text-danger">*</span></label>
                            <textarea name="feedback" id="feedback" rows="6" maxlength="2000"
                                class="form-control @error('feedback') is-invalid @enderror"
                                placeholder="Tuliskan tanggapan atau tindak lanjut untuk pengaduan ini..."
                                required>{{ old('feedback') }}</textarea>
                            @error('feedback')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim Tanggapan
                        </button>
                        <a href="{{ route('inputaspirasi.show', $inputaspirasi->id) }}" class="btn btn-light">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
