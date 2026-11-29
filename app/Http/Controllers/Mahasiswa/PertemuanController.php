<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pertemuan;
use App\Models\ProgressMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PertemuanController extends Controller
{
    public function show($id)
    {
        $pertemuan = Pertemuan::findOrFail($id);

        $pertemuanSebelumnya = Pertemuan::where('kelas_id', $pertemuan->kelas_id)
            ->where('pertemuan_ke', '<', $pertemuan->pertemuan_ke)
            ->orderBy('pertemuan_ke', 'desc')
            ->first();

        $bolehAkses = true;

        if ($pertemuanSebelumnya) {
            $bolehAkses = ProgressMahasiswa::where([
                'mahasiswa_id' => Auth::id(),
                'pertemuan_id' => $pertemuanSebelumnya->id,
                'selesai' => true,
            ])->exists();
        }

        if (!$bolehAkses) {
            return redirect()->back()->withErrors(
                'Selesaikan pertemuan sebelumnya terlebih dahulu.'
            );
        }

        $alreadyDone = ProgressMahasiswa::where([
            'mahasiswa_id' => \Illuminate\Support\Facades\Auth::id(),
            'pertemuan_id' => $pertemuan->id,
            'selesai' => true,
        ])->exists();

        return view('mahasiswa.pertemuan.show', compact('pertemuan', 'alreadyDone'));


        return view('mahasiswa.pertemuan.show', compact('pertemuan'));
    }

    public function selesai($id)
    {
        $pertemuan = Pertemuan::findOrFail($id);

        ProgressMahasiswa::updateOrCreate(
            [
                'mahasiswa_id' => \Illuminate\Support\Facades\Auth::id(),
                'pertemuan_id' => $pertemuan->id,
            ],
            [
                'selesai' => true,
            ]
        );

        return redirect()
            ->route('mahasiswa.pertemuan.show', $pertemuan->id)
            ->with('success', 'Pertemuan berhasil diselesaikan.');
    }

}
