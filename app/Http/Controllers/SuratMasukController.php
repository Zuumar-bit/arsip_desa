<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratMasuk::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_surat', 'like', "%$search%")
                  ->orWhere('pengirim', 'like', "%$search%")
                  ->orWhere('perihal', 'like', "%$search%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $suratMasuks = $query->latest()->paginate(10)->withQueryString();
        $kategoris   = KategoriSurat::all();
        $totalBulanIni = SuratMasuk::whereMonth('created_at', now()->month)->count();
        $menungguDisposisi = SuratMasuk::where('status', 'Menunggu')->count();

        return view('surat_masuk.index', compact('suratMasuks', 'kategoris', 'totalBulanIni', 'menungguDisposisi'));
    }

    public function create()
    {
        $kategoris = KategoriSurat::all();
        return view('surat_masuk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat'  => 'required|string|max:100',
            'pengirim'     => 'required|string|max:100',
            'perihal'      => 'required|string|max:255',
            'tanggal_surat'=> 'required|date',
            'waktu_surat'  => 'nullable|string',
            'status'       => 'required|string',
            'kategori_id'  => 'required|exists:kategori_surats,id',
            'file'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('surat_masuk', 'public');
        }

        SuratMasuk::create($data);
        return redirect()->route('surat_masuk.index')->with('success', 'Surat masuk berhasil ditambahkan!');
    }

    public function show(SuratMasuk $suratMasuk)
    {
        $suratMasuk->load('kategori', 'disposisis');
        return view('surat_masuk.show', compact('suratMasuk'));
    }

    public function edit(SuratMasuk $suratMasuk)
    {
        $kategoris = KategoriSurat::all();
        return view('surat_masuk.edit', compact('suratMasuk', 'kategoris'));
    }

    public function update(Request $request, SuratMasuk $suratMasuk)
    {
        $data = $request->validate([
            'nomor_surat'  => 'required|string|max:100',
            'pengirim'     => 'required|string|max:100',
            'perihal'      => 'required|string|max:255',
            'tanggal_surat'=> 'required|date',
            'waktu_surat'  => 'nullable|string',
            'status'       => 'required|string',
            'kategori_id'  => 'required|exists:kategori_surats,id',
            'file'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('surat_masuk', 'public');
        }

        $suratMasuk->update($data);
        return redirect()->route('surat_masuk.index')->with('success', 'Surat masuk berhasil diperbarui!');
    }

    public function destroy(SuratMasuk $suratMasuk)
    {
        $suratMasuk->delete();
        return redirect()->route('surat_masuk.index')->with('success', 'Surat masuk berhasil dihapus!');
    }
}
