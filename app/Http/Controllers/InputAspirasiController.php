<?php

namespace App\Http\Controllers;

use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class InputAspirasiController extends Controller
{
    /**
     * Halaman depan: form pengaduan, kategori, dan pengaduan terbaru.
     */
    public function welcome()
    {
        $kategoris = Kategori::orderBy('keterangan')->get();
        $inputaspirasis = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('kategoris', 'inputaspirasis'));
    }

    public function index()
    {
        $inputaspirasis = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
            ->latest()
            ->get();

        return view('pages.inputaspirasi.index', compact('inputaspirasis'));
    }

    /**
     * Menyimpan pengaduan dari halaman depan (tanpa login).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => ['required', 'numeric'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'lokasi' => ['required', 'string', 'max:50'],
            'keterangan' => ['required', 'string', 'max:255'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [], [
            'nis' => 'NIS',
            'kategori_id' => 'kategori',
            'lokasi' => 'lokasi',
            'keterangan' => 'keterangan',
            'foto' => 'foto',
        ]);

        if (! Siswa::where('nis', $request->nis)->exists()) {
            return redirect('/#lapor')->withInput()
                ->with('message', 'NIS belum terdaftar. Harap hubungi Admin.')
                ->with('message_type', 'danger');
        }

        $foto = $request->file('foto');
        $name = time().'_'.uniqid().'.'.$foto->getClientOriginalExtension();
        $foto->move(public_path('foto'), $name);

        InputAspirasi::create([
            'nis' => $request->nis,
            'kategori_id' => $request->kategori_id,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
            'foto' => $name,
        ]);

        return redirect('/#lapor')
            ->with('message', 'Pengaduan berhasil ditambahkan.')
            ->with('message_type', 'success');
    }

    public function show(InputAspirasi $inputaspirasi)
    {
        $inputaspirasi->load(['siswa', 'kategori', 'aspirasi']);

        return view('pages.inputaspirasi.detail', compact('inputaspirasi'));
    }

    public function edit(InputAspirasi $inputaspirasi)
    {
        $kategoris = Kategori::orderBy('keterangan')->get();

        return view('pages.inputaspirasi.edit', compact('inputaspirasi', 'kategoris'));
    }

    public function update(Request $request, InputAspirasi $inputaspirasi)
    {
        $request->validate([
            'nis' => ['required', 'numeric', 'exists:siswas,nis'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'lokasi' => ['required', 'string', 'max:50'],
            'keterangan' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [], [
            'nis' => 'NIS',
            'kategori_id' => 'kategori',
            'lokasi' => 'lokasi',
            'keterangan' => 'keterangan',
            'foto' => 'foto',
        ]);

        $data = $request->only('nis', 'kategori_id', 'lokasi', 'keterangan');

        if ($request->hasFile('foto')) {
            $oldFoto = public_path('foto/'.$inputaspirasi->foto);
            if (File::exists($oldFoto)) {
                File::delete($oldFoto);
            }

            $foto = $request->file('foto');
            $name = time().'_'.uniqid().'.'.$foto->getClientOriginalExtension();
            $foto->move(public_path('foto'), $name);
            $data['foto'] = $name;
        }

        $inputaspirasi->update($data);

        return redirect()->route('inputaspirasi.show', $inputaspirasi->id)
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    public function destroy(InputAspirasi $inputaspirasi)
    {
        $foto = public_path('foto/'.$inputaspirasi->foto);
        if (File::exists($foto)) {
            File::delete($foto);
        }

        $inputaspirasi->delete();

        return redirect()->route('inputaspirasi.index')->with('success', 'Pengaduan berhasil dihapus.');
    }

    public function profil()
    {
        return view('profil');
    }

    public function search()
    {
        $inputaspirasis = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
            ->latest()
            ->get();

        return view('search', compact('inputaspirasis'));
    }
}
