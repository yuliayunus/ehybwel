@extends('layouts.dashboard')

@section('title', 'Materi Pertemuan')
@section('page-title', 'Materi Pertemuan')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <h1 class="kelas-title">{{ $section->judul }}</h1>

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


<!-- ================= LIST MATERI ================= -->

<div class="materi-edit-card">

    <!-- TOOLBAR -->
    <div class="dtp-toolbar">
        <div class="dtp-toolbar-left">
            <h3 class="dtp-title">Daftar Materi</h3>
            <span class="dtp-count">
                {{ $section->materi->count() }} Materi
            </span>
        </div>

        <button type="button"
                class="dmp-btn-primary"
                onclick="openMateriModal()">
            <i class="fas fa-plus"></i> Tambah Materi
        </button>
    </div>

    <!-- LIST -->
    @forelse($section->materi as $materi)

        <div class="dmp-card">

            <div class="dmp-card-main">

                <!-- LEFT -->
                <div class="dmp-card-left">

                    <h4 class="dmp-title-main">
                        {{ $materi->judul }}
                    </h4>

                    @if($materi->deskripsi)
                        <p class="dmp-desc">
                            {{ $materi->deskripsi }}
                        </p>
                    @endif

                    <div class="dmp-type">
                        @if($materi->file_path)
                            <span class="dmp-badge dmp-file">FILE</span>
                        @elseif($materi->link)
                            <span class="dmp-badge dmp-link">LINK</span>
                        @else
                            <span class="dmp-badge dmp-info">INFO</span>
                        @endif
                    </div>

                </div>

                <!-- ACTION -->
                <div class="dmp-actions">

                    @if($materi->file_path) 
                    <a href="{{ route('dosen.materi.download', $materi->id) }}"
                        class="dmp-btn dmp-download">
                        Download
                    </a>
                    @endif

                    @if($materi->link)
                        <a href="{{ $materi->link }}"
                           target="_blank"
                           class="dmp-btn dmp-link-btn">
                            Buka Link
                        </a>
                    @endif

                    <a href="{{ route('dosen.materi.edit', $materi->id) }}"
                       class="dmp-btn dmp-warning">
                        Edit
                    </a>

                    <form action="{{ route('dosen.materi.destroy', $materi->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin hapus materi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="dmp-btn dmp-danger">
                            Hapus
                        </button>
                    </form>

                </div>

            </div>
        </div>

    @empty

        <div class="dmp-empty">
            <i class="fas fa-folder-open"></i>
            <p>Belum ada materi pada pertemuan ini</p>
        </div>

    @endforelse

</div>



</div>
<!-- ================= MODAL TAMBAH MATERI ================= -->

<div id="materiModal" class="modal-overlay">

    <div class="modal-box">

        <div class="modal-header">
            <h3>Tambah Materi Baru</h3>
            <button onclick="closeMateriModal()" class="modal-close">
                &times;
            </button>
        </div>

        <form method="POST"
              action="{{ route('dosen.materi.store', $section->id) }}"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Judul Materi</label>
                <input type="text" name="judul" required>
            </div>

            <div class="form-group">
                <label>Deskripsi / Pengumuman</label>
                <textarea name="deskripsi"></textarea>
            </div>

            <div class="form-group">
                <label>Upload File</label>
                <input type="file" name="file">
            </div>

            <div class="form-group">
                <label>Link Eksternal</label>
                <input type="text" name="link">
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        onclick="closeMateriModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Simpan Materi
                </button>
            </div>

        </form>

    </div>

</div>
<script>
function openMateriModal() {
    document.getElementById('materiModal').style.display = 'flex';
}

function closeMateriModal() {
    document.getElementById('materiModal').style.display = 'none';
}
window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.style.display = 'none';
    }
});
</script>


@endsection
