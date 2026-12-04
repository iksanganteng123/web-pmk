<?php

namespace App\Http\Controllers;

use App\Models\Kelurahan;
use App\Models\Umkm;
use App\Models\PengaturanLaporan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Ringkasan seluruh data
        $totalUmkm = Umkm::count();
        $totalKelurahan = Kelurahan::count();
        $totalTarget = Kelurahan::sum('target_umkm');

        $persentaseTarget = $totalTarget > 0
            ? round(($totalUmkm / $totalTarget) * 100, 1)
            : 0;

        // Daftar kelurahan untuk pilihan filter
        $daftarKelurahan = Kelurahan::orderBy('nama_kelurahan')
            ->get();

        // Rekapitulasi UMKM per kelurahan
        $kelurahan = Kelurahan::withCount('umkm')
            ->when($request->filled('kelurahan_id'), function ($query) use ($request) {
                $query->where('id_kelurahan', $request->kelurahan_id);
            })
            ->orderBy('nama_kelurahan')
            ->get();

        // Pengaturan format laporan
        $formatLaporan = PengaturanLaporan::first();

        return view('laporan.index', compact(
            'totalUmkm',
            'totalKelurahan',
            'totalTarget',
            'persentaseTarget',
            'daftarKelurahan',
            'kelurahan',
            'formatLaporan'
        ));
    }

    public function downloadPdf(Request $request)
    {
        // Ambil data kelurahan sesuai filter
        $kelurahan = Kelurahan::withCount('umkm')
            ->when($request->filled('kelurahan_id'), function ($query) use ($request) {
                $query->where('id_kelurahan', $request->kelurahan_id);
            })
            ->orderBy('nama_kelurahan')
            ->get();

        // Ambil pengaturan format laporan
        $formatLaporan = PengaturanLaporan::first();

        // Buat dokumen PDF
        $pdf = Pdf::loadView('laporan.pdf', compact(
            'kelurahan',
            'formatLaporan'
        ))->setPaper('a4', 'landscape');

        // Nama file otomatis berdasarkan tanggal
        $namaFile = 'Laporan_Rekapitulasi_UMKM_' . now()->format('d-m-Y') . '.pdf';

        return $pdf->stream($namaFile);
    }
}
