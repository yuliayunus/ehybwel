@extends('layouts.dashboard')

@section('title', 'Mahasiswa Kelas | Dosen')
@section('page-title', 'Mahasiswa Kelas')

@section('content')
<div class="kelas-detail-header">

    <div class="kelas-header-top">
        <h1 class="kelas-title">{{ $kelas->nama_kelas }}</h1>

        <a href="{{ route('dosen.kelas.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="kelas-meta">
        <span>{{ $kelas->mataKuliah->nama }}</span>
        <span class="separator">·</span>
        <span>Semester {{ $kelas->semester }}</span>
        <span class="separator">·</span>
        <span>{{ $kelas->tahun_ajaran }}</span>
    </div>

</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>Nama Mahasiswa</th>
                    <th>No BP (Username)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswa as $index => $mhs)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $mhs->name }}</td>
                        <td>{{ $mhs->username }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="padding: 2rem; text-align: center; border-bottom: none;">
                            <div class="dd-empty" style="max-width: 100%; margin: 0 auto; padding: 2rem 1.5rem;">
                                
                                <div class="dd-empty-icon" style="margin-bottom: 15px; color: #9ca3af;"> <span class="fa-stack fa-2x" style="font-size: 28px;"> <i class="fas fa-chalkboard fa-stack-1x" style="opacity: 0.5;"></i>
                                        <i class="fas fa-ban fa-stack-2x"></i>
                                    </span>
                                </div>
                                
                                <div class="dd-empty-title" style="font-weight: 600; color: #374151; font-size: 15px; margin-bottom: 8px;">
                                    Belum ada mahasiswa terdaftar di kelas ini
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
