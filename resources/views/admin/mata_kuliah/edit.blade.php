@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <h1>Edit Mata Kuliah</h1>
    <p>Perbarui data mata kuliah</p>
</div>

<div class="card">
    <form action="{{ route('admin.mata-kuliah.update', $mataKuliah->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kode" value="{{ $mataKuliah->kode }}" required>
        </div>

        <div class="form-group">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama" value="{{ $mataKuliah->nama }}" required>
        </div>

        <div class="form-group">
            <label>Dosen</label>
            <select name="dosen_id" class="form-control" required>
                @foreach($dosen as $d)
                    <option value="{{ $d->id }}"
                        {{ $mataKuliah->dosen_id == $d->id ? 'selected' : '' }}>
                        {{ $d->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
