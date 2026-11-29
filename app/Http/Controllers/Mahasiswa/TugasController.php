<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;

class TugasController extends Controller
{
    public function download($id)
    {
        $tugas = Tugas::findOrFail($id);

        if (!$tugas->file_path) {
            abort(404);
        }

        return response()->download(
            storage_path('app/public/' . $tugas->file_path),
            $tugas->file_name ?? basename($tugas->file_path)
        );
    }
}
