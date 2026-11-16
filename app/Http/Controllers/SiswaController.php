<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::withCount('inputaspirasi')->orderBy('nis')->get();

        return view('pages.siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('pages.siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => ['required', 'numeric', 'unique:siswas,nis'],
            'kelas' => ['required', 'string', 'max:10'],
        ], [], [
            'nis' => 'NIS',
            'kelas' => 'kelas',
        ]);

        Siswa::create($request->only('nis', 'kelas'));

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        return view('pages.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'kelas' => ['required', 'string', 'max:10'],
        ], [], [
            'kelas' => 'kelas',
        ]);

        $siswa->update($request->only('kelas'));

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
