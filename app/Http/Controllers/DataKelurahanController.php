<?php

namespace App\Http\Controllers;

use App\Models\Kelurahan;
use App\Models\Umkm;

class DataKelurahanController extends Controller
{
    public function index()
    {
        $kelurahan = Kelurahan::withCount('umkm')
            ->orderBy('nama_kelurahan', 'asc')
            ->paginate(10);

        // Ringkasan seluruh data, bukan hanya data pada halaman aktif.
        $totalKelurahan = Kelurahan::count();
        $totalUmkm = Umkm::count();
        $totalTarget = Kelurahan::sum('target_umkm');

        $persentaseKeseluruhan = $totalTarget > 0
            ? round(($totalUmkm / $totalTarget) * 100, 1)
            : 0;

        return view('data_kelurahan.index', compact(
            'kelurahan',
            'totalKelurahan',
            'totalUmkm',
            'totalTarget',
            'persentaseKeseluruhan'
        ));
    }
}
