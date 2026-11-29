<nav>

    {{-- ADMIN --}}
    @if (auth()->user()->role === 'admin')

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>

        <a href="{{ route('admin.mata-kuliah.index') }}"
           class="{{ request()->routeIs('admin.mata-kuliah.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i> Mata Kuliah
        </a>

        <a href="{{ route('admin.kelas.index') }}"
           class="{{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
            <i class="fas fa-door-open"></i> Kelas
        </a>

        <a href="{{ route('admin.pengguna.index') }}"
             class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Pengguna
        </a>


        <a href="{{ route('admin.laporan.index') }}"
           class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i> Laporan
        </a>
    @endif

    {{-- DOSEN --}}
    @if (auth()->user()->role === 'dosen')

        <a href="{{ route('dosen.dashboard') }}"
           class="{{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>

        <a href="{{ route('dosen.kelas.index') }}"
           class="{{ request()->routeIs('dosen.kelas.*') ? 'active' : '' }}">
            <i class="fas fa-chalkboard"></i> Kelas Saya
        </a>

    @endif

    {{-- MAHASISWA --}}
    @if (auth()->user()->role === 'mahasiswa')

        <a href="{{ route('mahasiswa.dashboard') }}"
           class="{{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    @endif
</nav>
