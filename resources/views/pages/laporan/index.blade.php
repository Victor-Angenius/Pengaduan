@extends('layouts.backend.master')

@section('title', 'Laporan')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Pengaduan</h1>
        <a href="{{ route('laporan.pdf') }}" class="btn btn-danger btn-sm shadow-sm">
            <i class="fas fa-file-pdf fa-sm mr-1"></i> Export PDF
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Rekap Seluruh Pengaduan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-datatable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inputaspirasis as $index => $pengaduan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td data-order="{{ $pengaduan->created_at->timestamp }}">
                                    {{ $pengaduan->created_at->format('d/m/Y') }}
                                </td>
                                <td>{{ $pengaduan->nis }}</td>
                                <td>{{ $pengaduan->siswa->kelas ?? '-' }}</td>
                                <td>{{ $pengaduan->kategori->keterangan ?? '-' }}</td>
                                <td>{{ $pengaduan->lokasi }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($pengaduan->keterangan, 45) }}</td>
                                <td>@include('partials.status-badge', ['status' => $pengaduan->statusTerakhir()])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
