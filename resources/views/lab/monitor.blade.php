<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Monitor: {{ $session->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white min-h-screen p-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap justify-between items-start gap-4 mb-6 border-b border-gray-700 pb-4">
            <div class="flex-1 min-w-[260px]">
                <span class="text-xs bg-red-600 px-2 py-1 rounded font-bold uppercase tracking-wider animate-pulse">● LIVE MONITORING</span>
                <h1 class="text-2xl font-bold text-orange-400 mt-1">{{ $session->title }}</h1>

                @if(!empty(trim((string) $session->instructions)))
                    <div class="mt-2 p-3 bg-gray-800/90 border border-gray-700 rounded-lg text-xs text-gray-200 whitespace-pre-line leading-relaxed">
                        <span class="font-semibold text-orange-300">Instruksi Soal:</span> {{ trim((string) $session->instructions) }}
                    </div>
                @else
                    <p class="text-xs text-gray-400 italic mt-1">Tidak ada instruksi tambahan untuk sesi ini.</p>
                @endif
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('dosen.lab.report', $session->id) }}"
                   target="_blank"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold transition">
                    📊 Report & Rekap Nilai
                </a>

                <form method="POST"
                      action="{{ route('dosen.lab.end', $session->id) }}"
                      onsubmit="return confirm('Yakin ingin mengakhiri sesi Live Coding ini? Mahasiswa tidak akan bisa mengakses ruang coding lagi.')">
                    @csrf
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-semibold cursor-pointer transition">
                        ■ Akhiri Live
                    </button>
                </form>

                <a href="{{ url()->previous() }}" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded text-sm">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="student-grid">
            @if($session->submissions && $session->submissions->count() > 0)
                @foreach($session->submissions as $sub)
                    <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden flex flex-col">
                        <div class="bg-gray-750 px-4 py-2 border-b border-gray-700 flex justify-between items-center">
                            <div>
                                <span class="font-bold text-sm text-white">{{ $sub->user->name }}</span>
                                <span class="text-xs text-gray-400 ml-2">({{ $sub->user->username }})</span>
                            </div>
                            <span id="status-{{ $sub->user_id }}" class="text-xs text-gray-400">Standby</span>
                        </div>

                        <pre id="code-{{ $sub->user_id }}" class="p-4 text-xs font-mono text-blue-300 bg-gray-950 h-44 overflow-auto whitespace-pre-wrap">{{ $sub->code }}</pre>

                        <div class="p-3 bg-black border-t border-gray-800">
                            <div class="text-[10px] text-gray-500 uppercase mb-1">Output Terakhir:</div>
                            <pre id="output-{{ $sub->user_id }}" class="text-xs font-mono text-green-400 h-16 overflow-auto whitespace-pre-wrap">{{ $sub->output ?: '(Belum dijalankan)' }}</pre>
                        </div>

                        <!-- Form Penilaian Individu Per Mahasiswa -->
                        <div class="p-3 bg-gray-850 border-t border-gray-700 flex flex-wrap items-center gap-2">
                            <input type="number"
                                   id="score-{{ $sub->id }}"
                                   value="{{ $sub->score }}"
                                   min="0" max="100"
                                   placeholder="Nilai (0-100)"
                                   class="w-28 bg-gray-900 border border-gray-600 rounded px-2.5 py-1.5 text-xs text-white focus:border-orange-400 focus:outline-none">

                            <input type="text"
                                   id="feedback-{{ $sub->id }}"
                                   value="{{ $sub->feedback }}"
                                   placeholder="Catatan penilaian (opsional)..."
                                   class="flex-1 min-w-[150px] bg-gray-900 border border-gray-600 rounded px-2.5 py-1.5 text-xs text-white focus:border-orange-400 focus:outline-none">

                            <!-- Tombol Analisis Otomatis AI -->
                            <button type="button"
                                    onclick="autoAnalyze({{ $sub->id }})"
                                    id="btn-ai-{{ $sub->id }}"
                                    title="Analisis kode & output otomatis"
                                    class="bg-purple-600 hover:bg-purple-500 text-white px-2.5 py-1.5 rounded text-xs font-semibold transition cursor-pointer">
                                ✨ Auto
                            </button>

                            <button type="button"
                                    onclick="saveGrade({{ $sub->id }})"
                                    id="btn-grade-{{ $sub->id }}"
                                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 rounded text-xs font-semibold transition cursor-pointer">
                                {{ $sub->score !== null ? '✓ Tersimpan' : 'Simpan Nilai' }}
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-span-2 text-center py-12 text-gray-400 bg-gray-800 rounded-lg">
                    Belum ada mahasiswa yang masuk ke ruang praktikum ini. Silakan refresh halaman setelah mahasiswa mulai bergabung.
                </div>
            @endif
        </div>
    </div>

    <script>
        function saveGrade(submissionId) {
            const score = document.getElementById(`score-${submissionId}`).value;
            const feedback = document.getElementById(`feedback-${submissionId}`).value;
            const btn = document.getElementById(`btn-grade-${submissionId}`);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            if (score === '' || score < 0 || score > 100) {
                alert('Masukkan nilai yang valid antara 0 sampai 100.');
                return;
            }

            btn.innerText = 'Menyimpan...';
            btn.disabled = true;

            fetch(`{{ url('/dosen/lab/' . $session->id . '/grade') }}/${submissionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ score: score, feedback: feedback })
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || `Error HTTP ${res.status}`);
                }
                btn.disabled = false;
                btn.innerText = '✓ Tersimpan';
                btn.classList.replace('bg-emerald-600', 'bg-teal-600');
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerText = 'Simpan Nilai';
                alert('Gagal menyimpan nilai: ' + err.message);
            });
        }

        function autoAnalyze(submissionId) {
            const btn = document.getElementById(`btn-ai-${submissionId}`);
            const scoreInput = document.getElementById(`score-${submissionId}`);
            const feedbackInput = document.getElementById(`feedback-${submissionId}`);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            btn.disabled = true;
            btn.innerText = '⏳...';

            fetch(`{{ url('/dosen/lab/' . $session->id . '/analyze') }}/${submissionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Gagal menganalisis');

                scoreInput.value = data.score;
                feedbackInput.value = data.feedback;
                btn.disabled = false;
                btn.innerText = '✨ Auto';
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerText = '✨ Auto';
                alert('Error AI: ' + err.message);
            });
        }
    </script>

    <script type="module">
        const sessionId = {{ $session->id }};
        const studentIds = @json($session->submissions->pluck('user_id'));

        if (window.Echo) {
            studentIds.forEach(studentId => {
                window.Echo.private(`lab.${sessionId}.${studentId}`)
                    .listen('CodeUpdated', (e) => {
                        const codeEl = document.getElementById(`code-${e.studentId}`);
                        const outputEl = document.getElementById(`output-${e.studentId}`);
                        const statusEl = document.getElementById(`status-${e.studentId}`);

                        if (codeEl) codeEl.innerText = e.code;
                        if (outputEl && e.output !== null) outputEl.innerText = e.output;
                        if (statusEl) {
                            statusEl.innerText = '● Sedang Mengetik...';
                            statusEl.classList.add('text-green-400');
                            setTimeout(() => {
                                statusEl.innerText = 'Tersinkron';
                                statusEl.classList.remove('text-green-400');
                            }, 1500);
                        }
                    });
            });
        }
    </script>
</body>
</html>