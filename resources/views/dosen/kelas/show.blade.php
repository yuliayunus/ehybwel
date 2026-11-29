@extends('layouts.dashboard')

@section('title', 'Detail Kelas')
@section('page-title', 'Detail Kelas')

@section('content')

<!-- PAGE HEADER -->
<div class="kelas-detail-header">

    <div class="kelas-header-top">
        <h1 class="kelas-title">{{ $kelas->nama_kelas }}</h1>

        <div class="kelas-header-actions">

            <form action="{{ route('dosen.kelas.destroy', $kelas->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus kelas ini? Semua data akan terhapus permanen!')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger btn-hapus-kelas">
                    <i class="fas fa-trash"></i> Hapus Kelas
                </button>
            </form>

            <a href="{{ route('dosen.kelas.index') }}"
            class="btn btn-secondary btn-kembali">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

        </div>
    </div>


    <div class="kelas-meta">
        <span>{{ $kelas->mataKuliah->nama }}</span>
        <span class="separator">·</span>
        <span>Semester {{ $kelas->semester }}</span>
        <span class="separator">·</span>
        <span>{{ $kelas->tahun_ajaran }}</span>
    </div>

</div>

<!-- TOKEN ENROLLMENT -->
<div class="card">
    <div class="kelas-section">
        <h3 class="kelas-section-title">Token Enroll Mahasiswa</h3>

        @if ($kelas->token)
            <div class="kelas-token-box">
                <div class="kelas-token-label">TOKEN KELAS</div>
                <div class="kelas-token-code">{{ $kelas->token }}</div>
                <div class="kelas-token-info">
                    <i class="fas fa-info-circle"></i>
                    <span>Mahasiswa menggunakan token ini untuk bergabung ke kelas</span>
                </div>
            </div>
        @else
            <div class="kelas-token-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <div class="warning-title">Token Belum Dibuat</div>
                    <div class="warning-text">Generate token untuk memungkinkan mahasiswa bergabung</div>
                </div>
            </div>
        @endif

        <!-- ACTION BUTTONS -->
        <div class="kelas-token-actions">

            <!-- Generate Token -->
            <form method="POST" action="{{ route('dosen.kelas.token', $kelas->id) }}">
                @csrf
                <button type="submit" class="kelas-btn-generate">
                    <i class="fas fa-sync"></i>
                    Generate Token
                </button>
            </form>
        </div>

    </div>
</div>

<!-- DAFTAR PERTEMUAN -->
<div class="card">
    <div class="kelas-section">
        <h3 class="kelas-section-title">Daftar Pertemuan</h3>
            <button type="button"
                    class="kelas-btn-mahasiswa"
                    onclick="openMeetingModal()">
                <i class="fas fa-plus"></i> Tambah Pertemuan
            </button>
            <a href="{{ route('dosen.kelas.presensi', $kelas->id) }}"
            class="btn btn-presensi">
                <i class="fas fa-clipboard-check"></i>
                Setting Presensi
            </a>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas->sections as $section)
                    <tr>
                        <td>Pertemuan {{ $section->pertemuan_ke }}</td>
                        <td>{{ $section->judul }}</td>
                        <td>{{ $section->open_at ? $section->open_at->format('d M Y H:i') : 'Belum diatur' }}</td>
                        <td>
                            <div class="aksi-wrapper">
                                <a href="{{ route('dosen.section.show', $section) }}"
                                    class="btn btn-primary btn-detail">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 2rem; text-align: center; border-bottom: none;">
                                <div class="dd-empty" style="max-width: 100%; margin: 0 auto; padding: 2rem 1.5rem;">
                                    <div class="dd-empty-icon">
                                        <i class="fas fa-calendar"></i>
                                        
                                    </div>
                                    <div class="dd-empty-title" style="font-weight: 600; color: #374151; font-size: 15px; margin-bottom: 8px;">
                                        Belum ada pertemuan
                                    </div> 
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ==========================================
     MODAL TAMBAH PERTEMUAN
========================================== -->

<div id="meetingModal" class="modal-overlay">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Tambah Pertemuan Baru</h3>
            <button class="modal-close" onclick="closeMeetingModal()">
                &times;
            </button>
        </div>

        <form method="POST"
              action="{{ route('dosen.section.store', $kelas->id) }}">
            @csrf

            <div class="form-group">
                <label>Pertemuan Ke</label>
                <input type="number" name="pertemuan_ke" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Judul Pertemuan</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tanggal Buka</label>
                <input type="datetime-local" name="open_at" class="form-control">
            </div>

            <div class="form-group">
                <label>Tanggal Tutup</label>
                <input type="datetime-local" name="close_at" class="form-control">
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        onclick="closeMeetingModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Simpan Pertemuan
                </button>
            </div>

        </form>

    </div>
</div>

<script>
function openMeetingModal() {
    document.getElementById('meetingModal').style.display = 'flex';
}

function closeMeetingModal() {
    document.getElementById('meetingModal').style.display = 'none';
}

// Close modal jika klik luar box
window.onclick = function(event) {
    const modal = document.getElementById('meetingModal');
    if (event.target === modal) {
        closeMeetingModal();
    }
}
</script>


@endsection