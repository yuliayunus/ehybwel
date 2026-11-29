@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <div>
      <h1>Tambah Dosen</h1>
      <p class="text-muted">Tambahkan akun dosen secara manual</p>
    </div>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.pengguna.dosen.store') }}">
        @csrf

        <div class="form-grid">

            <!-- NIDN -->
            <div class="form-group">
                <label>NIDN / Username</label>
                <input type="text" name="nidn" required
                       placeholder="Masukkan NIDN Dosen">
            </div>

            <!-- Nama -->
            <div class="form-group">
                <label>Nama Dosen</label>
                <input type="text" name="name" required
                       placeholder="Nama lengkap dosen">
            </div>

            <!-- Password -->
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required
                       placeholder="Minimal 6 karakter">
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('admin.pengguna.index') }}"
               class="btn-secondary">Batal</a>

            <button type="submit" class="btn-primary">
                Simpan Dosen
            </button>
        </div>
    </form>
</div>
@endsection
