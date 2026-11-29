<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;

class MateriController extends Controller
{
    public function download($id)
    {
        $materi = Materi::findOrFail($id);

        if (!$materi->file_path) {
            abort(404);
        }

        return response()->download(
            storage_path('app/public/' . $materi->file_path),
            $materi->file_name ?? basename($materi->file_path)
        );
    }

}
