<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laboratorium Python - e-Hybwel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laboratorium Python Online</h1>
                <p class="text-sm text-gray-500">Praktikum pemrograman Python secara langsung (Live Coding)</p>
            </div>
                <a href="{{ route('dosen.dashboard') }}" class="btn btn-secondary">Kembali</a>
             </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form Buat Sesi Baru (Hanya Tampil untuk Dosen) --}}
        @if(auth()->user()->role === 'dosen')
        <div class="bg-white p-6 rounded-lg shadow mb-8 border-t-4 border-orange-500">
            <h2 class="font-bold text-lg mb-4 text-gray-800">+ Buat Sesi Praktikum Baru</h2>
            <form action="{{ route('dosen.lab.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Judul Praktikum</label>
                    <input type="text" name="title" required placeholder="Contoh: Pertemuan 1 - Dasar Variabel & Perulangan Python" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Instruksi / Soal</label>
                    <textarea name="instructions" rows="2" placeholder="Tuliskan soal atau instruksi tugas praktikum di sini..." class="mt-1 w-full border rounded px-3 py-2"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode Awal (Starter Code)</label>
                    <textarea name="starter_code" rows="4" class="mt-1 w-full border rounded px-3 py-2 font-mono text-sm bg-gray-900 text-green-400"># Tulis kode Python kamu di bawah ini
print("Halo Mahasiswa e-Hybwel!")</textarea>
                </div>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2 rounded">
                    Buka Ruang Praktikum
                </button>
            </form>
        </div>
        @endif

        {{-- Daftar Sesi Praktikum --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($sessions as $session)
                <div class="bg-white p-5 rounded-lg shadow flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold px-2 py-1 rounded bg-green-100 text-green-700">Aktif</span>
                        <h3 class="font-bold text-lg text-gray-800 mt-2">{{ $session->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $session->instructions }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t flex justify-end">
                        @if(auth()->user()->role === 'dosen')
                            <a href="{{ route('dosen.lab.monitor', $session->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold">
                                Pantau Live Coding Mahasiswa →
                            </a>
                        @else
                            <a href="{{ route('mahasiswa.lab.workspace', $session->id) }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded text-sm font-semibold">
                                Masuk Ruang Coding →
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white p-8 rounded-lg shadow text-center text-gray-500">
                    Belum ada sesi praktikum Python yang dibuka.
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>