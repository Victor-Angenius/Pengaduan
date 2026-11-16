@extends('layouts.backend.master')

@section('title', 'Edit Pengaduan')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Pengaduan</h1>
        <a href="{{ route('inputaspirasi.show', $inputaspirasi->id) }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Pengaduan</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('inputaspirasi.update', $inputaspirasi->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="nis" class="font-weight-bold small">NIS <span class="text-danger">*</span></label>
                                <input type="text" name="nis" id="nis"
                                    value="{{ old('nis', $inputaspirasi->nis) }}"
                                    class="form-control @error('nis') is-invalid @enderror" required>
                                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="kategori_id" class="font-weight-bold small">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori_id" id="kategori_id"
                                    class="form-control @error('kategori_id') is-invalid @enderror" required>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}"
                                            {{ old('kategori_id', $inputaspirasi->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->keterangan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="lokasi" class="font-weight-bold small">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" name="lokasi" id="lokasi"
                                value="{{ old('lokasi', $inputaspirasi->lokasi) }}"
                                class="form-control @error('lokasi') is-invalid @enderror" required>
                            @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="keterangan" class="font-weight-bold small">Keterangan <span class="text-danger">*</span></label>
                            <textarea name="keterangan" id="keterangan" rows="4" maxlength="255"
                                class="form-control @error('keterangan') is-invalid @enderror"
                                required>{{ old('keterangan', $inputaspirasi->keterangan) }}</textarea>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold small">Foto Saat Ini</label>
                            <div>
                                <img src="{{ asset('foto/'.$inputaspirasi->foto) }}" alt="Foto pengaduan"
                                    class="rounded border" style="max-height:150px;">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="foto" class="font-weight-bold small">Ganti Foto (opsional)</label>
                            <div class="custom-file">
                                <input type="file" name="foto" id="foto" accept="image/*" class="custom-file-input">
                                <label class="custom-file-label" for="foto">Pilih gambar baru (JPG/PNG, maks 2 MB)</label>
                            </div>
                            @error('foto')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('inputaspirasi.show', $inputaspirasi->id) }}" class="btn btn-light">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $('.custom-file-input').on('change', function() {
            var file = this.files[0];
            $(this).next('.custom-file-label').html(file ? file.name : 'Pilih gambar baru');
        });
    </script>
@endpush
