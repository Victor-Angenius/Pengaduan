@extends('layouts.frontend')

@section('title', 'Cari Pengaduan')

@push('styles')
    <link href="{{ asset('backend-template/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush

@section('content')
    <section class="hero py-24">
        <div class="container text-center">
            <h1 class="text-2xl font-bold mb-2">Cari &amp; Pantau Pengaduan</h1>
            <p class="text-base mb-0">Gunakan kolom pencarian untuk melihat status pengaduan yang pernah dilaporkan.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="card-soft">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-clipboard-list text-primary mr-2"></i>Daftar Pengaduan</span>
                    <a href="{{ route('welcome') }}#lapor" class="btn btn-sm btn-primary btn-rounded">
                        <i class="fas fa-plus mr-1"></i> Buat Laporan
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-datatable w-full" id="tabelPengaduan" width="100%">
                            <thead>
                                <tr>
                                    <th width="40">No</th>
                                    <th>Tanggal</th>
                                    <th>NIS</th>
                                    <th>Kelas</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Keterangan</th>
                                    <th>Bukti</th>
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
                                        <td>{{ $pengaduan->keterangan }}</td>
                                        <td>
                                            <a href="{{ asset('foto/'.$pengaduan->foto) }}" target="_blank">
                                                <img src="{{ asset('foto/'.$pengaduan->foto) }}"
                                                    alt="Foto pengaduan" class="photo-thumb">
                                            </a>
                                        </td>
                                        <td>@include('partials.status-badge', ['status' => $pengaduan->statusTerakhir()])</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-sm text-gray-696969 mt-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Detail tanggapan hanya dapat dilihat oleh admin sekolah yang sudah login.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('backend-template/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('backend-template/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#tabelPengaduan').DataTable({
                order: [[1, 'desc']],
                language: {
                    search: 'Cari pengaduan:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Pengaduan tidak ditemukan',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                }
            });
        });
    </script>
@endpush
