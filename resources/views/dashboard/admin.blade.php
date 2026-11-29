@extends('layouts.dashboard')

@section('title', 'Dashboard Admin | e-Hybwel')
@section('page-title', 'Dashboard Admin')



@section('content')
<div class="welcome-section">
    <h2>Selamat Datang, {{ auth()->user()->name }}</h2>
</div>

<div class="stats-grid">
    <div class="stat-card primary">
        <h3>Mata Kuliah</h3>
        <div class="stat-value">{{ $totalMataKuliah }}</div>
        <div class="stat-label">Total Mata Kuliah</div>
    </div>

    <div class="stat-card success">
        <h3>Kelas</h3>
        <div class="stat-value">{{ $totalKelas }}</div>
        <div class="stat-label">Kelas Aktif</div>
    </div>

    <div class="stat-card info">
        <h3>Dosen</h3>
        <div class="stat-value">
            {{ $totalDosen }}
        </div>
        <div class="stat-label">Total Dosen</div>
    </div>

    <div class="stat-card warning">
        <h3>Mahasiswa</h3>
        <div class="stat-value">
            {{ $totalMahasiswa }}
        </div>
        <div class="stat-label">Mahasiswa Terdaftar</div>
    </div>
</div>

{{-- ================= FLOATING HELPDESK ADMIN ================= --}}
<div class="floating-wrapper">

    <a href="{{ route('admin.helpdesk') }}"
       class="fab-btn fab-helpdesk-admin"
       title="Helpdesk Admin">

        <i class="fas fa-headset"></i>

        <span id="helpdeskBadge"
              class="fab-badge"
              @style(['display: none;' => ($unreadHelpdesk ?? 0) == 0])>
            {{ $unreadHelpdesk ?? 0 }}
        </span>

    </a>

</div>
<script>
document.addEventListener("DOMContentLoaded", function(){

    const badge = document.getElementById('helpdeskBadge');

    function updateBadge() {

        fetch("{{ route('admin.helpdesk.unread.count') }}")
            .then(res => res.json())
            .then(data => {

                if(data.count > 0){
                    badge.style.display = 'inline-block';
                    badge.innerText = data.count;
                } else {
                    badge.style.display = 'none';
                }

            });

    }

    // cek setiap 5 detik
    setInterval(updateBadge, 2000);

});
</script>
@endsection
