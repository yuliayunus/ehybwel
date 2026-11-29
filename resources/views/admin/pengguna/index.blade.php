@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Pengguna</h1>
        <p class="text-muted">Kelola akun Admin, Dosen, dan Mahasiswa</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.pengguna.dosen.create') }}"
           class="kelas-btn-mahasiswa">
           <i class="fas fa-plus"></i> Tambah Dosen
        </a>

        <a href="{{ route('admin.pengguna.import.form') }}"
           class="kelas-btn-mahasiswa">
            Import Mahasiswa
        </a>
    </div>
</div>

{{-- ================= ALERT ================= --}}

@if(session()->has('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session()->has('download'))
    <div class="alert alert-info">
        <strong>Akun mahasiswa berhasil dibuat</strong>
        <p class="mb-2">
            Silakan unduh file akun untuk dibagikan ke dosen / mahasiswa.
        </p>

        <a href="{{ session('download') }}"
           class="btn btn-success"
           target="_blank">
            <i class="fas fa-download"></i>
            Download Akun Mahasiswa
        </a>
    </div>
@endif

@if(session()->has('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

{{-- ================= TABLE ================= --}}

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th width="40">#</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->username }}</td>
                        <td>
                            <span class="badge
                                {{ $user->role === 'admin' ? 'badge-danger' : '' }}
                                {{ $user->role === 'dosen' ? 'badge-warning' : '' }}
                                {{ $user->role === 'mahasiswa' ? 'badge-success' : '' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.pengguna.edit', $user->id) }}"
                               class="btn btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.pengguna.destroy', $user->id) }}"
                                  method="POST"
                                  style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                     <tr>
                        <td colspan="5" style="padding: 2rem; text-align: center; border-bottom: none;">
                            <div class="dd-empty" style="max-width: 100%; margin: 0 auto; padding: 2rem 1.5rem;">
                                
                                <div class="dd-empty-icon" style="margin-bottom: 15px; color: #9ca3af;"> <span class="fa-stack fa-2x" style="font-size: 28px;"> <i class="fas fa-users fa-stack-1x" style="opacity: 0.5;"></i>
                                        <i class="fas fa-ban fa-stack-2x"></i>
                                    </span>
                                </div>
                                
                                <div class="dd-empty-title" style="font-weight: 600; color: #374151; font-size: 15px; margin-bottom: 8px;">
                                    Belum ada pengguna
                                </div>
                                
                                <p class="dd-empty-text" style="font-size: 13px; font-weight: normal; line-height: 1.5; color: #6b7280; margin: 0;">
                                    Anda belum memiliki pengguna dalam website ini. <br>
                                    Silakan klik tombol <strong style="color: #374151;">+ Tambah Pengguna atau Import Mahasiswa</strong> di sudut kanan atas untuk memulai.
                                </p>

                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
