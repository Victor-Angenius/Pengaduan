@extends('layouts.frontend')

@section('title', 'Beranda')

@section('content')
    <section class="hero py-20">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <span class="hero-badge"><i class="fas fa-school mr-1"></i> Suara Siswa, Perubahan Nyata</span>
                    <h1 class="text-4xl font-bold mb-3">Sampaikan Pengaduan &amp; Aspirasi Sekolahmu</h1>
                    <p class="text-base mb-4">
                        Laporkan masalah kebersihan, keamanan, sarana prasarana, atau kedisiplinan di sekolah.
                        Laporan Anda akan ditindaklanjuti oleh pihak sekolah dan dapat dipantau statusnya.
                    </p>
                    <a href="#lapor" class="btn btn-light btn-rounded text-primary mr-2">
                        <i class="fas fa-paper-plane mr-1"></i> Buat Pengaduan
                    </a>
                    <a href="{{ route('search') }}" class="btn btn-outline-light btn-rounded">
                        <i class="fas fa-search mr-1"></i> Cek Status
                    </a>
                </div>
                <div class="col-lg-5">
                    <div class="hero-card">
                        <h6 class="font-weight-bold text-gray-800 mb-3">
                            <i class="fas fa-info-circle text-primary mr-2"></i>Alur Pengaduan
                        </h6>
                        <div class="d-flex mb-3">
                            <div class="step-number mr-3">1</div>
                            <div>
                                <div class="font-bold text-gray-800">Isi Formulir</div>
                                <div class="small">Masukkan NIS terdaftar, kategori, lokasi, dan foto bukti.</div>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="step-number mr-3">2</div>
                            <div>
                                <div class="font-bold text-gray-800">Verifikasi Admin</div>
                                <div class="small">Admin memeriksa laporan dan memberi tanggapan.</div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="step-number mr-3">3</div>
                            <div>
                                <div class="font-bold text-gray-800">Pantau Status</div>
                                <div class="small">Status berubah menjadi Proses, lalu Selesai.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 bg-white border-bottom">
        <div class="container">
            <div class="row">
                <div class="col-6 col-md-3 mb-3 mb-md-0">
                    <div class="stat-box">
                        <div class="stat-number">{{ \App\Models\InputAspirasi::count() }}</div>
                        <div class="stat-label">Total Pengaduan</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-3 mb-md-0">
                    <div class="stat-box orange">
                        <div class="stat-number">{{ \App\Models\Aspirasi::where('status', 'Proses')->count() }}</div>
                        <div class="stat-label">Sedang Diproses</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box green">
                        <div class="stat-number">{{ \App\Models\Aspirasi::where('status', 'Selesai')->count() }}</div>
                        <div class="stat-label">Selesai Ditangani</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box blue">
                        <div class="stat-number">{{ \App\Models\Siswa::count() }}</div>
                        <div class="stat-label">Siswa Terdaftar</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="lapor">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title mb-1">Formulir Pengaduan</h2>
                <p class="text-muted mb-2">
                    Lengkapi data berikut dengan benar. NIS harus terdaftar oleh admin agar laporan dapat diproses.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-9">
                    @if (session('message'))
                        <div class="alert alert-{{ session('message_type', 'success') }} alert-dismissible fade show shadow-sm" role="alert">
                            <i class="fas fa-{{ session('message_type') === 'danger' ? 'exclamation-circle' : 'check-circle' }} mr-2"></i>
                            {{ session('message') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                            <strong>Periksa kembali data Anda:</strong>
                            <ul class="mb-0 mt-1 pl-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif

                    <div class="card-soft">
                        <div class="card-header">
                            <i class="fas fa-edit text-primary mr-2"></i>Buat Pengaduan Baru
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="{{ route('inputaspirasi.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="nis" class="small font-weight-bold">NIS <span class="text-danger">*</span></label>
                                        <input type="text" name="nis" id="nis" value="{{ old('nis') }}"
                                            class="form-control form-control-user @error('nis') is-invalid @enderror"
                                            placeholder="Contoh: 2024001" required>
                                        @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="kategori_id" class="small font-weight-bold">Kategori <span class="text-danger">*</span></label>
                                        <select name="kategori_id" id="kategori_id"
                                            class="form-control form-control-user @error('kategori_id') is-invalid @enderror" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($kategoris as $kategori)
                                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                    {{ $kategori->keterangan }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="lokasi" class="small font-weight-bold">Lokasi <span class="text-danger">*</span></label>
                                    <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}"
                                        class="form-control form-control-user @error('lokasi') is-invalid @enderror"
                                        placeholder="Contoh: Kelas XI RPL 1 / Kantin / Toilet lantai 2" required>
                                    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="keterangan" class="small font-weight-bold">Keterangan Pengaduan <span class="text-danger">*</span></label>
                                    <textarea name="keterangan" id="keterangan" rows="4" maxlength="255"
                                        class="form-control @error('keterangan') is-invalid @enderror"
                                        placeholder="Jelaskan masalah yang Anda temukan..." required>{{ old('keterangan') }}</textarea>
                                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="foto" class="small font-weight-bold">Foto Bukti <span class="text-danger">*</span></label>
                                    <div class="custom-file">
                                        <input type="file" name="foto" id="foto" accept="image/*"
                                            class="custom-file-input @error('foto') is-invalid @enderror" required>
                                        <label class="custom-file-label" for="foto">Pilih gambar (JPG/PNG, maks 2 MB)</label>
                                    </div>
                                    @error('foto')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    <small class="text-muted d-block mt-1">Foto membantu admin memverifikasi laporan Anda.</small>
                                </div>

                                <button type="submit" class="btn btn-primary btn-rounded btn-block mt-4">
                                    <i class="fas fa-paper-plane mr-1"></i> Kirim Pengaduan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-3">
                <div>
                    <h2 class="section-title mb-1">Pengaduan Terbaru</h2>
                    <p class="text-gray-696969 mb-0">Laporan yang baru masuk dari siswa.</p>
                </div>
                <a href="{{ route('search') }}" class="btn btn-sm btn-outline-primary btn-rounded">Lihat semua</a>
            </div>

            <div class="card-soft">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-frontend mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Keterangan</th>
                                    <th class="pr-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($inputaspirasis as $pengaduan)
                                    <tr>
                                        <td class="pl-4">{{ $pengaduan->created_at->format('d/m/Y') }}</td>
                                        <td><span class="badge bg-gray-200 text-gray-700 px-2 py-1">{{ $pengaduan->kategori->keterangan ?? '-' }}</span></td>
                                        <td>{{ $pengaduan->lokasi }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($pengaduan->keterangan, 45) }}</td>
                                        <td class="pr-4">@include('partials.status-badge', ['status' => $pengaduan->statusTerakhir()])</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada pengaduan yang masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $('.custom-file-input').on('change', function() {
            var file = this.files[0];
            $(this).next('.custom-file-label').addClass('selected').html(file ? file.name : 'Pilih gambar');
        });
    </script>
@endpush
