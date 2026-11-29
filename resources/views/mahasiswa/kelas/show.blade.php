@extends('layouts.dashboard')

@section('title', 'Detail Kelas')

@section('content')

<!-- Link ke CSS khusus halaman ini -->
<link rel="stylesheet" href="{{ asset('css/kelas-detail.css') }}">

<!-- ================= HEADER ================= -->
<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <h1 class="kelas-title">{{ $kelas->nama_kelas }}</h1>
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="mk-meta">
        <span>{{ $kelas->mataKuliah->nama }}</span>
        <span class="mk-dot">•</span>
        <span>Semester {{ $kelas->semester }}</span>
        <span class="mk-dot">•</span>
        <span>{{ $kelas->tahun_ajaran }}</span>
    </div>
</div>

<!-- ================= MAIN CONTAINER ================= -->
<div class="materi-edit-card">

    <!-- Grid Layout: Sidebar + Main Content -->
    <div class="mk-grid-layout">

        <!-- ===== SIDEBAR: Daftar Pertemuan ===== -->
        <aside class="mk-sidebar-card">
            <div class="mk-sidebar-header">
                <i class="fas fa-list-ul"></i>
                <span>Daftar Pertemuan</span>
            </div>

            <div class="mk-sidebar-body">
                @forelse($kelas->sections as $section)
                    <a href="{{ route('mahasiswa.section.show', ['id' => $section->id]) }}"
                       class="mk-pertemuan-item 
                              {{ request()->is('mahasiswa/section/'.$section->id) ? 'mk-active' : '' }}">
                        <div class="mk-pertemuan-number">
                            <div class="mk-pertemuan-badge">{{ $section->pertemuan_ke }}</div>
                            <span>Pertemuan {{ $section->pertemuan_ke }} <br> {{ $section->open_at ? $section->open_at->format('d M Y H:i') : 'Belum diatur' }}</span>
                        </div>
                    </a>
                @empty
                    <div class="mk-sidebar-empty">
                        <i class="fas fa-calendar-times"></i>
                        <p>Belum ada pertemuan</p>
                    </div>
                @endforelse
            </div>
        </aside>

        <!-- ===== MAIN CONTENT AREA ===== -->
        <main class="mk-main-content">

            <!-- Info Cards Row -->
            <div class="mk-info-row">
                <!-- Kode Enroll -->
                <div class="mk-info-card-item mk-card-token">
                    <div class="mk-info-card-label">
                        <i class="fas fa-key"></i>
                        Kode Enroll
                    </div>
                    <div class="mk-info-card-value">{{ $kelas->token }}</div>
                </div>

                <!-- Dosen Pengampu -->
                <div class="mk-info-card-item mk-card-dosen">
                    <div class="mk-info-card-label">
                        <i class="fas fa-chalkboard-teacher"></i>
                        Dosen Pengampu
                    </div>
                    <div class="mk-info-card-value">
                        {{ $kelas->dosen->name ?? '-' }}
                    </div>
                </div>

                <!-- Statistics -->
                <div class="mk-info-card-item">
                    <div class="mk-info-card-label">
                        <i class="fas fa-users"></i>
                        Total Mahasiswa
                    </div>
                    <div class="mk-info-card-value">
                       {{ $kelas->mahasiswa()->count() }} Mahasiswa
                    </div>
                </div>
            </div>


            <!-- Welcome Card / Instructions -->
            <div class="mk-welcome-card">
                <div class="mk-welcome-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h2>Selamat Datang di {{ $kelas->nama_kelas }}</h2>
                <p>Pilih pertemuan di sidebar untuk mengakses materi, tugas, dan praktikum</p>

                <div class="mk-welcome-features">
                    <div class="mk-welcome-feature">
                        <i class="fas fa-book"></i>
                        <h4>Materi</h4>
                        <p>Akses materi pembelajaran setiap pertemuan</p>
                    </div>
                    <div class="mk-welcome-feature">
                        <i class="fas fa-tasks"></i>
                        <h4>Tugas</h4>
                        <p>Kerjakan dan submit tugas tepat waktu</p>
                    </div>
                    <div class="mk-welcome-feature">
                        <i class="fas fa-laptop-code"></i>
                        <h4>Praktikum</h4>
                        <p>Ikuti sesi praktikum bersama</p>
                    </div>
                </div>
            </div>

        </main>

    </div>

</div>

@endsection