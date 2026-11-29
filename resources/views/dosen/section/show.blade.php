@extends('layouts.dashboard')

@section('title', 'Detail Pertemuan')
@section('page-title', 'Detail Pertemuan')

@section('content')

<div class="kelas-detail-header">

    <div class="kelas-header-top">
        <h1 class="kelas-title">
            {{ $section->judul }} | {{ $section->open_at ? $section->open_at->format('d M Y H:i') : 'Belum diatur' }}
        </h1>

        <div class="kelas-header-actions">

        <!-- EDIT BUTTON -->
        <button type="button"
                class="btn btn-warning"
                onclick="openEditSectionModal()">
            <i class="fas fa-edit"></i> Edit Pertemuan
        </button>

        <!-- DELETE -->
        <form action="{{ route('dosen.section.destroy', $section->id) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus pertemuan ini? Semua materi, tugas, dan presensi akan ikut terhapus!')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>

        <!-- BACK -->
        <a href="{{ route('dosen.kelas.show', $section->kelas_id) }}"
        class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

    </div>

    </div>

    <div class="kelas-meta">
        <span>{{ $section->kelas->mataKuliah->nama }}</span>
        <span class="separator">·</span>
        <span>{{ $section->kelas->nama_kelas }}</span>
        <span class="separator">·</span>
    </div>

</div>

<!-- ========================================= -->
<!-- MENU INTERAKSI PERTEMUAN -->
<!-- ========================================= -->

<div class="card">
    <div class="kelas-section">
        <h3 class="kelas-section-title">Kelola Pertemuan</h3>

        <div class="kelas-action-grid">

            <a href="{{ route('dosen.section.materi', $section->id) }}"
            class="kelas-action-btn kelas-btn-materi">
                <i class="fas fa-book"></i>
                <span>Materi</span>
            </a>


        <a href="{{ route('dosen.section.tugas', $section) }}"
            class="kelas-action-btn kelas-btn-tugas">
            <i class="fas fa-tasks"></i>
            <span>Tugas</span>
        </a>

        <a href="{{ route('dosen.section.quiz', $section->id) }}"
            class="kelas-action-btn kelas-btn-quiz">
                <i class="fas fa-clipboard-question"></i>
                <span>Quiz</span>
            </a>



            <a href="{{ route('dosen.section.praktikum', $section->id) }}"
                class="kelas-action-btn kelas-btn-praktikum">
                <i class="fas fa-code"></i>
                <span>Praktikum</span>
            </a>


            <a href="{{ route('dosen.section.video.index', $section->id) }}"
                class="kelas-action-btn kelas-btn-video">
                <i class="fas fa-video"></i>
                <span>Video</span>
            </a>
        </div>
    </div>
</div>


<!-- ================= MODAL EDIT PERTEMUAN ================= -->

<div id="editSectionModal" class="modal-overlay">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Edit Pertemuan</h3>
            <button class="modal-close"
                    onclick="closeEditSectionModal()">
                &times;
            </button>
        </div>

        <form method="POST"
              action="{{ route('dosen.section.update', $section->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Pertemuan Ke</label>
                <input type="number"
                       name="pertemuan_ke"
                       value="{{ $section->pertemuan_ke }}"
                       required>
            </div>

            <div class="form-group">
                <label>Judul Pertemuan</label>
                <input type="text"
                       name="judul"
                       value="{{ $section->judul }}"
                       required>
            </div>

            <div class="form-group">
                <label>Tanggal Buka</label>
                <input type="datetime-local"
                       name="open_at"
                       value="{{ $section->open_at ? $section->open_at->format('Y-m-d\TH:i') : '' }}">
            </div>

            <div class="form-group">
                <label>Tanggal Tutup</label>
                <input type="datetime-local"
                       name="close_at"
                       value="{{ $section->close_at ? $section->close_at->format('Y-m-d\TH:i') : '' }}">
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        onclick="closeEditSectionModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>


<script>
function openEditSectionModal() {
    document.getElementById('editSectionModal').style.display = 'flex';
}

function closeEditSectionModal() {
    document.getElementById('editSectionModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('editSectionModal');
    if (event.target === modal) {
        closeEditSectionModal();
    }
}

function openVideoModal() {
    document.getElementById('videoModal').style.display = 'flex';
}

function closeVideoModal() {
    document.getElementById('videoModal').style.display = 'none';
}

window.onclick = function(event) {

    const editModal = document.getElementById('editSectionModal');
    const videoModal = document.getElementById('videoModal');

    if (event.target === editModal) {
        closeEditSectionModal();
    }

    if (event.target === videoModal) {
        closeVideoModal();
    }
}
</script>

@endsection
