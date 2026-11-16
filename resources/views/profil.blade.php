@extends('layouts.frontend')

@section('title', 'Profil Sekolah')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="hero-badge"><i class="fas fa-school mr-1"></i> Profil Sekolah</span>
                    <h1 class="display-4 mb-3">SMK Negeri 1 Nusantara</h1>
                    <p class="lead mb-0">
                        Sekolah menengah kejuruan yang berkomitmen mencetak lulusan unggul, berkarakter,
                        dan siap bersaing di dunia industri.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-right mt-4 mt-lg-0">
                    <i class="fas fa-graduation-cap fa-7x" style="opacity:.55;"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card-soft h-96">
                        <div class="card-header"><i class="fas fa-info-circle text-primary mr-2"></i>Tentang Sekolah</div>
                        <div class="card-body">
                            <p>
                                SMK Negeri 1 Nusantara adalah sekolah kejuruan dengan berbagai kompetensi keahlian,
                                antara lain Pengembangan Perangkat Lunak dan Gim (PPLG), Teknik Komputer dan Jaringan,
                                serta Desain Komunikasi Visual. Sekolah kami menyediakan lingkungan belajar yang
                                nyaman, aman, dan mendukung pengembangan potensi siswa.
                            </p>
                            <p class="mb-0">
                                Melalui <strong>{{ config('app.name') }}</strong>, siswa dapat menyampaikan pengaduan
                                maupun aspirasi terkait fasilitas, kebersihan, keamanan, dan kedisiplinan. Setiap
                                laporan akan diverifikasi dan ditindaklanjuti oleh admin sekolah secara transparan.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card-soft h-96">
                        <div class="card-header"><i class="fas fa-address-card text-primary mr-2"></i>Identitas</div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-3"><i class="fas fa-id-badge text-primary mr-2"></i><strong>NPSN:</strong> 12345678</li>
                                <li class="mb-3"><i class="fas fa-map-marker-alt text-primary mr-2"></i><strong>Alamat:</strong> Jl. Pendidikan No. 1, Indonesia</li>
                                <li class="mb-3"><i class="fas fa-envelope text-primary mr-2"></i><strong>Email:</strong> info@sekolah.sch.id</li>
                                <li class="mb-3"><i class="fas fa-phone text-primary mr-2"></i><strong>Telepon:</strong> (021) 1234567</li>
                                <li><i class="fas fa-clock text-primary mr-2"></i><strong>Jam Layanan:</strong> Senin - Jumat, 07.00 - 15.00</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card-soft h-96">
                        <div class="card-body p-4">
                            <div class="feature-icon"><i class="fas fa-eye"></i></div>
                            <h5 class="font-bold text-gray-800">Visi</h5>
                            <p class="text-sm text-gray-696969">
                                Menjadi sekolah unggulan yang menghasilkan lulusan berkarakter,
                                kompeten, dan berdaya saing global.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card-soft h-96">
                        <div class="card-body p-4">
                            <div class="feature-icon"><i class="fas fa-flag"></i></div>
                            <h5 class="font-bold text-gray-800">Misi</h5>
                            <ul class="small mb-0 pl-3">
                                <li>Menyelenggarakan pembelajaran berbasis proyek.</li>
                                <li>Membangun budaya disiplin dan peduli lingkungan.</li>
                                <li>Menjalin kemitraan dengan dunia industri.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card-soft h-96">
                        <div class="card-body p-4">
                            <div class="feature-icon"><i class="fas fa-handshake"></i></div>
                            <h5 class="font-bold text-gray-800">Budaya Sekolah</h5>
                            <p class="text-sm text-gray-696969">
                                Saling menghargai, terbuka terhadap kritik dan saran, serta bersama-sama
                                menjaga lingkungan sekolah yang aman dan nyaman.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-soft mt-4">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h5 class="font-weight-bold text-gray-800 mb-1">Punya keluhan atau aspirasi?</h5>
                        <p class="text-muted mb-0 small">Sampaikan melalui formulir pengaduan, kami akan menindaklanjutinya.</p>
                    </div>
                    <a href="{{ route('welcome') }}#lapor" class="btn btn-primary btn-rounded">
                        <i class="fas fa-paper-plane mr-1"></i> Buat Pengaduan
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
