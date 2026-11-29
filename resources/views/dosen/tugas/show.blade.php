@extends('layouts.dashboard')

@section('title', 'Detail Tugas')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <h1 class="kelas-title">{{ $tugas->judul }}</h1>

        <a href="{{ route('dosen.section.tugas', $tugas->section_id) }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="kelas-meta">
        <span>{{ $tugas->section->kelas->nama_kelas }}</span>
        <span class="separator">·</span>
        <span>
            Deadline:
            {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y H:i') }}
        </span>
    </div>
</div>

{{-- ================= STATISTIK ================= --}}

@php
$total = $mahasiswaKelas->count();
$submitted = $pengumpulanMap->count();
$belum = $total - $submitted;
$avg = $tugas->pengumpulanTugas()->whereNotNull('nilai')->avg('nilai');
@endphp

<div class="card" style="margin-top:20px;">
    <div class="kelas-section">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h3 class="kelas-section-title" style="margin:0;">
                Statistik Tugas
            </h3>

            <a href="{{ route('dosen.tugas.submissions', $tugas->id) }}"
               class="btn btn-primary">
                <i class="fas fa-folder-open"></i>
                Kantong Tugas
            </a>
        </div>

        <div class="stats-grid">

            <div class="stat-box">
                <div class="stat-number">{{ $total }}</div>
                <div class="stat-label">Total Mahasiswa</div>
            </div>

            <div class="stat-box success">
                <div class="stat-number">{{ $submitted }}</div>
                <div class="stat-label">Sudah Kumpul</div>
            </div>

            <div class="stat-box danger">
                <div class="stat-number">{{ $belum }}</div>
                <div class="stat-label">Belum Kumpul</div>
            </div>

            <div class="stat-box primary">
                <div class="stat-number">
                    {{ $avg ? number_format($avg,1) : '-' }}
                </div>
                <div class="stat-label">Rata-rata Nilai</div>
            </div>

        </div>

    </div>
</div>

@endsection
