@extends('layouts.dashboard')

@section('title', 'Tugas Pertemuan')
@section('page-title', 'Tugas Perkuliahan')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <h1 class="kelas-title">Tugas - {{ $section->judul }}</h1>

        <a href="{{ route('dosen.section.show', $section->id) }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="kelas-meta">
        <span>{{ $section->kelas->mataKuliah->nama }}</span>
        <span class="separator">·</span>
        <span>{{ $section->kelas->nama_kelas }}</span>
    </div>
</div>

{{-- LIST TUGAS --}}

<div class="materi-edit-card">

    <!-- TOOLBAR -->
    <div class="dtp-toolbar">
        <div class="dtp-toolbar-left">
            <h3 class="dtp-title">Daftar Tugas</h3>
            <span class="dtp-count">
                {{ $section->tugas->count() }} Tugas
            </span>
        </div>

        <button class="dtp-btn-primary"
                onclick="openTugasModal()">
            <i class="fas fa-plus"></i> Buat Tugas
        </button>
    </div>

    <!-- LIST -->
    @forelse($section->tugas as $tugas)

        @php
            $isExpired = now()->greaterThan($tugas->deadline);
        @endphp

        <div class="dtp-card">

            <div class="dtp-card-main">

                <div class="dtp-card-left">
                    <h4 class="dtp-task-title">
                        {{ $tugas->judul }}
                    </h4>

                    <div class="dtp-deadline">
                        <i class="fas fa-calendar-alt"></i>
                        {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y H:i') }}
                    </div>

                    <div class="dtp-status">
                        @if($isExpired)
                            <span class="dtp-badge dtp-expired">
                                Deadline Lewat
                            </span>
                        @else
                            <span class="dtp-badge dtp-active">
                                Aktif
                            </span>
                        @endif
                    </div>
                </div>

                <div class="dtp-actions">
                    <a href="{{ route('dosen.tugas.show', $tugas->id) }}"
                       class="dtp-btn dtp-info">
                        Detail & Penilaian
                    </a>

                    <a href="{{ route('dosen.tugas.edit', $tugas->id) }}"
                       class="dtp-btn dtp-warning">
                        Edit
                    </a>

                    <form action="{{ route('dosen.tugas.destroy', $tugas->id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus tugas ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="dtp-btn dtp-danger">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>

    @empty

        <div class="dtp-empty">
            <i class="fas fa-clipboard-list"></i>
            <p>Belum ada tugas pada pertemuan ini</p>
        </div>

    @endforelse

</div>

<div id="tugasModal" class="modal-overlay">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Buat Tugas Baru</h3>
            <button class="modal-close"
                    onclick="closeTugasModal()">
                &times;
            </button>
        </div>

        <form method="POST"
              action="{{ route('dosen.section.tugas.store', $section->id) }}"
              enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"></textarea>
            </div>

            <div class="form-group">
                <label>Deadline</label>
                <input type="datetime-local" name="deadline" required>
            </div>

            <div class="form-group">
                <label>Upload File Soal (Opsional)</label>
                <input type="file" name="file">
            </div>

            <div class="form-group">
                <label>Nilai Maksimal</label>
                <input type="number" name="max_nilai" value="100">
            </div>

            <div class="form-group toggle-group">
                <label class="toggle-label">
                    Izinkan Pengumpulan Terlambat
                </label>

                <label class="toggle-switch">
                    <input type="checkbox"
                           name="allow_late"
                           value="1">
                    <span class="toggle-slider"></span>
                </label>

                <div class="toggle-helper">
                    Jika aktif, mahasiswa tetap bisa mengumpulkan setelah deadline.
                </div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        onclick="closeTugasModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Simpan Tugas
                </button>
            </div>

        </form>

    </div>
</div>
<script>
function openTugasModal(){
    document.getElementById('tugasModal').style.display='flex';
}
function closeTugasModal(){
    document.getElementById('tugasModal').style.display='none';
}
window.onclick=function(e){
    const modal=document.getElementById('tugasModal');
    if(e.target===modal){ closeTugasModal(); }
}
</script>

@endsection
