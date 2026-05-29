<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratKeluar::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_surat', 'like', "%$search%")
                  ->orWhere('penerima', 'like', "%$search%")
                  ->orWhere('perihal', 'like', "%$search%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $suratKeluars   = $query->latest()->paginate(10)->withQueryString();
        $kategoris      = KategoriSurat::all();
        $totalTerkirim  = SuratKeluar::where('status', 'Terkirim')->count();
        $menungguTTD    = SuratKeluar::where('status', 'Pending TTD')->count();
        $selesai        = SuratKeluar::where('status', 'Terkirim')->count();

        return view('surat_keluar.index', compact('suratKeluars', 'kategoris', 'totalTerkirim', 'menungguTTD', 'selesai'));
    }

    public function create()
    {
        $kategoris = KategoriSurat::all();
        return view('surat_keluar.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat'  => 'required|string|max:100',
            'penerima'     => 'required|string|max:100',
            'perihal'      => 'required|string|max:255',
            'tanggal_surat'=> 'required|date',
            'waktu_surat'  => 'nullable|string',
            'status'       => 'required|string',
            'kategori_id'  => 'required|exists:kategori_surats,id',
            'file'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('surat_keluar', 'public');
        }

        SuratKeluar::create($data);
        return redirect()->route('surat_keluar.index')->with('success', 'Surat keluar berhasil ditambahkan!');
    }

    public function show(SuratKeluar $suratKeluar)
    {
        $suratKeluar->load('kategori');
        return view('surat_keluar.show', compact('suratKeluar'));
    }

    public function edit(SuratKeluar $suratKeluar)
    {
        $kategoris = KategoriSurat::all();
        return view('surat_keluar.edit', compact('suratKeluar', 'kategoris'));
    }

    public function update(Request $request, SuratKeluar $suratKeluar)
    {
        $data = $request->validate([
            'nomor_surat'  => 'required|string|max:100',
            'penerima'     => 'required|string|max:100',
            'perihal'      => 'required|string|max:255',
            'tanggal_surat'=> 'required|date',
            'waktu_surat'  => 'nullable|string',
            'status'       => 'required|string',
            'kategori_id'  => 'required|exists:kategori_surats,id',
            'file'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('surat_keluar', 'public');
        }

        $suratKeluar->update($data);
        return redirect()->route('surat_keluar.index')->with('success', 'Surat keluar berhasil diperbarui!');
    }

    public function destroy(SuratKeluar $suratKeluar)
    {
        $suratKeluar->delete();
        return redirect()->route('surat_keluar.index')->with('success', 'Surat keluar berhasil dihapus!');
    }
}
