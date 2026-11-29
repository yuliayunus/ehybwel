<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MahasiswaImport;

class UserController extends Controller
{
    /* =========================
     * LIST USER
     * ========================= */
    public function index()
    {
        $users = User::orderBy('role')->orderBy('name')->get();
        return view('admin.pengguna.index', compact('users'));
    }

    /* =========================
     * TAMBAH DOSEN (MANUAL)
     * ========================= */
    public function createDosen()
    {
        return view('admin.pengguna.create-dosen');
    }

    public function storeDosen(Request $request)
    {
        $request->validate([
            'nidn'     => 'required|unique:users,username',
            'name'     => 'required|string',
            'password' => 'required|min:6',
        ]);

        User::create([
            'username' => $request->nidn,
            'name'     => $request->name,
            'role'     => 'dosen',
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun dosen berhasil ditambahkan');
    }

    /* =========================
     * IMPORT MAHASISWA
     * ========================= */
    public function importForm()
    {
        return view('admin.pengguna.import-mahasiswa');
    }

    private function generatePassword($nama)
    {
        $nama = strtolower(preg_replace('/\s+/', '', $nama));

        $awal = substr($nama, 0, 2);
        $akhir = substr($nama, -2);
        $angka = rand(1000, 9999);

        return $awal . $angka . $akhir;
    }


 public function importMahasiswa(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt',
        ], [
            'file.mimes' => 'File harus berformat .csv (simpan Excel Anda sebagai CSV terlebih dahulu).',
        ]);

        $file = $request->file('file');

        DB::beginTransaction();

        try {
            $generatedAccounts = [];
            $handle = fopen($file->getRealPath(), 'r');

            // 1. Deteksi otomatis delimiter (, atau ;) dari baris pertama
            $firstLine = fgets($handle);
            $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine); // Hapus karakter BOM Excel
            $delimiter = str_contains($firstLine, ';') ? ';' : ',';
            rewind($handle);

            // 2. Baca header & deteksi apakah kolom pertama adalah "no" atau langsung "nobp"
            $header = fgetcsv($handle, 1000, $delimiter);
            $header = array_map(fn($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $h))), $header);

            $hasNoColumn = in_array($header[0] ?? '', ['no', 'nomor', '#']);
            $idxNobp = $hasNoColumn ? 1 : 0;
            $idxNama = $hasNoColumn ? 2 : 1;

            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                $nobp = trim($row[$idxNobp] ?? '');
                $nama = trim($row[$idxNama] ?? '');

                if (!$nobp || !$nama) {
                    continue;
                }

                if (User::where('username', $nobp)->exists()) {
                    continue;
                }

                $passwordPlain = $this->generatePassword($nama);

                User::create([
                    'name'     => $nama,
                    'username' => $nobp,
                    'role'     => 'mahasiswa',
                    'password' => Hash::make($passwordPlain),
                ]);

                $generatedAccounts[] = [
                    'username' => $nobp,
                    'name'     => $nama,
                    'password' => $passwordPlain,
                ];
            }

            fclose($handle);

            // 3. Jika tidak ada 1 pun akun yang terbuat, batalkan dan beri tahu alasannya
            if (count($generatedAccounts) === 0) {
                DB::rollBack();
                return back()->withErrors('Tidak ada akun yang diimport. Pastikan format kolom CSV adalah (nobp, nama) atau (no, nobp, nama), dan data belum terdaftar sebelumnya.');
            }

            // ===== BUAT FILE CSV PASSWORD =====
            if (!is_dir(storage_path('app/public'))) {
                mkdir(storage_path('app/public'), 0755, true);
            }

            $fileName = 'akun_mahasiswa_' . now()->format('Ymd_His') . '.csv';
            $filePath = storage_path('app/public/' . $fileName);

            $out = fopen($filePath, 'w');
            fputcsv($out, ['Username', 'Nama', 'Password']);

            foreach ($generatedAccounts as $acc) {
                fputcsv($out, $acc);
            }

            fclose($out);

            DB::commit();

            session()->flash('success', count($generatedAccounts) . ' akun mahasiswa berhasil diimport');
            session()->flash('download', asset('storage/' . $fileName));

            return redirect()->route('admin.pengguna.index');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Gagal import: ' . $e->getMessage());
        }
    }



    /* =========================
     * EDIT USER
     * ========================= */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.pengguna.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'role' => 'required|in:admin,dosen,mahasiswa',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil diperbarui');
    }

    /* =========================
     * HAPUS USER
     * ========================= */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri');
        }

        $user->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus');
    }
}
