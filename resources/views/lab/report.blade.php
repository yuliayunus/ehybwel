<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Praktikum - {{ $session->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 p-6 md:p-10">
    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl shadow">
        <!-- Header & Tombol Aksi -->
        <div class="flex flex-wrap justify-between items-start gap-4 border-b pb-6 mb-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-orange-600">Laporan Hasil Praktikum Live</p>
                <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $session->title }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $session->instructions }}</p>
                <p class="text-xs text-gray-400 mt-2">Tanggal Sesi: {{ $session->created_at->format('d M Y, H:i') }} WIB</p>
            </div>

            <div class="flex items-center gap-3 no-print">
                <a href="{{ route('dosen.lab.export', $session->id) }}"
                   class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                    📥 Export Excel (CSV)
                </a>
                <button onclick="window.print()"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold cursor-pointer">
                    🖨️ Cetak / Simpan PDF
                </button>
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        @php
            $totalPeserta = $session->submissions->count();
            $sudahDinilai = $session->submissions->whereNotNull('score');
            $rataRata = $sudahDinilai->count() > 0 ? round($sudahDinilai->avg('score'), 1) : 0;
            $tertinggi = $sudahDinilai->count() > 0 ? $sudahDinilai->max('score') : 0;
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-gray-50 border rounded-lg p-4">
                <div class="text-xs text-gray-500 uppercase">Total Mahasiswa</div>
                <div class="text-2xl font-bold text-gray-900 mt-1">{{ $totalPeserta }} Orang</div>
            </div>
            <div class="bg-gray-50 border rounded-lg p-4">
                <div class="text-xs text-gray-500 uppercase">Rata-Rata Nilai</div>
                <div class="text-2xl font-bold text-blue-600 mt-1">{{ $rataRata }}</div>
            </div>
            <div class="bg-gray-50 border rounded-lg p-4">
                <div class="text-xs text-gray-500 uppercase">Nilai Tertinggi</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $tertinggi }}</div>
            </div>
        </div>

        <!-- Tabel Hasil & Kode Mahasiswa -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="border border-gray-300 px-3 py-2 w-10 text-center">No</th>
                        <th class="border border-gray-300 px-3 py-2">Mahasiswa</th>
                        <th class="border border-gray-300 px-3 py-2 w-1/3">Kode Program</th>
                        <th class="border border-gray-300 px-3 py-2 w-1/4">Output Console</th>
                        <th class="border border-gray-300 px-3 py-2 text-center w-20">Nilai</th>
                        <th class="border border-gray-300 px-3 py-2">Catatan Dosen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($session->submissions as $index => $sub)
                        <tr class="align-top hover:bg-gray-50">
                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $index + 1 }}</td>
                            <td class="border border-gray-300 px-3 py-2">
                                <div class="font-semibold text-gray-900">{{ $sub->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $sub->user->username }}</div>
                            </td>
                            <td class="border border-gray-300 px-3 py-2">
                                <pre class="text-xs font-mono bg-gray-900 text-blue-200 p-2 rounded whitespace-pre-wrap">{{ $sub->code }}</pre>
                            </td>
                            <td class="border border-gray-300 px-3 py-2">
                                <pre class="text-xs font-mono bg-gray-100 text-gray-800 p-2 rounded whitespace-pre-wrap">{{ $sub->output ?: '(Tidak dijalankan)' }}</pre>
                            </td>
                            <td class="border border-gray-300 px-3 py-2 text-center font-bold text-base">
                                @if($sub->score !== null)
                                    <span class="text-emerald-700">{{ $sub->score }}</span>
                                @else
                                    <span class="text-xs font-normal text-gray-400">Belum</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-3 py-2 text-xs text-gray-600">
                                {{ $sub->feedback ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border border-gray-300 px-4 py-6 text-center text-gray-500">
                                Belum ada data mahasiswa pada sesi praktikum ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>