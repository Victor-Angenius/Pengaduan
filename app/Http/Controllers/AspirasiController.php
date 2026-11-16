<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function index()
    {
        $aspirasis = Aspirasi::with(['inputaspirasi.siswa', 'inputaspirasi.kategori'])
            ->latest()
            ->get();

        return view('pages.aspirasi.index', compact('aspirasis'));
    }

    /**
     * Menampilkan form tanggapan untuk sebuah pengaduan.
     */
    public function show($id)
    {
        $inputaspirasi = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])->findOrFail($id);

        return view('pages.aspirasi.create', compact('inputaspirasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'input_aspirasi_id' => ['required', 'exists:input_aspirasis,id'],
            'status' => ['required', 'in:Menunggu,Proses,Selesai'],
            'feedback' => ['required', 'string', 'max:2000'],
        ], [], [
            'input_aspirasi_id' => 'pengaduan',
            'status' => 'status',
            'feedback' => 'feedback',
        ]);

        Aspirasi::create($request->only('input_aspirasi_id', 'status', 'feedback'));

        return redirect()->route('inputaspirasi.show', $request->input_aspirasi_id)
            ->with('success', 'Tanggapan berhasil disimpan.');
    }

    public function edit(Aspirasi $aspirasi)
    {
        $inputaspirasi = $aspirasi->inputaspirasi()->with(['siswa', 'kategori'])->firstOrFail();

        return view('pages.aspirasi.edit', compact('aspirasi', 'inputaspirasi'));
    }

    public function update(Request $request, Aspirasi $aspirasi)
    {
        $request->validate([
            'status' => ['required', 'in:Menunggu,Proses,Selesai'],
            'feedback' => ['required', 'string', 'max:2000'],
        ], [], [
            'status' => 'status',
            'feedback' => 'feedback',
        ]);

        $aspirasi->update($request->only('status', 'feedback'));

        return redirect()->route('inputaspirasi.show', $aspirasi->input_aspirasi_id)
            ->with('success', 'Tanggapan berhasil diperbarui.');
    }

    public function destroy(Aspirasi $aspirasi)
    {
        $inputAspirasiId = $aspirasi->input_aspirasi_id;
        $aspirasi->delete();

        return redirect()->route('inputaspirasi.show', $inputAspirasiId)
            ->with('success', 'Tanggapan berhasil dihapus.');
    }
}
