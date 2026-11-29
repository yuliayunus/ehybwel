@extends('layouts.dashboard')

@section('content')

<div class="card">
    <div class="kelas-section">
        <h3 class="kelas-section-title">
            Tambah Pertemuan - {{ $kelas->nama_kelas }}
        </h3>

        <form method="POST"
              action="{{ route('dosen.section.store', $kelas->id) }}">
            @csrf

            <div class="form-group">
                <label>Judul Pertemuan</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       required>
            </div>

            <button class="btn btn-primary">
                Simpan Pertemuan
            </button>
        </form>

    </div>
</div>

@endsection
