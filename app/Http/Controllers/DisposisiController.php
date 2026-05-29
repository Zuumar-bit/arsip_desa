<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;

class DisposisiController extends Controller
{
    public function index(Request $request)
    {
        $query = Disposisi::with('suratMasuk');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('suratMasuk', function($q) use ($search) {
                $q->where('nomor_surat', 'like', "%$search%")
                  ->orWhere('perihal', 'like', "%$search%");
            });
        }

        $disposisis    = $query->latest()->paginate(10)->withQueryString();
        $suratMenunggu = SuratMasuk::where('status', 'Menunggu')->with('kategori')->get();

        return view('disposisi.index', compact('disposisis', 'suratMenunggu'));
    }

    public function create()
    {
        $suratMasuks = SuratMasuk::where('status', 'Menunggu')->get();
        return view('disposisi.create', compact('suratMasuks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'surat_masuk_id'    => 'required|exists:surat_masuks,id',
            'penerima_disposisi'=> 'required|string|max:255',
            'instruksi'         => 'nullable|string',
            'prioritas'         => 'required|in:Sangat Segera,Segera,Biasa',
            'tanggal_disposisi' => 'nullable|date',
        ]);
        $data['status'] = 'Menunggu';

        Disposisi::create($data);

        // Update status surat masuk
        SuratMasuk::find($data['surat_masuk_id'])->update(['status' => 'Terdisposisi']);

        return redirect()->route('disposisi.index')->with('success', 'Disposisi berhasil dikirim!');
    }

    public function show(Disposisi $disposisi)
    {
        $disposisi->load('suratMasuk');
        return view('disposisi.show', compact('disposisi'));
    }

    public function edit(Disposisi $disposisi)
    {
        $suratMasuks = SuratMasuk::all();
        return view('disposisi.edit', compact('disposisi', 'suratMasuks'));
    }

    public function update(Request $request, Disposisi $disposisi)
    {
        $data = $request->validate([
            'penerima_disposisi'=> 'required|string|max:255',
            'instruksi'         => 'nullable|string',
            'prioritas'         => 'required|in:Sangat Segera,Segera,Biasa',
            'status'            => 'required|string',
            'tanggal_disposisi' => 'nullable|date',
        ]);

        $disposisi->update($data);
        return redirect()->route('disposisi.index')->with('success', 'Disposisi berhasil diperbarui!');
    }

    public function destroy(Disposisi $disposisi)
    {
        $disposisi->delete();
        return redirect()->route('disposisi.index')->with('success', 'Disposisi berhasil dihapus!');
    }
}
