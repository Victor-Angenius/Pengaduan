<?php

namespace App\Http\Controllers;

use App\Models\InputAspirasi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $inputaspirasis = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
            ->latest()
            ->get();

        return view('pages.laporan.index', compact('inputaspirasis'));
    }

    public function pdf()
    {
        $inputaspirasis = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('pages.laporan.pdf', compact('inputaspirasis'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengaduan-'.date('Y-m-d').'.pdf');
    }
}
