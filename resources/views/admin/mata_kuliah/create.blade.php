@extends('layouts.dashboard')

@section('content')
    <div class="page-header">
        <h1>Tambah Mata Kuliah</h1>
    </div>

    <form action="{{ route('admin.mata-kuliah.store') }}" method="POST" class="card">
        @csrf

        <div class="form-group">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kode" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Dosen Pengampu</label>
            <select name="dosen_id" class="form-control" required>
                <option value="">-- Pilih Dosen --</option>
                @foreach ($dosen as $d)
                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
                <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-secondary">Batal</a>
                <button class="btn btn-primary">Simpan</button>
            </div>

    </form>
@endsection
