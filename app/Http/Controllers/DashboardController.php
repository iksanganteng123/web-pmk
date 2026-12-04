<?php

namespace App\Http\Controllers;

use App\Models\Kelurahan;
use App\Models\Umkm;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data UMKM
        $totalUmkm = Umkm::count();
        $totalKelurahan = Kelurahan::count();

        $totalTenagaKerja = Umkm::sum('tenaga_kerja_laki')
            + Umkm::sum('tenaga_kerja_perempuan');

        $totalInvestasi = Umkm::sum('nilai_investasi');

        // Data jumlah UMKM setiap kelurahan
        $kelurahan = Kelurahan::withCount('umkm')
            ->orderBy('nama_kelurahan')
            ->get();

        // Monitoring pencapaian target kelurahan
        $kelurahanTercapai = $kelurahan->filter(function ($item) {
            return $item->target_umkm > 0
                && $item->umkm_count >= $item->target_umkm;
        })->count();

        $kelurahanBelumTercapai = $totalKelurahan - $kelurahanTercapai;

        $totalTarget = $kelurahan->sum('target_umkm');

        $persentaseTarget = $totalTarget > 0
            ? min(100, round(($totalUmkm / $totalTarget) * 100))
            : 0;

        // Data UMKM terbaru
        $umkmTerbaru = Umkm::with('kelurahan')
            ->latest('created_at')
            ->take(2)
            ->get();

        return view('dashboard', compact(
            'totalUmkm',
            'totalKelurahan',
            'totalTenagaKerja',
            'totalInvestasi',
            'kelurahan',
            'kelurahanTercapai',
            'kelurahanBelumTercapai',
            'totalTarget',
            'persentaseTarget',
            'umkmTerbaru'
        ));
    }
}