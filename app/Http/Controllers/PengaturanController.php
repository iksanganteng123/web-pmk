<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelurahan;
use App\Models\PengaturanLaporan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    /**
     * Menampilkan halaman pengaturan.
     */
    public function index()
    {
        // Pengaturan Pengguna
        $pengguna = User::orderBy('nama', 'asc')->get();

        // Pengaturan Target
        $kelurahan = Kelurahan::withCount('umkm')
            ->orderBy('nama_kelurahan', 'asc')
            ->get();

        // Format Laporan
        $formatLaporan = PengaturanLaporan::first();

        return view('pengaturan.index', compact(
            'pengguna',
            'kelurahan',
            'formatLaporan'
        ));
    }

    /**
     * Menambahkan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['Ketua PMK', 'Staf PMK'])],
        ]);

        User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'aktif' => true,
        ]);

        return redirect()
            ->route('pengaturan.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, $id_user)
    {
        $user = User::findOrFail($id_user);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['Ketua PMK', 'Staf PMK'])],
        ]);

        $user->nama = $validated['nama'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('pengaturan.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun pengguna.
     */
    public function toggleStatus($id_user)
    {
        $user = User::findOrFail($id_user);

        if (auth()->id() == $user->id_user) {
            return back()->with(
                'error',
                'Anda tidak dapat menonaktifkan akun yang sedang digunakan.'
            );
        }

        $user->aktif = !$user->aktif;
        $user->save();

        $pesan = $user->aktif
            ? 'Akun pengguna berhasil diaktifkan.'
            : 'Akun pengguna berhasil dinonaktifkan.';

        return redirect()
            ->route('pengaturan.index')
            ->with('success', $pesan);
    }

    /**
     * Memperbarui target UMKM kelurahan.
     */
    public function updateTarget(Request $request, $id_kelurahan)
    {
        $validated = $request->validate([
            'target_umkm' => ['required', 'integer', 'min:0'],
        ]);

        $kelurahan = Kelurahan::findOrFail($id_kelurahan);

        $kelurahan->target_umkm = $validated['target_umkm'];
        $kelurahan->save();

        return redirect()
            ->route('pengaturan.index')
            ->with('success', 'Target UMKM berhasil diperbarui.');
    }

    /**
     * Menyimpan pengaturan format laporan.
     */
    public function updateFormatLaporan(Request $request)
    {
        $validated = $request->validate([
            'judul_laporan' => ['required', 'string', 'max:255'],
            'nama_instansi' => ['required', 'string', 'max:200'],
            'alamat_instansi' => ['required', 'string', 'max:255'],
            'penandatangan' => ['required', 'string', 'max:150'],
            'tampilkan_target' => ['nullable', 'boolean'],
        ]);

        // Mengambil pengaturan yang sudah ada.
        // Jika belum ada, buat data pengaturan baru.
        $formatLaporan = PengaturanLaporan::firstOrNew();

        $formatLaporan->judul_laporan = $validated['judul_laporan'];
        $formatLaporan->nama_instansi = $validated['nama_instansi'];
        $formatLaporan->alamat_instansi = $validated['alamat_instansi'];
        $formatLaporan->penandatangan = $validated['penandatangan'];
        $formatLaporan->tampilkan_target = $request->boolean('tampilkan_target');

        $formatLaporan->save();

        return redirect()
            ->route('pengaturan.index')
            ->with('success', 'Format laporan berhasil disimpan.');
    }
}
