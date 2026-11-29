<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'e-Hybwel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="dashboard">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="logo">
            <h2><i class="fas fa-sun"></i> e-Hybwel</h2>
        </div>

        {{-- SLOT SIDEBAR --}}
        <x-sidebar />

        <!-- <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <i class="fas fa-gear"></i> Pengaturan
                </button>
            </form>
        </div> -->

        <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <h1>@yield('page-title')</h1>

            <div class="user-info">
                <div class="notif-wrapper">
                @php
                    $unread = auth()->user()->unreadNotifications;
                @endphp

                <button id="notifButton" class="notif-btn">
                    <i class="fas fa-bell"></i>

                    @if($unread->count())
                        <span class="notif-badge">
                            {{ $unread->count() }}
                        </span>
                    @endif
                </button>

                <div id="notifDropdown" class="notif-dropdown">

                    <div class="notif-header">
                        <span>Notifikasi</span>

                        @if($unread->count())
                            <a href="{{ route('mahasiswa.notification.readAll') }}" class="notif-read-all">
                                Tandai semua dibaca
                            </a>
                        @endif
                    </div>

                    <div class="notif-list">
                        @forelse($unread as $notif)
                            <a href="{{ route('mahasiswa.notification.read', $notif->id) }}" 
                            class="notif-item">

                                <div class="notif-icon">
                                    <i class="fas fa-bell"></i>
                                </div>

                                <div class="notif-content">
                                    <div class="notif-title">
                                        {{ $notif->data['title'] ?? 'Notifikasi' }}
                                    </div>
                                    <div class="notif-message">
                                        {{ $notif->data['message'] ?? '' }}
                                    </div>
                                    <div class="notif-time">
                                        {{ $notif->created_at->diffForHumans() }}
                                    </div>
                                </div>

                            </a>
                        @empty
                            <div class="notif-empty">
                                Tidak ada notifikasi
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
                <span>{{ auth()->user()->name }}</span>
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name,0,2)) }}
                </div>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="content">
            @yield('content')
        </div>

    </main>

</div>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const notifButton = document.getElementById("notifButton");
    const notifDropdown = document.getElementById("notifDropdown");

    notifButton.addEventListener("click", function (e) {
        e.stopPropagation();

        notifDropdown.style.display =
            notifDropdown.style.display === "block" ? "none" : "block";
    });

    // 🔥 Close when click outside
    document.addEventListener("click", function (e) {

        if (!notifDropdown.contains(e.target) &&
            !notifButton.contains(e.target)) {

            notifDropdown.style.display = "none";
        }

    });

});
</script>


</body>

</html>
