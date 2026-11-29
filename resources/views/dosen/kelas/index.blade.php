@extends('layouts.dashboard')

@section('title', 'Kelas Saya | Dosen')
@section('page-title', 'Kelas Saya')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelas Saya</h1>
        <p class="text-muted">
            Daftar kelas yang Anda ampu sebagai dosen
        </p>
    </div>
    <div>
        <button type="button" class="kelas-btn-mahasiswa" onclick="openKelasModal()">
            <i class="fas fa-plus"></i> Tambah Kelas
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Mata Kuliah</th>
                    <th>Mata Kuliah</th>
                    <th>Kelas</th>
                    <th>Program Studi</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kelas as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->mataKuliah->kode ?? '-' }}</td>
                        <td>{{ $item->mataKuliah->nama ?? '-' }}</td>
                        <td>{{ $item->nama_kelas }}</td>
                        <td>{{ $item->program_studi ?? '-' }}</td>
                        <td>{{ $item->semester }}</td>
                        <td>{{ $item->tahun_ajaran }}</td>
                        <td class="actions">
                            <a href="{{ route('dosen.kelas.show', $item->id) }}"
                                class="btn btn-primary">
                                <i class="fas fa-eye"></i> 
                            </a>
                            <button type="button"
                            class="kelas-btn-mahasiswa"
                            onclick="openEditModal(
                                        '{{ $item->id }}',
                                        '{{ $item->mataKuliah->kode }}',
                                        '{{ $item->mataKuliah->nama }}',
                                        '{{ $item->nama_kelas }}',
                                        '{{ $item->program_studi }}',
                                        '{{ $item->semester }}',
                                        '{{ $item->tahun_ajaran }}'
                                    )">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="{{ route('dosen.kelas.mahasiswa', $item->id) }}"
                               class="kelas-btn-mahasiswa">
                                <i class="fas fa-users"></i> 
                            </a>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding: 2rem; text-align: center; border-bottom: none;">
                            <div class="dd-empty" style="max-width: 100%; margin: 0 auto; padding: 2rem 1.5rem;">
                                
                                <div class="dd-empty-icon" style="margin-bottom: 15px; color: #9ca3af;"> <span class="fa-stack fa-2x" style="font-size: 28px;"> <i class="fas fa-chalkboard fa-stack-1x" style="opacity: 0.5;"></i>
                                        <i class="fas fa-ban fa-stack-2x"></i>
                                    </span>
                                </div>
                                
                                <div class="dd-empty-title" style="font-weight: 600; color: #374151; font-size: 15px; margin-bottom: 8px;">
                                    Belum ada kelas yang diampu
                                </div>
                                
                                <p class="dd-empty-text" style="font-size: 13px; font-weight: normal; line-height: 1.5; color: #6b7280; margin: 0;">
                                    Anda belum ditugaskan atau menambahkan kelas pada semester ini. <br>
                                    Silakan klik tombol <strong style="color: #374151;">+ Tambah Kelas</strong> di sudut kanan atas untuk memulai.
                                </p>

                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ================= MODAL TAMBAH KELAS ================= -->
<div id="kelasModal" class="modal-overlay">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Tambah Kelas Baru</h3>
            <button class="modal-close" onclick="closeKelasModal()">
                &times;
            </button>
        </div>

        <form method="POST" action="{{ route('dosen.kelas.store') }}">
            @csrf

            <div class="form-group">
                <label>Kode Mata Kuliah</label>
                <input type="text" name="kode_mk" required>
            </div>

            <div class="form-group">
                <label>Mata Kuliah</label>
                <input type="text" name="nama_mk" required>
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="nama_kelas" required>
            </div>
            <div class="form-group">
                <label>Program Studi</label>
                <input type="text" name="program_studi" required>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <input type="number" name="semester" required>
            </div>

            <div class="form-group">
                <label>Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" required>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeKelasModal()">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    Simpan Kelas
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ================= MODAL EDIT KELAS ================= -->
<div id="editKelasModal" class="modal-overlay">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Edit Kelas</h3>
            <button class="modal-close" onclick="closeEditModal()">
                &times;
            </button>
        </div>

        <form method="POST" id="editKelasForm">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Kode Mata Kuliah</label>
                <input type="text" name="kode_mk" id="edit_kode_mk" required>
            </div>

            <div class="form-group">
                <label>Mata Kuliah</label>
                <input type="text" name="nama_mk" id="edit_nama_mk" required>
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="nama_kelas" id="edit_nama_kelas" required>
            </div>

            <div class="form-group">
                <label>Program Studi</label>
                <input type="text" name="program_studi" id="edit_program_studi" required>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <input type="number" name="semester" id="edit_semester" required>
            </div>

            <div class="form-group">
                <label>Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" id="edit_tahun_ajaran" required>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">
                    Batal
                </button>
            </div>
        </form>

    </div>
</div>


<script>
function openKelasModal() {
    document.getElementById('kelasModal').style.display = 'flex';
}

function closeKelasModal() {
    document.getElementById('kelasModal').style.display = 'none';
}


function openEditModal(id, kode, namaMk, nama, prodi, semester, tahun) {
    document.getElementById('editKelasModal').style.display = 'flex';

    document.getElementById('edit_kode_mk').value = kode;
    document.getElementById('edit_nama_mk').value = namaMk;
    document.getElementById('edit_nama_kelas').value = nama;
    document.getElementById('edit_program_studi').value = prodi;
    document.getElementById('edit_semester').value = semester;
    document.getElementById('edit_tahun_ajaran').value = tahun;

    const form = document.getElementById('editKelasForm');
    form.action = `/dosen/kelas/${id}`;
}

function closeEditModal() {
    document.getElementById('editKelasModal').style.display = 'none';
}


document.addEventListener('DOMContentLoaded', function() {
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal-overlay')) {
            event.target.style.display = 'none';
        }
    });
});
</script>


@endsection
