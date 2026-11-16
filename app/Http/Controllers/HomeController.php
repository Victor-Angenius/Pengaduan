<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Siswa;

class HomeController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalKategori = Kategori::count();
        $totalPengaduan = InputAspirasi::count();
        $totalSelesai = Aspirasi::where('status', 'Selesai')
            ->distinct('input_aspirasi_id')
            ->count('input_aspirasi_id');

        $pengaduans = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
            ->latest()
            ->take(5)
            ->get();

        return view('pages.home', compact(
            'totalSiswa',
            'totalKategori',
            'totalPengaduan',
            'totalSelesai',
            'pengaduans'
        ));
    }
}
