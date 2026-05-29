<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSuratMasuk   = SuratMasuk::count();
        $totalSuratKeluar  = SuratKeluar::count();
        $totalDisposisi    = Disposisi::count();
        $menungguDisposisi = Disposisi::where('status', 'Menunggu')->count();

        $aktivitasTerkini = SuratMasuk::with('kategori')
            ->latest()
            ->take(5)
            ->get();

        $chartData = [];
        $months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = [
                'bulan'  => $months[$i - 1],
                'masuk'  => SuratMasuk::whereMonth('created_at', $i)->count(),
                'keluar' => SuratKeluar::whereMonth('created_at', $i)->count(),
            ];
        }

        return view('dashboard', compact(
            'totalSuratMasuk', 'totalSuratKeluar', 'totalDisposisi',
            'menungguDisposisi', 'aktivitasTerkini', 'chartData'
        ));
    }
}
