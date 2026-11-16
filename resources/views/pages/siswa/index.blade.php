@extends('layouts.backend.master')

@section('title', 'Data Siswa')

@section('content')
    <div class="flex items-center justify-between mb-4 md:mb-0">
        <h1 class="text-2xl font-bold text-2A3B45 mb-0">Data Siswa</h1>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Siswa
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3">
            <h6 class="font-bold text-primary">Daftar Siswa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table w-full table-auto" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Jumlah Pengaduan</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswas as $index => $siswa)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="font-weight-bold">{{ $siswa->nis }}</td>
                                <td>{{ $siswa->kelas }}</td>
                                <td>
                                    <span class="badge bg-blue-100 text-blue-800">{{ $siswa->inputaspirasi_count }} pengaduan</span>
                                </td>
                                <td>
                                    <a href="{{ route('siswa.edit', $siswa->nis) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('siswa.destroy', $siswa->nis) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus data siswa {{ $siswa->nis }}? Semua pengaduan siswa ini juga akan terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
