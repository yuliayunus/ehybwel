@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Laporan</h1>
        <p class="text-muted">Ringkasan data sistem e-Hybwel</p>
    </div>
</div>

{{-- STATISTIK --}}
<div class="stats-grid">
    <div class="stat-card primary">
        <div class="stat-value">{{ $data['totalUser'] }}</div>
        <h3>Total Pengguna</h3>
    </div>

    <div class="stat-card success">
        <div class="stat-value">{{ $data['totalAdmin'] }}</div>
        <h3>Admin</h3>
    </div>

    <div class="stat-card info">
        <div class="stat-value">{{ $data['totalDosen'] }}</div>
        <h3>Dosen</h3>
    </div>

    <div class="stat-card warning">
        <div class="stat-value">{{ $data['totalMahasiswa'] }}</div>
        <h3>Mahasiswa</h3>
    </div>

    <div class="stat-card success">
        <div class="stat-value">{{ $data['totalKelas'] }}</div>
        <h3>Kelas</h3>
    </div>

    <div class="stat-card info">
        <div class="stat-value">{{ $data['totalMatkul'] }}</div>
        <h3>Mata Kuliah</h3>
    </div>
</div>
@endsection
