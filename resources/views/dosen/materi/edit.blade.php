@extends('layouts.dashboard')

@section('title', 'Edit Materi')
@section('page-title', 'Edit Materi')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <h1 class="kelas-title">Edit Materi</h1>

        <a href="{{ route('dosen.section.materi', $materi->section_id) }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="kelas-meta">
        <span>{{ $materi->section->kelas->mataKuliah->nama }}</span>
        <span class="separator">·</span>
        <span>{{ $materi->section->kelas->nama_kelas }}</span>
        <span class="separator">·</span>
        <span>{{ $materi->section->judul }}</span>
    </div>
</div>

<div class="materi-edit-card">

    <form method="POST"
          action="{{ route('dosen.materi.update', $materi->id) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul Materi</label>
            <input type="text"
                   name="judul"
                   value="{{ old('judul', $materi->judul) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Deskripsi / Pengumuman</label>
            <textarea name="deskripsi"
                      rows="5">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label>File Saat Ini</label>

            @if($materi->file_path)
                <div class="file-preview-box">
                    <i class="fas fa-file-alt"></i>
                    <span>{{ $materi->file_name ?? basename($materi->file_path) }}
                    </span>
                </div>
            @else
                <p class="text-muted">Tidak ada file</p>
            @endif
        </div>

        <div class="form-group">
            <label>Ganti File (Opsional)</label>
            <input type="file" name="file">
        </div>

        <div class="form-group">
            <label>Link Eksternal (Opsional)</label>
            <input type="url"
                   name="link"
                   value="{{ old('link', $materi->link) }}">
        </div>

        <div class="edit-form-footer">
            <a href="{{ route('dosen.section.materi', $materi->section_id) }}"
               class="btn btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i>
                Update Materi
            </button>
        </div>

    </form>

</div>

@endsection
