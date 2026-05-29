<?php

namespace App\Http\Controllers;

use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class KategoriSuratController extends Controller
{
    public function index()
    {
        $kategoris = KategoriSurat::withCount(['suratMasuks', 'suratKeluars'])->paginate(15);
        return view('kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:100|unique:kategori_surats,nama']);
        KategoriSurat::create($data);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, KategoriSurat $kategori)
    {
        $data = $request->validate(['nama' => 'required|string|max:100|unique:kategori_surats,nama,' . $kategori->id]);
        $kategori->update($data);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(KategoriSurat $kategori)
    {
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
