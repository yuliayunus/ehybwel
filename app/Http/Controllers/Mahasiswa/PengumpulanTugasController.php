<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PengumpulanTugasController extends Controller
{
    public function store(Request $request, $tugasId)
    {
        $tugas = Tugas::findOrFail($tugasId);

        if ($tugas->isLocked() && !$tugas->allow_late) {
            return back()->with('error', 'Tugas sudah ditutup');
        }

        $request->validate([
            'file' => 'required|mimes:pdf,doc,docx,pptx,xlsx,zip,rar|max:20480',
        ], [
            'file.max' => 'Ukuran file maksimal adalah 20MB.',
            'file.mimes' => 'Format file harus berupa PDF, Word, ZIP, atau RAR.',
        ]);

        $mahasiswaId = Auth::id();

        // Cek apakah sudah pernah upload
        $existing = PengumpulanTugas::where('tugas_id', $tugasId)
                        ->where('mahasiswa_id', $mahasiswaId)
                        ->first();

        // Jika sudah dinilai dosen, tidak boleh upload ulang
        if ($existing && !is_null($existing->nilai)) {
            return back()->with('error', 'Tugas sudah dinilai dan tidak bisa diupload ulang');
        }

        if ($existing && $existing->file_path) {
            Storage::disk('public')->delete($existing->file_path);
        }

        // Upload file baru
        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $path = $file->store('tugas', 'public');


        // Sistem nilai otomatis sederhana
        $deadline = Carbon::parse($tugas->deadline);

        if (now()->greaterThan($deadline)) {
            $nilaiOtomatis = 80; // lewat deadline
        } else {
            $nilaiOtomatis = $tugas->max_nilai ?? 100; 

        PengumpulanTugas::updateOrCreate(
            [
                'tugas_id' => $tugasId,
                'mahasiswa_id' => $mahasiswaId,
            ],
            [
                'file_path' => $path,
                'file_name' => $originalName,
                'submitted_at' => now(),
                'nilai' => $nilaiOtomatis
            ]
        );

        return back()->with('success', 'Tugas berhasil dikumpulkan');
        }

    
    }

}
