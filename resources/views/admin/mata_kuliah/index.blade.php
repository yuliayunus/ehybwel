@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Mata Kuliah</h1>
        <p class="text-muted">Kelola data mata kuliah yang tersedia</p>
    </div>

    <a href="{{ route('admin.mata-kuliah.create') }}" class="kelas-btn-mahasiswa">
        <i class="fas fa-plus"></i> Tambah Mata Kuliah
    </a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>Dosen</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mataKuliah as $mk)
                <tr>
                    <td>{{ $mk->kode }}</td>
                    <td>{{ $mk->nama }}</td>
                    <td>{{ $mk->dosen->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.mata-kuliah.edit', $mk->id) }}" class="btn btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.mata-kuliah.destroy', $mk->id) }}"
                              method="POST"
                              style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                    onclick="return confirm('Yakin hapus data?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                 <tr>
                        <td colspan="4" style="padding: 2rem; text-align: center; border-bottom: none;">
                            <div class="dd-empty" style="max-width: 100%; margin: 0 auto; padding: 2rem 1.5rem;">
                                
                                <div class="dd-empty-icon" style="margin-bottom: 15px; color: #9ca3af;"> <span class="fa-stack fa-2x" style="font-size: 28px;"> <i class="fas fa-book fa-stack-1x" style="opacity: 0.5;"></i>
                                        <i class="fas fa-ban fa-stack-2x"></i>
                                    </span>
                                </div>
                                
                                <div class="dd-empty-title" style="font-weight: 600; color: #374151; font-size: 15px; margin-bottom: 8px;">
                                    Belum ada mata kuliah yang dibuat
                                </div>
                                
                                <p class="dd-empty-text" style="font-size: 13px; font-weight: normal; line-height: 1.5; color: #6b7280; margin: 0;">
                                    Anda belum ada menginputkan mata kuliah pada semester ini. <br>
                                    Silakan klik tombol <strong style="color: #374151;">+ Tambah Mata Kuliah</strong> di sudut kanan atas untuk memulai.
                                </p>

                            </div>
                        </td>
                    </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
