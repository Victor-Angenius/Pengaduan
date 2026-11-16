@extends('layouts.backend.master')

@section('title', 'Data Pengaduan')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Pengaduan</h1>
        <a href="{{ url('/') }}#lapor" target="_blank" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-external-link-alt fa-sm mr-1"></i> Form Pengaduan
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Semua Pengaduan Siswa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-datatable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Foto</th>
                            <th>Status</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inputaspirasis as $index => $pengaduan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td data-order="{{ $pengaduan->created_at->timestamp }}">
                                    {{ $pengaduan->created_at->format('d/m/Y') }}
                                </td>
                                <td>
                                    {{ $pengaduan->nis }}
                                    <div class="small text-muted">{{ $pengaduan->siswa->kelas ?? '-' }}</div>
                                </td>
                                <td>{{ $pengaduan->kategori->keterangan ?? '-' }}</td>
                                <td>{{ $pengaduan->lokasi }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($pengaduan->keterangan, 35) }}</td>
                                <td>
                                    <a href="{{ asset('foto/'.$pengaduan->foto) }}" target="_blank">
                                        <img src="{{ asset('foto/'.$pengaduan->foto) }}" alt="Foto"
                                            class="rounded" style="width:48px;height:48px;object-fit:cover;">
                                    </a>
                                </td>
                                <td>@include('partials.status-badge', ['status' => $pengaduan->statusTerakhir()])</td>
                                <td>
                                    <a href="{{ route('inputaspirasi.show', $pengaduan->id) }}"
                                        class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('aspirasi.show', $pengaduan->id) }}"
                                        class="btn btn-sm btn-primary" title="Beri Tanggapan">
                                        <i class="fas fa-comment-dots"></i>
                                    </a>
                                    <a href="{{ route('inputaspirasi.edit', $pengaduan->id) }}"
                                        class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
