<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('inputaspirasi')->orderBy('keterangan')->get();

        return view('pages.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('pages.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => ['required', 'string', 'max:30', 'unique:kategoris,keterangan'],
        ], [], ['keterangan' => 'keterangan']);

        Kategori::create($request->only('keterangan'));

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('pages.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'keterangan' => ['required', 'string', 'max:30', 'unique:kategoris,keterangan,'.$kategori->id],
        ], [], ['keterangan' => 'keterangan']);

        $kategori->update($request->only('keterangan'));

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
