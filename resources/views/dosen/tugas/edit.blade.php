@extends('layouts.dashboard')

@section('title', 'Edit Tugas')

@section('content')

    <div class="materi-edit-card">
        <h3>Edit Tugas</h3>

        <form method="POST"
              action="{{ route('dosen.tugas.update', $tugas->id) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul</label>
                <input type="text"
                       name="judul"
                       value="{{ $tugas->judul }}"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label>Deadline</label>
                <input type="datetime-local"
                       name="deadline"
                       value="{{ \Carbon\Carbon::parse($tugas->deadline)->format('Y-m-d\TH:i') }}"
                       required>
            </div>

            <div class="form-group">
            <label>File Saat Ini</label>

            @if($tugas->file_path)
                <div class="file-preview-box">
                    <i class="fas fa-file-alt"></i>
                    <span>{{ $tugas->file_name ?? basename($tugas->file_path) }}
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
                <label>Nilai Maksimal</label>
                <input type="number"
                       name="max_nilai"
                       value="{{ $tugas->max_nilai }}">
            </div>

            <div class="form-group toggle-group">

                  <label class="toggle-label">
                      Izinkan Pengumpulan Terlambat
                  </label>

                  <label class="toggle-switch">
                      <input type="checkbox"
                            name="allow_late"
                            value="1"
                            {{ $tugas->allow_late ? 'checked' : '' }}>
                      <span class="toggle-slider"></span>
                  </label>

                  <div class="toggle-helper">
                      Jika aktif, mahasiswa tetap bisa mengumpulkan tugas setelah deadline.
                  </div>

              </div>



            <button class="btn btn-primary">
                Update Tugas
            </button>
            <a href="{{ route('dosen.section.tugas', $tugas->section_id) }}"
               class="btn btn-secondary">
                Batal
            </a>
        </form>
    </div>

@endsection
