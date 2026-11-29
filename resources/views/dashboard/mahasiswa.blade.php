@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa | e-Hybwel')
@section('page-title', 'Dashboard Mahasiswa')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">
            Halo, {{ auth()->user()->name }} 👋
        </h1>
        <p class="dashboard-subtitle">
            Selamat belajar dan selesaikan semua pertemuan tepat waktu
        </p>
    </div>
</div>


{{-- ================= STATISTIK ================= --}}
<div class="dashboard-stats">

    <div class="dashboard-stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-book"></i>
        </div>
        <div>
            <div class="stat-number">
                {{ auth()->user()->kelasDiikuti->count() }}
            </div>
            <div class="stat-text">Kelas Diikuti</div>
        </div>
    </div>

    <div class="dashboard-stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-tasks"></i>
        </div>
        <div>
            <div class="stat-number">
                {{ $tugasBelum }}
            </div>
            <div class="stat-text">Tugas Belum Dikumpulkan</div>

        </div>
    </div>

    <div class="dashboard-stat-card">
        <div class="stat-icon success">
            <i class="fas fa-code"></i>
        </div>
        <div>
            <div class="stat-number">
                {{ $praktikumAktif }}
            </div>
            <div class="stat-text">Praktikum Aktif</div>

        </div>
    </div>

    <div class="dashboard-stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-chart-line"></i>
        </div>
        <div>
            <div class="stat-number">
                {{ $persenHadir ? $persenHadir.'%' : '-' }}
            </div>
            <div class="stat-text">Persentase Kehadiran</div>

        </div>
    </div>

</div>


{{-- ================= JOIN KELAS ================= --}}
<div class="card join-card">
    <div class="join-content">
        <div class="join-text-group">
            <span class="join-label">GABUNG KELAS</span>
            <h2 class="join-title">Masukkan token kelas yang diberikan oleh dosen</h2>
        </div>

        <form method="POST" 
              action="{{ route('mahasiswa.kelas.join') }}"
              class="join-form">
            @csrf

            <input type="text"
                   name="token"
                   placeholder="Contoh: OLRVYX"
                   required>

            <button type="submit" class="btn btn-primary">
                Gabung
            </button>
        </form>
    </div>
</div>


{{-- ================= DAFTAR KELAS ================= --}}
<div class="card">
    <div class="join-text-group">
            <span class="join-label">kelas saya</span>
        </div>

    @if(auth()->user()->kelasDiikuti->count() > 0)

        <div class="kelas-grid">
            @foreach(auth()->user()->kelasDiikuti as $kelas)

                <div class="kelas-item">

                    <div class="kelas-item-header">
                        <h4>{{ $kelas->nama_kelas }}</h4>
                    </div>

                    <div class="kelas-meta-info">
                        <div>
                            <strong>Mata Kuliah:
                            {{ $kelas->mataKuliah->nama ?? '-' }}</strong>
                        </div>

                        <div>
                            <strong>Dosen:</strong>
                            {{ $kelas->dosen->name ?? '-' }}
                            </div>

                        <div>
                            <strong>Tahun Ajaran:</strong>
                            {{ $kelas->tahun_ajaran }}
                        </div>

                        <div>
                            <strong>Semester:</strong>
                            {{ $kelas->semester }}
                        </div>
                    </div>

                    <div class="kelas-item-footer">
                        <a href="{{ route('mahasiswa.kelas.show', $kelas->id) }}"
                           class="btn btn-primary btn-sm">
                            Masuk Kelas
                        </a>
                    </div>

                </div>

            @endforeach
        </div>

    @else

        <div class="dd-empty">
            <div class="dd-empty-icon" style="margin-bottom: 15px; color: #9ca3af;"> <span class="fa-stack fa-2x" style="font-size: 28px;"> <i class="fas fa-chalkboard fa-stack-1x" style="opacity: 0.5;"></i>
                                        <i class="fas fa-ban fa-stack-2x"></i>
                                    </span>
                                </div>
            <p class="dd-empty-text" style="font-size: 16px; font-weight: normal; line-height: 1.5; color: #6b7280; margin: 0;">
                                    Anda belum tergabung dalam kelas manapun <br>
                                    Silakan enroll token yang diberikan dosen  dan klik gabung untuk memulai kelas.
                                </p>
        </div>

    @endif

</div>

@endsection

