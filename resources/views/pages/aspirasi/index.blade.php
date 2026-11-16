@extends('layouts.backend.master')

@section('title', 'Data Tanggapan')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Tanggapan</h1>
        <a href="{{ route('inputaspirasi.index') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-clipboard-list fa-sm mr-1"></i> Data Pengaduan
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Tanggapan Admin</h6>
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
                            <th>Feedback</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aspirasis as $index => $aspirasi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td data-order="{{ $aspirasi->created_at->timestamp }}">
                                    {{ $aspirasi->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>{{ $aspirasi->inputaspirasi->nis ?? '-' }}</td>
                                <td>{{ $aspirasi->inputaspirasi->kategori->keterangan ?? '-' }}</td>
                                <td>{{ $aspirasi->inputaspirasi->lokasi ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($aspirasi->feedback, 50) }}</td>
                                <td>@include('partials.status-badge', ['status' => $aspirasi->status])</td>
                                <td>
                                    <a href="{{ route('inputaspirasi.show', $aspirasi->input_aspirasi_id) }}"
                                        class="btn btn-sm btn-info" title="Detail pengaduan">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('aspirasi.edit', $aspirasi->id) }}"
                                        class="btn btn-sm btn-warning" title="Edit tanggapan">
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
