<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Section;
use App\Models\PraktikumSession;
use App\Models\LabSession;
use App\Notifications\LmsNotification;

class PraktikumController extends Controller
{
    public function create($sectionId)
    {
        $section = Section::findOrFail($sectionId);

        return view('dosen.praktikum.create', compact('section'));
    }

    public function show($sectionId)
    {
        $section = Section::with([
            'kelas.mataKuliah',
            'praktikumSessions.labSession'
        ])->findOrFail($sectionId);

        return view('dosen.praktikum.show', compact('section'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'colab_url' => 'nullable|url',
            'meet_url' => 'nullable|url',
            'instructions' => 'nullable|string',
            'starter_code' => 'nullable|string',
        ]);

        $section = Section::with('kelas.dosen', 'kelas.mahasiswa')->findOrFail($id);

        // 1. Otomatis buat ruang Lab Python Live
        $labSession = LabSession::create([
            'dosen_id' => Auth::id(),
            'title' => $request->title,
            'instructions' => $request->instructions ?? 'Kerjakan latihan praktikum sesuai arahan dosen.',
            'starter_code' => $request->starter_code ?? "# Tulis kode Python Anda di sini\n",
        ]);

        // 2. Simpan sesi praktikum pertemuan yang terhubung ke Lab Python Live
        PraktikumSession::create([
            'section_id' => $section->id,
            'lab_session_id' => $labSession->id,
            'title' => $request->title,
            'colab_url' => $request->colab_url,
            'meet_url' => $request->meet_url,
            'is_active' => true
        ]);

        if ($section->kelas->mahasiswa->count() > 0) {
            foreach ($section->kelas->mahasiswa as $mhs) {
                $mhs->notify(new LmsNotification([
                    'title' => 'Praktikum Baru Ditambahkan',
                    'message' => 'Dosen '.$section->kelas->dosen->name.
                                ' menambahkan praktikum: '.$request->title,
                    'url' => route('mahasiswa.section.show', $section->id),
                ]));
            }
        }

        return back()->with('success', 'Sesi praktikum & Lab Python Live berhasil dibuat');
    }

    public function toggle($id)
    {
        $session = PraktikumSession::findOrFail($id);
        $session->is_active = !$session->is_active;
        $session->save();

        return back()->with('success', 'Status sesi diperbarui');
    }

    public function destroy($id)
    {
        $session = PraktikumSession::findOrFail($id);
        if ($session->labSession) {
            $session->labSession->delete();
        }
        $session->delete();

        return back()->with('success', 'Sesi praktikum berhasil dihapus');
    }
}