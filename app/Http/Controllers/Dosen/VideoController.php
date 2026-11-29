<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VideoPembelajaran;
use App\Models\Section;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{

    public function index(Section $section)
    {
        
        $videos = $section->videos()->latest()->get();

        return view('dosen.video.index', compact('section','videos'));
    }

    public function store(Request $request, Section $section)
    {
        $request->validate([
            'judul_video' => 'required',
            'link_video' => 'nullable|url',
            'file_video' => 'nullable|file|mimes:mp4,mov,avi|max:102400',
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file_video')) {
            $file = $request->file('file_video');
            $filePath = $file->store('video', 'public');
            $fileName = $file->getClientOriginalName();
        }

        VideoPembelajaran::create([
            'section_id' => $section->id,
            'judul' => $request->judul_video,
            'deskripsi' => $request->deskripsi_video,
            'link' => $request->link_video,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);

        return back()->with('success', 'Video berhasil ditambahkan');
    }

    public function update(Request $request, VideoPembelajaran $video)
    {
        $request->validate([
            'judul_video' => 'required',
            'link_video' => 'nullable|url',
            'file_video' => 'nullable|file|mimes:mp4,mov,avi|max:102400',
        ]);

        $filePath = $video->file_path;
        $fileName = $video->file_name;

        if ($request->hasFile('file_video')) {

            if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
                Storage::disk('public')->delete($video->file_path);
            }

            $file = $request->file('file_video');
            $filePath = $file->store('video','public');
            $fileName = $file->getClientOriginalName();
        }

        $video->update([
            'judul' => $request->judul_video,
            'deskripsi' => $request->deskripsi_video,
            'link' => $request->link_video,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);

        return back()->with('success','Video berhasil diupdate');
    }

    public function destroy(VideoPembelajaran $video)
    {
         if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
                Storage::disk('public')->delete($video->file_path);
        }

        $video->delete();

        return back()->with('success','Video berhasil dihapus');
    }
}
