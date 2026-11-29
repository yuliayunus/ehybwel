@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Pengguna</h1>
        <p>Perbarui data akun pengguna</p>
    </div>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.pengguna.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <!-- Nama -->
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                    value="{{ old('name', $user->name) }}"
                    required>
            </div>

            <!-- Username -->
            <div class="form-group">
                <label>Username</label>
                <input type="text"
                    value="{{ $user->username }}"
                    disabled>
                <small class="hint">Username tidak dapat diubah</small>
            </div>

            <!-- Role -->
            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="dosen" {{ $user->role === 'dosen' ? 'selected' : '' }}>Dosen</option>
                    <option value="mahasiswa" {{ $user->role === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                </select>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
                <small class="hint">Minimal 6 karakter</small>
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('admin.pengguna.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<style>
.form-group input:disabled {
    background: #f9fafb;
    color: #9ca3af;
}

.hint {
    font-size: 12px;
    color: #6b7280;
    margin-top: 4px;
}
</style>
@endsection
