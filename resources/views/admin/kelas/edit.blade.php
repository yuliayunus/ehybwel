@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <h1>Edit Kelas</h1>
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Mata Kuliah</label>
            <input type="text"
                name="kode_mk"
                value="{{ $kelas->mataKuliah->kode ?? '' }}"
                class="form-control"
                required>
        </div>

        <div class="form-group">
            <label>Nama Mata Kuliah</label>
            <input type="text"
                name="nama_mk"
                value="{{ $kelas->mataKuliah->nama ?? '' }}"
                class="form-control"
                required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="nama_kelas"
                   value="{{ $kelas->nama_kelas }}" required>
        </div>

        <div class="form-group">
            <label>Program Studi</label>
            <input type="text" name="program_studi"
                   value="{{ $kelas->program_studi }}" required>
        </div>

        <div class="form-group">
            <label>Dosen Pengampu</label>
            <input type="text" name="dosen_pengampu"
                   value="{{ $kelas->dosen->name ?? '' }}" required>
        </div>

        <div class="form-group">
            <label>Semester</label>
            <input type="text" name="semester"
                   value="{{ $kelas->semester }}" required>
        </div>

        <div class="form-group">
            <label>Tahun Ajaran</label>
            <input type="text" name="tahun_ajaran"
                   value="{{ $kelas->tahun_ajaran }}" required>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection
