<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Kelurahan;
use App\Models\Pemasaran;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DataUmkmController extends Controller
{
    // Menampilkan halaman arsip Data UMKM
    public function index(Request $request)
    {
        $query = Umkm::with([
            'kelurahan',
            'pemasaran',
            'bahanBaku'
        ])->orderByDesc('created_at');

        if ($request->filled('cari')) {
            $keyword = $request->cari;

            $query->where(function ($q) use ($keyword) {
                $q->where('nib', 'like', "%{$keyword}%")
                    ->orWhere('nama_usaha', 'like', "%{$keyword}%")
                    ->orWhere('nama_pemilik', 'like', "%{$keyword}%")
                    ->orWhere('no_hp', 'like', "%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('kelurahan_id')) {
            $query->where('kelurahan_id', $request->kelurahan_id);
        }

        $perPage = (int) $request->input('per_page', 5);

        if (!in_array($perPage, [5, 10, 25, 50], true)) {
            $perPage = 5;
        }

        $umkm = $query->paginate($perPage)->withQueryString();

        $kelurahan = Kelurahan::orderBy('nama_kelurahan')->get();

        $pemasaran = Pemasaran::orderBy('nama_pemasaran')->get();

        $bahanBaku = BahanBaku::orderBy('nama_bahan_baku')->get();

        return view('data_umkm.index', compact(
            'umkm',
            'kelurahan',
            'pemasaran',
            'bahanBaku'
        ));
    }

    // Menyimpan Data UMKM baru
    public function store(Request $request)
    {
        $validated = $this->validateUmkm($request);

        DB::transaction(function () use ($validated) {
            $umkm = Umkm::create($validated['data']);

            $umkm->pemasaran()->sync($validated['pemasaran']);

            $umkm->bahanBaku()->sync($validated['bahan_baku']);
        });

        return redirect()
            ->route('data-umkm.index')
            ->with('success', 'Data UMKM berhasil ditambahkan.');
    }

    // Memperbarui Data UMKM
    public function update(Request $request, $id)
    {
        $umkm = Umkm::findOrFail($id);

        $validated = $this->validateUmkm($request);

        DB::transaction(function () use ($umkm, $validated) {
            $umkm->update($validated['data']);

            $umkm->pemasaran()->sync($validated['pemasaran']);

            $umkm->bahanBaku()->sync($validated['bahan_baku']);
        });

        return redirect()
            ->route('data-umkm.index')
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    // Menghapus Data UMKM
    public function destroy($id)
    {
        $umkm = Umkm::findOrFail($id);

        DB::transaction(function () use ($umkm) {
            $umkm->pemasaran()->detach();

            $umkm->bahanBaku()->detach();

            $umkm->delete();
        });

        return redirect()
            ->route('data-umkm.index')
            ->with('success', 'Data UMKM berhasil dihapus.');
    }

    // Validasi data tambah dan edit
    private function validateUmkm(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:255'],
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],

            'kelurahan_id' => [
                'required',
                Rule::exists('kelurahan', 'id_kelurahan'),
            ],

            'alamat' => ['required', 'string'],
            'nib' => ['nullable', 'string', 'max:50'],
            'kbli' => ['nullable', 'string', 'max:50'],

            'modal_usaha' => ['nullable', 'numeric', 'min:0'],
            'omzet' => ['nullable', 'numeric', 'min:0'],
            'nilai_investasi' => ['nullable', 'numeric', 'min:0'],

            'tenaga_kerja_laki' => ['nullable', 'integer', 'min:0'],
            'tenaga_kerja_perempuan' => ['nullable', 'integer', 'min:0'],

            'pemasaran' => ['nullable', 'array'],
            'pemasaran.*' => [
                'integer',
                Rule::exists('pemasaran', 'id_pemasaran'),
            ],

            'bahan_baku' => ['nullable', 'array'],
            'bahan_baku.*' => [
                'integer',
                Rule::exists('bahan_baku', 'id_bahan_baku'),
            ],
        ]);

        // Mengubah input angka yang kosong menjadi 0
        // agar tidak tersimpan sebagai NULL di database.
        $validated['modal_usaha'] = $validated['modal_usaha'] ?? 0;
        $validated['omzet'] = $validated['omzet'] ?? 0;
        $validated['nilai_investasi'] = $validated['nilai_investasi'] ?? 0;
        $validated['tenaga_kerja_laki'] = $validated['tenaga_kerja_laki'] ?? 0;
        $validated['tenaga_kerja_perempuan'] = $validated['tenaga_kerja_perempuan'] ?? 0;

        // Memisahkan data utama dan data relasi
        $data = collect($validated)
            ->except(['pemasaran', 'bahan_baku'])
            ->toArray();

        return [
            'data' => $data,
            'pemasaran' => $validated['pemasaran'] ?? [],
            'bahan_baku' => $validated['bahan_baku'] ?? [],
        ];
    }
}
