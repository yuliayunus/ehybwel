<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use ZipArchive;
use App\Notifications\LmsNotification;


class TugasController extends Controller
{
    // ===============================
    // LIST TUGAS DALAM 1 PERTEMUAN
    // ===============================
    public function index(Section $section)
    {
        if ($section->kelas->dosen_id !== Auth::id()) {
            abort(403);
        }

        $section->load('tugas');

        return view('dosen.tugas.index', compact('section'));
    }

    // ===============================
    // BUAT TUGAS
    // ===============================
    public function store(Request $request, Section $section)
    {
        // Pastikan hanya dosen pemilik kelas yang bisa membuat tugas
        if ($section->kelas->dosen_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'judul' => 'required',
            'deadline' => 'required|date',
            'file' => 'required|mimes:pdf,doc,docx,pptx,xlsx,zip,rar|max:20480',
        ], [
            'file.max' => 'Ukuran file maksimal adalah 20MB.',
            'file.mimes' => 'Format file harus berupa PDF, Word, ZIP, atau RAR.',
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {

            $file = $request->file('file');

            // Simpan file dengan nama random
            $filePath = $file->store('tugas', 'public');

            // Simpan nama asli file
            $fileName = $file->getClientOriginalName();
        }

        // Buat tugas
        $tugas = Tugas::create([
            'section_id'       => $section->id,
            'judul'            => $request->judul,
            'deskripsi'        => $request->deskripsi,
            'deadline'         => $request->deadline,
            'file_path'        => $filePath,
            'file_name'        => $fileName,
            'max_nilai'        => $request->max_nilai ?? 100,
            'allow_late'       => $request->allow_late ?? false,
            'tipe_pengumpulan' => 'file'
        ]);

        // Kirim notifikasi ke seluruh mahasiswa di kelas
        $section->load('kelas.mahasiswa');

        foreach ($section->kelas->mahasiswa as $mhs) {

            $mhs->notify(new LmsNotification([
                'title' => 'Tugas Baru Ditambahkan',
                'message' => 'Dosen '.$section->kelas->dosen->name.
                            ' menambahkan tugas: '.$request->judul,
                'url' => route('mahasiswa.section.show', $section->id),
            ]));

        }


        return back()->with('success', 'Tugas berhasil dibuat');
    }


    // ===============================
    // DETAIL TUGAS + SUBMISSION
    // ===============================
    public function show($id)
    {
        $tugas = Tugas::with([
            'section.kelas.mahasiswa',
            'pengumpulanTugas.mahasiswa'
        ])->findOrFail($id);

        // SECURITY CHECK
        if ($tugas->section->kelas->dosen_id !== Auth::id()) {
            abort(403);
        }

        $mahasiswaKelas = $tugas->section->kelas->mahasiswa;

        // Map pengumpulan berdasarkan mahasiswa
        $pengumpulanMap = $tugas->pengumpulanTugas->keyBy('mahasiswa_id');

        return view('dosen.tugas.show', compact(
            'tugas',
            'mahasiswaKelas',
            'pengumpulanMap'
        ));
    }

    public function downloadSubmission($id)
    {
        $submission = PengumpulanTugas::findOrFail($id);

        if (!$submission->file_path) {
            abort(404);
        }

        $path = storage_path('app/public/' . $submission->file_path);

        return response()->download(
            $path,
            $submission->file_name ?? basename($submission->file_path)
        );
    }

    // ===============================
    // EDIT TUGAS
    // ===============================
    public function edit($id)
    {
        $tugas = Tugas::with('section.kelas.mataKuliah')
            ->findOrFail($id);

        return view('dosen.tugas.edit', compact('tugas'));
    }

    // ===============================
    // UPDATE TUGAS
    // ===============================
    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        if ($tugas->section->kelas->dosen_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'judul'     => 'required',
            'deadline'  => 'required|date',
            'file'      => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx',
        ]);

        // Data dasar (tanpa file dulu)
        $data = [
            'judul'      => $request->judul,
            'deskripsi'  => $request->deskripsi,
            'deadline'   => $request->deadline,
            'max_nilai'  => $request->max_nilai ?? 100,
            'allow_late' => $request->allow_late ?? false,
        ];

        // Jika upload file baru
        if ($request->hasFile('file')) {

            // Hapus file lama jika ada
            if ($tugas->file_path) {
                Storage::disk('public')->delete($tugas->file_path);
            }

            $file = $request->file('file');

            $data['file_path'] = $file->store('tugas', 'public');
            $data['file_name'] = $file->getClientOriginalName();
        }

        $tugas->update($data);

        return redirect()
            ->route('dosen.section.tugas', $tugas->section_id)
            ->with('success', 'Tugas berhasil diperbarui');
    }


    // ===============================
    // BERIKAN NILAI
    // ===============================
    public function nilai(Request $request, $id)
    {
        $pengumpulan = PengumpulanTugas::with('tugas.section.kelas')
            ->findOrFail($id);

        if ($pengumpulan->tugas->section->kelas->dosen_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'nilai' => 'nullable|numeric|min:0',
            'feedback' => 'nullable|string'
        ]);

        $pengumpulan->update([
            'nilai' => $request->nilai,
            'feedback' => $request->feedback
        ]);

        return back()->with('success', 'Nilai berhasil disimpan');
    }

    // ===============================
    // HAPUS TUGAS
    // ===============================
    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        if ($tugas->section->kelas->dosen_id !== Auth::id()) {
            abort(403);
        }

        if ($tugas->file_path) {
            Storage::disk('public')->delete($tugas->file_path);
        }

        $sectionId = $tugas->section_id;

        $tugas->delete();

        return redirect()
            ->route('dosen.section.tugas', $sectionId)
            ->with('success', 'Tugas berhasil dihapus');
    }

    // ===============================
    // HALAMAN LIST SUBMISSION SAJA
    // ===============================
    public function submissions($id)
    {
        $tugas = Tugas::with([
            'section.kelas.mahasiswa',
            'pengumpulanTugas.mahasiswa'
        ])->findOrFail($id);

        $mahasiswaKelas = $tugas->section->kelas->mahasiswa;

        $pengumpulanMap = $tugas->pengumpulanTugas
            ->keyBy('mahasiswa_id');

        return view('dosen.tugas.submissions', compact(
            'tugas',
            'mahasiswaKelas',
            'pengumpulanMap'
        ));
    }

    public function downloadAll($tugasId)
    {
        $tugas = \App\Models\Tugas::with('pengumpulanTugas.mahasiswa')
            ->findOrFail($tugasId);

        $zip = new ZipArchive();

        $fileName = 'Kantong Tugas '.$tugas->judul.'.zip';
        $zipPath = storage_path('app/public/'.$fileName);

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

            foreach ($tugas->pengumpulanTugas as $submission) {

                if ($submission->file_path) {

                    $fileFullPath = storage_path('app/public/'.$submission->file_path);

                    if (file_exists($fileFullPath)) {

                        $namaMahasiswa = $submission->mahasiswa->name;
                        $originalName = $submission->file_name ?? basename($submission->file_path);

                        $zip->addFile($fileFullPath, $namaMahasiswa.'_'.$originalName);
                    }
                }
            }

            $zip->close();
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function preview($id)
    {
        $submission = PengumpulanTugas::findOrFail($id);

        $path = storage_path('app/public/' . $submission->file_path);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }

}
