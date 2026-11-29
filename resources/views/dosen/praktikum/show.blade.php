@extends('layouts.dashboard')

@section('title', 'Praktikum')
@section('page-title', 'Praktikum')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <h1 class="kelas-title">Praktikum - {{ $section->judul }}</h1>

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


<div class="materi-edit-card">

    <!-- TOOLBAR -->
    <div class="dtp-toolbar">
        <div class="dtp-toolbar-left">
            <h3 class="dtp-title">Sesi Praktikum</h3>
            <span class="dtp-count">
                {{ $section->praktikumSessions->count() }} Sesi
            </span>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="button"
                    class="dmp-btn-primary"
                    onclick="openPraktikumModal()">
                <i class="fas fa-plus"></i> Buat Sesi
            </button>
        </div>
    </div>


    <!-- LIST SESI -->
    @forelse($section->praktikumSessions as $session)

        <div class="dmp-card">

            <div class="dmp-card-main">

                <!-- LEFT -->
                <div class="dmp-card-left">

                    <h4 class="dmp-title-main">
                        {{ $session->title }}
                    </h4>

                    <div class="dmp-type">
                        @if($session->is_active)
                            <span class="dmp-badge dmp-file">AKTIF</span>
                        @else
                            <span class="dmp-badge dmp-info">NONAKTIF</span>
                        @endif
                    </div>

                    @php
                        $instruksiDosen = $session->instructions 
                            ?? $session->description 
                            ?? $session->deskripsi 
                            ?? ($session->lab_session_id ? \App\Models\LabSession::find($session->lab_session_id)?->instructions : null);

                        $instruksiBersih = $instruksiDosen
                            ? preg_replace("/\r\n|\r/", "\n", trim($instruksiDosen))
                            : '';
                    @endphp

                    @if($instruksiBersih !== '')
                        <div style="margin-top: 8px; padding: 8px 12px; background-color: #f8fafc; border-left: 3px solid #ea580c; border-radius: 4px; font-size: 13px; color: #334155; line-height: 1.5; white-space: pre-line;">
                            <span style="color: #9a3412; font-size: 11px; font-weight: 700; text-transform: uppercase;">Instruksi Soal:</span>
                            {{ $instruksiBersih }}
                        </div>
                    @endif

                </div>

                <!-- ACTION -->
                <div class="dmp-actions">

                    @if($session->lab_session_id)
                        <a href="{{ route('dosen.lab.monitor', $session->lab_session_id) }}"
                           class="dmp-btn"
                           style="background-color: #ea580c; color: white; text-decoration: none;">
                            <i class="fas fa-desktop"></i> Pantau Live Coding
                        </a>
                    @endif

                    @if($session->colab_url)
                        <a href="{{ $session->colab_url }}"
                           target="_blank"
                           class="dmp-btn dmp-download">
                            Colab
                        </a>
                    @endif

                    @if($session->meet_url)
                        <a href="{{ $session->meet_url }}"
                           target="_blank"
                           class="dmp-btn dmp-link-btn">
                            Meet
                        </a>
                    @endif

                    <form method="POST"
                          action="{{ route('dosen.praktikum.destroy', $session->id) }}"
                          onsubmit="return confirm('Yakin hapus sesi ini?')">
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
            <i class="fas fa-flask"></i>
            <p>Belum ada sesi praktikum</p>
        </div>

    @endforelse

</div>


<!-- ================= MODAL TAMBAH PRAKTIKUM ================= -->

<div id="praktikumModal" class="modal-overlay">

    <div class="modal-box">

        <div class="modal-header">
            <h3>Buat Sesi Praktikum</h3>
            <button onclick="closePraktikumModal()" class="modal-close">
                &times;
            </button>
        </div>

        <form method="POST" action="{{ route('dosen.praktikum.store', $section->id) }}">

            @csrf

            <div class="form-group">
                <label>Judul Praktikum</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Instruksi / Soal Praktikum (Opsional)</label>
                <textarea name="instructions" rows="2" placeholder="Tuliskan instruksi soal untuk ruang coding mahasiswa..."></textarea>
            </div>

            <div class="form-group">
                <label>Kode Awal Python / Starter Code (Opsional)</label>
                <textarea name="starter_code" rows="4" style="font-family: monospace;" placeholder="# Contoh:&#10;nama = input('Masukkan nama: ')&#10;print('Halo,', nama)"></textarea>
            </div>

            <div class="form-group">
                <label>Link Google Colab (Opsional)</label>
                <input type="url" name="colab_url">
            </div>

            <div class="form-group">
                <label>Link Google Meet (Opsional)</label>
                <input type="url" name="meet_url">
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        onclick="closePraktikumModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Simpan Sesi
                </button>
            </div>

        </form>

    </div>

</div>


<script>
function openPraktikumModal() {
    document.getElementById('praktikumModal').style.display = 'flex';
}

function closePraktikumModal() {
    document.getElementById('praktikumModal').style.display = 'none';
}

window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.style.display = 'none';
    }
});
</script>

@endsection