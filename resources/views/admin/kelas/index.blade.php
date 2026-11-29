@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <h1>Kelas</h1>

    <a href="{{ route('admin.kelas.create') }}" class="kelas-btn-mahasiswa">
        <i class="fas fa-plus"></i> Tambah Kelas
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Mata Kuliah</th>
                    <th>Mata Kuliah</th>
                    <th>Kelas</th> 
                    <th>Program Studi</th> 
                    <th>Dosen Pengampu</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kelas as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->mataKuliah->kode ?? '-' }}</td>
                    <td>{{ $item->mataKuliah->nama ?? '-' }}</td>
                    <td>{{ $item->nama_kelas }}</td>
                    <td>{{ $item->program_studi ?? '-' }}</td>
                    <td>{{ $item->dosen->name ?? '-' }}</td>
                    <td>{{ $item->semester }}</td>
                    <td>{{ $item->tahun_ajaran }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.kelas.edit', $item->id) }}" class="btn  btn-warning">Edit</a>
                        <form action="{{ route('admin.kelas.destroy', $item->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus kelas ini?')"
                            style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger "> Hapus</button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                     <tr>
                        <td colspan="9" style="padding: 2rem; text-align: center; border-bottom: none;">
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
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
