<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Section;
use App\Notifications\LmsNotification;


class MateriController extends Controller
{
    public function index($id)
    {
        $section = \App\Models\Section::with([
            'kelas.mataKuliah',
            'materi'
        ])->findOrFail($id);

        return view('dosen.materi.index', [
            'section' => $section
        ]);
    }


    public function storeSection(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required'
        ]);

        Section::create([
            'kelas_id' => $id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'urutan' => Section::where('kelas_id', $id)->count() + 1
        ]);

        return back()->with('success', 'Section berhasil ditambahkan');
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'file' => 'nullable|file|mimes:pdf,ppt,pptx,xlsx,rar,doc,docx',
            'link' => 'nullable|url'
        ]);

        $filePath = null;
        $fileName = null;
        $tipe = null;

        if ($request->hasFile('file')) {

            $file = $request->file('file');
            $filePath = $file->store('materi', 'public');
            $fileName = $file->getClientOriginalName(); 
            $tipe = 'file';
        }

        Materi::create([
            'section_id' => $id,
            'judul' => $request->judul,
            'tipe' => $tipe,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
            'file_name' => $fileName,   
            'link' => $request->link
        ]);

        // AMBIL SECTION
        $section = Section::with('kelas.mahasiswa', 'kelas.dosen')->findOrFail($id);

        foreach ($section->kelas->mahasiswa as $mhs) {
            $mhs->notify(new LmsNotification([
                'title' => 'Materi Baru Ditambahkan',
                'message' => 'Dosen '.$section->kelas->dosen->name.
                            ' mengupload materi: '.$request->judul,
                'url' => route('mahasiswa.section.show', $section->id),
            ]));

        }

        return back()->with('success', 'Materi berhasil ditambahkan');
    }
    

    public function edit($id)
    {
        $materi = Materi::with('section.kelas.mataKuliah')
            ->findOrFail($id);

        return view('dosen.materi.edit', compact('materi'));
    }

    // ===============================
    // UPDATE MATERI
    // ===============================
    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'file'  => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx',
            'link'  => 'nullable|url'
        ]);

        // Data dasar
        $data = [
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'link'      => $request->link
        ];

        // Jika upload file baru
        if ($request->hasFile('file')) {

            // Hapus file lama jika ada
            if ($materi->file_path) {
                Storage::disk('public')->delete($materi->file_path);
            }

            $file = $request->file('file');

            $data['file_path'] = $file->store('materi', 'public');
            $data['file_name'] = $file->getClientOriginalName();
        }

        $materi->update($data);

        return redirect() ->route('dosen.section.materi', $materi->section_id) ->with('success', 'Materi berhasil diperbarui');
    }


    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->file_path) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $sectionId = $materi->section_id;

        $materi->delete();

        return redirect()
            ->route('dosen.section.materi', $sectionId)
            ->with('success', 'Materi berhasil dihapus');
    }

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

