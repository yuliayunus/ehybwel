@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <h1>Tambah Kelas</h1>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.kelas.store') }}">
            @csrf

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Program Studi</label>
                <input type="text" name="program_studi" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Mata Kuliah</label>
                <select name="mata_kuliah_id" class="form-control" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach ($mataKuliah as $mk)
                        <option value="{{ $mk->id }}">{{ $mk->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Dosen Pengampu</label>
                <select name="dosen_id" class="form-control" required>
                    <option value="">-- Pilih Dosen --</option>
                    @foreach($dosen as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>


            <div class="form-group">
                <label>Semester</label>
                <input type="text" name="semester" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" placeholder="2025/2026" required>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Batal</a>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
