@extends('layouts.backend.master')

@section('title', 'Detail Pengaduan')

@section('content')
    @php($status = $inputaspirasi->statusTerakhir())

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pengaduan</h1>
        <a href="{{ route('inputaspirasi.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pengaduan</h6>
                    @include('partials.status-badge', ['status' => $status])
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th width="160" class="text-muted small text-uppercase">Tanggal</th>
                            <td>{{ $inputaspirasi->created_at->format('d F Y, H:i') }} WIB</td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">NIS</th>
                            <td class="font-weight-bold">{{ $inputaspirasi->nis }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">Kelas</th>
                            <td>{{ $inputaspirasi->siswa->kelas ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">Kategori</th>
                            <td><span class="badge badge-light border">{{ $inputaspirasi->kategori->keterangan ?? '-' }}</span></td>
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
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Foto Bukti</h6>
                </div>
                <div class="card-body text-center">
                    <a href="{{ asset('foto/'.$inputaspirasi->foto) }}" target="_blank">
                        <img src="{{ asset('foto/'.$inputaspirasi->foto) }}" alt="Foto pengaduan"
                            class="img-fluid rounded shadow-sm" style="max-height:420px;">
                    </a>
                    <div class="small text-muted mt-2">Klik foto untuk melihat ukuran penuh.</div>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Tanggapan</h6>
                    <a href="{{ route('aspirasi.show', $inputaspirasi->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus mr-1"></i> Beri Tanggapan
                    </a>
                </div>
                <div class="card-body">
                    @if ($inputaspirasi->aspirasi->count())
                        <div class="timeline">
                            @foreach ($inputaspirasi->aspirasi as $tanggapan)
                                <div class="timeline-item">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div>
                                            @include('partials.status-badge', ['status' => $tanggapan->status])
                                            <span class="small text-muted ml-2">
                                                {{ $tanggapan->created_at->format('d/m/Y H:i') }}
                                            </span>
                                        </div>
                                        <div>
                                            <a href="{{ route('aspirasi.edit', $tanggapan->id) }}"
                                                class="btn btn-sm btn-link text-warning p-0 mr-2" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('aspirasi.destroy', $tanggapan->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Hapus tanggapan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="text-gray-800">{{ $tanggapan->feedback }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0 text-center py-3">
                            <i class="fas fa-comment-slash fa-2x d-block mb-2 text-gray-300"></i>
                            Belum ada tanggapan. Status pengaduan masih <strong>Menunggu</strong>.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status &amp; Aksi</h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted">Status saat ini</p>
                    <div class="mb-4">@include('partials.status-badge', ['status' => $status])</div>

                    <a href="{{ route('aspirasi.show', $inputaspirasi->id) }}" class="btn btn-primary btn-block">
                        <i class="fas fa-comment-dots mr-1"></i> Beri Tanggapan
                    </a>
                    <a href="{{ route('inputaspirasi.edit', $inputaspirasi->id) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit mr-1"></i> Edit Pengaduan
                    </a>
                    <form action="{{ route('inputaspirasi.destroy', $inputaspirasi->id) }}" method="POST"
                        onsubmit="return confirm('Hapus pengaduan ini beserta seluruh tanggapannya?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-trash mr-1"></i> Hapus Pengaduan
                        </button>
                    </form>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Pelapor</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-graduate fa-2x text-gray-300 mr-3"></i>
                        <div>
                            <div class="font-weight-bold text-gray-800">NIS {{ $inputaspirasi->nis }}</div>
                            <div class="small text-muted">Kelas {{ $inputaspirasi->siswa->kelas ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
