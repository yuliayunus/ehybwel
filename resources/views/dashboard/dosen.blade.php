@extends('layouts.dashboard')

@section('title', 'Dashboard Dosen | e-Hybwel')
@section('page-title', 'Dashboard Dosen')

@section('content')

<div class="dd-wrapper">

    <!-- HEADER -->
    <div class="dd-header">
        <h2>Halo, {{ auth()->user()->name }} 👋</h2>
        <p>Ringkasan aktivitas mengajar Anda</p>
    </div>


    <!-- SUMMARY CARDS -->
    <div class="dd-stats-grid">

        <div class="dd-stat-card">
            <div class="dd-stat-icon dd-blue">
                <i class="fas fa-chalkboard"></i>
            </div>
            <div>
                <div class="dd-stat-number">{{ $totalKelas ?? 0 }}</div>
                <div class="dd-stat-label">Kelas Diampu</div>
            </div>
        </div>

        <div class="dd-stat-card">
            <div class="dd-stat-icon dd-green">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <div class="dd-stat-number">{{ $totalMahasiswa ?? 0 }}</div>
                <div class="dd-stat-label">Total Mahasiswa</div>
            </div>
        </div>

        <div class="dd-stat-card">
            <div class="dd-stat-icon dd-orange">
                <i class="fas fa-tasks"></i>
            </div>
            <div>
                <div class="dd-stat-number">{{ $totalTugas ?? 0 }}</div>
                <div class="dd-stat-label">Tugas Aktif</div>
            </div>
        </div>

    </div>


    <div class="dd-main-grid">

        <!-- ================= TUGAS TERBARU ================= -->
        <div class="dd-card">
            <h3 class="dd-card-title">Tugas Terbaru</h3>

            <div class="dd-task-scroll">

                @forelse($latestTugas as $tugas)

                    @php
                        $totalMahasiswa = $tugas->section->kelas->mahasiswa->count();
                        $totalSubmit = $tugas->pengumpulanTugas->count();
                        $progress = $totalMahasiswa > 0
                            ? round(($totalSubmit / $totalMahasiswa) * 100)
                            : 0;
                    @endphp

                    <div class="dd-task-item">

                        <div class="dd-task-header">
                            <strong>{{ $tugas->judul }}</strong>

                            @if($tugas->deadline && $tugas->deadline->isPast())
                                <span class="dd-badge dd-danger">
                                    Deadline Lewat
                                </span>
                            @else
                                <span class="dd-badge dd-success">
                                    Aktif
                                </span>
                            @endif
                        </div>

                        <div class="dd-task-meta">
                            <span>
                                <i class="fas fa-book"></i>
                                {{ $tugas->section->kelas->mataKuliah->nama ?? '-' }}
                            </span>

                            <span>
                                <i class="fas fa-chalkboard"></i>
                                {{ $tugas->section->kelas->nama_kelas ?? '-' }}
                            </span>

                            <span>
                                <i class="fas fa-clock"></i>
                                @if($tugas->deadline)
                                    {{ $tugas->deadline->format('d M Y H:i') }}
                                @else
                                    -
                                @endif
                            </span>
                            <span>
                                <i class="fas fa-calendar"></i>
                                Pertemuan {{ $tugas->section->pertemuan_ke ?? '-' }}
                            </span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="dd-progress-bar">
                            <div class="dd-progress-fill" 
                                @style(['width: ' . ($tugas->progress ?? 0) . '%'])>
                            </div>
                        </div>

                        <div class="dd-progress-text">
                            {{ $tugas->progress ?? 0 }}% mahasiswa sudah mengumpulkan
                        </div>


                    </div>

                @empty
                    <div class="dd-empty">
                        <div class="dd-empty-icon">
                            <i class="fas fa-inbox"></i> 
                        </div>
                        <div class="dd-empty-title">Belum ada tugas</div>
                        <p class="dd-empty-text">Tugas baru yang Anda buat untuk mahasiswa akan muncul di sini.</p>
                    </div>
                @endforelse

            </div>
        </div>



        <!-- ================= GRAFIK ================= -->
        <div class="dd-card">
            <h3 class="dd-card-title">Distribusi Tugas per Kelas</h3>
            <form method="GET" class="dd-filter-form">
        <select name="semester" onchange="this.form.submit()">
            <option value="">Semua Semester</option>
            <option value="1" {{ $semester == 1 ? 'selected' : '' }}>Semester 1</option>
            <option value="2" {{ $semester == 2 ? 'selected' : '' }}>Semester 2</option>
            <option value="3" {{ $semester == 3 ? 'selected' : '' }}>Semester 3</option>
            <option value="4" {{ $semester == 4 ? 'selected' : '' }}>Semester 4</option>
            <option value="5" {{ $semester == 5 ? 'selected' : '' }}>Semester 5</option>
            <option value="6" {{ $semester == 6 ? 'selected' : '' }}>Semester 6</option>
            <option value="7" {{ $semester == 7 ? 'selected' : '' }}>Semester 7</option>
            <option value="8" {{ $semester == 8 ? 'selected' : '' }}>Semester 8</option>
        </select>
    </form>
            <canvas id="kelasChart" 
                    data-labels="{{ $grafikKelas->pluck('kelas') }}" 
                    data-totals="{{ $grafikKelas->pluck('total') }}">
            </canvas>
        </div>

    </div>
    

</div>
<!-- ================= TUGAS MENDESAK ================= -->
        <div class="dd-card dd-urgent-card">

            <div class="dd-card-header">
                <h3 style="color: red;">
                    <i class="fas fa-exclamation-triangle" ></i>
                    Tenggat Waktu Terdekat!
                </h3>
                <span class="dd-small-label">7 Hari Ke Depan</span>
            </div>

            @forelse($tugasMendesak as $tugas)

                <div class="dd-urgent-item">

                    <div class="dd-urgent-left">
                        <strong>{{ $tugas->judul }}</strong>

                        <div class="dd-urgent-meta">
                            {{ $tugas->section->kelas->nama_kelas }}
                            •
                            {{ $tugas->section->kelas->mataKuliah->nama ?? '-' }}
                            •
                            Pertemuan {{ $tugas->section->pertemuan_ke ?? '-' }}
                            •
                            Semester {{ $tugas->section->kelas->semester ?? '-' }}
                        </div>
                    </div>

                    <div class="dd-urgent-right">
                        <span class="dd-deadline-count">
                           {{ $tugas->deadline->locale('id')->diffForHumans() }}
                        </span>
                    </div>

                </div>

            @empty
                <div class="dd-empty">
                    <div class="dd-empty-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="dd-empty-title">Semua aman!</div>
                    <p class="dd-empty-text">Belum ada tenggat waktu terdekat dalam 7 hari ke depan.</p>
                </div>
            @endforelse

        </div>


<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('kelasChart');
    if (!ctx) return;

    const labelsData = JSON.parse(ctx.getAttribute('data-labels'));
    const totalsData = JSON.parse(ctx.getAttribute('data-totals'));

    const chartCtx = ctx.getContext('2d');

    // Buat gradient per bar
    const gradientColors = [
        { start: 'rgba(255, 107, 0, 0.90)', end: 'rgba(255, 180, 80, 0.30)' },
        { start: 'rgba(251, 146, 60, 0.90)', end: 'rgba(253, 186, 116, 0.30)' },
        { start: 'rgba(249, 115, 22, 0.90)', end: 'rgba(254, 215, 170, 0.30)' },
        { start: 'rgba(234, 88,  12, 0.90)', end: 'rgba(255, 200, 120, 0.30)' },
        { start: 'rgba(255, 140, 50, 0.90)', end: 'rgba(255, 220, 150, 0.30)' },
        { start: 'rgba(255,  90, 20, 0.90)', end: 'rgba(255, 160,  80, 0.30)' },
    ];

    const backgrounds = labelsData.map((_, i) => {
        const g = chartCtx.createLinearGradient(0, 0, 0, 400);
        const color = gradientColors[i % gradientColors.length];
        g.addColorStop(0, color.start);
        g.addColorStop(1, color.end);
        return g;
    });

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labelsData,
            datasets: [{
                label: 'Jumlah Tugas',
                data: totalsData,
                backgroundColor: backgrounds,
                borderWidth: 0,
                borderRadius: 8,
                borderSkipped: false,
                barPercentage: 0.5,
                categoryPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            animation: {
                duration: 800,
                easing: 'easeOutQuart'
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#431407',
                    titleColor: '#fed7aa',
                    bodyColor: '#fdba74',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: (item) => `  ${item.raw} Tugas`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: true },
                    border: { display: false },
                    ticks: {
                        color: '#6b7280',
                        font: { size: 12 },
                        padding: 6
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)',
                        drawTicks: true,
                    },
                    border: {
                        display: false,
                        dash: [3, 3]
                    },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 11 },
                        padding: 10,
                        stepSize: 1
                    }
                }
            },
            layout: {
                padding: { top: 8, right: 8, left: 0, bottom: 0 }
            }
        }
    });
});
</script>
@endsection
