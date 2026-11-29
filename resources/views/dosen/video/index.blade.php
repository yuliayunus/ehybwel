@extends('layouts.dashboard')

@section('title','Kelola Video')
@section('page-title','Kelola Video')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
      <div class="kelas-title">
        Video - {{ $section->judul }}
      </div>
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

<div class="card">
    <div class="card-body">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <button class="btn btn-primary"
                    onclick="openCreateModal()">
                <i class="fas fa-plus"></i> Tambah Video
            </button>
        </div>

        <div class="video-grid">

            @forelse($videos as $video)

                <div class="video-card">

                    <div class="video-thumb">

                      {{-- VIDEO YOUTUBE --}}
                      @if($video->link)

                          @php
                              $youtubeId = getYoutubeId($video->link);
                          @endphp

                          @if($youtubeId)
                              <img 
                                  src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                                  alt="Thumbnail"
                                  style="width:100%; border-radius:8px;">
                          @endif

                      {{-- VIDEO FILE LOKAL --}}
                      @elseif($video->file_path)

                          <video 
                              style="width:100%; border-radius:8px;"
                              muted
                              preload="metadata">
                              <source src="{{ asset('storage/'.$video->file_path) }}" type="video/mp4">
                          </video>

                      @endif

                  </div>

                    <div class="video-info">
                        <strong>{{ $video->judul }}</strong>
                    </div>

                    <div class="video-actions">
                        <button class="btn btn-warning btn-sm"
                                onclick="openEditModal('{{ $video->id }}', '{{ addslashes($video->judul) }}', '{{ addslashes($video->deskripsi) }}', '{{ $video->link }}')">
                            <i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route('dosen.section.video.destroy',$video->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus video ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>

                </div>

            @empty
                <div class="dd-empty">
                    Belum ada video pembelajaran
                </div>
            @endforelse

        </div>

    </div>
</div>

<!-- ================= MODAL VIDEO PEMBELAJARAN ================= -->
<div id="createModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Tambah Video</h3>
            <button class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>

        <form method="POST"
              action="{{ route('dosen.section.video.store',$section->id) }}"
              enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul_video" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi_video"></textarea>
            </div>

            <div class="form-group">
                <label>Link YouTube</label>
                <input type="url" name="link_video">
            </div>

            <div class="form-group">
                <label>Upload File</label>
                <input type="file" name="file_video" accept="video/*">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCreateModal()">Batal</button>
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>
    </div>
</div>

<!-- ================= MODAL EDIT VIDEO PEMBELAJARAN ================= -->
 <div id="editModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Edit Video</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>

        <form id="editForm"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul</label>
                <input type="text" id="edit_judul" name="judul_video" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi_video"></textarea>
            </div>

            <div class="form-group">
                <label>Link</label>
                <input type="url" id="edit_link" name="link_video">
            </div>

            <div class="form-group">
                <label>Ganti File</label>
                <input type="file" name="file_video">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button>
                <button class="btn btn-primary">Update</button>
            </div>

        </form>
    </div>
</div>
<script>

function openCreateModal() {
    document.getElementById('createModal').style.display = 'flex';
}

function closeCreateModal() {
    document.getElementById('createModal').style.display = 'none';
}

function openEditModal(id, judul, deskripsi, link) {

    document.getElementById('edit_judul').value = judul;
    document.getElementById('edit_deskripsi').value = deskripsi ?? '';
    document.getElementById('edit_link').value = link ?? '';

    document.getElementById('editForm').action =
        `/dosen/video/${id}`;

    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.style.display = 'none';
    }
});
</script>

@endsection