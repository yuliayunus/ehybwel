<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $session->title }} - Lab Python</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/pyodide/v0.26.2/full/pyodide.js"></script>
    @vite(['resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white h-screen flex flex-col overflow-hidden">
    <div class="bg-gray-800 px-6 py-3 flex flex-col md:flex-row justify-between items-start md:items-center gap-3 border-b border-gray-700 shrink-0">
        <div class="flex-1 min-w-0 w-full">
            <h1 class="font-bold text-lg text-orange-400 truncate">{{ $session->title }}</h1>
            @if(!empty(trim($session->instructions ?? '')))
                <div class="mt-1.5 px-3 py-2 bg-gray-900/80 border border-gray-700 rounded text-xs text-gray-200 whitespace-pre-line leading-relaxed max-h-20 overflow-y-auto">
                    <span class="font-semibold text-orange-300">Instruksi Soal:</span> {{ trim($session->instructions) }}
                </div>
            @else
                <p class="text-xs text-gray-400 italic mt-0.5">Tidak ada instruksi tambahan untuk sesi ini.</p>
            @endif
        </div>
        <div class="flex items-center gap-3 shrink-0 self-end md:self-center">
            <span id="sync-status" class="text-xs text-gray-400">Tersimpan</span>
            <button id="run-btn" disabled class="bg-green-600 hover:bg-green-500 disabled:bg-gray-600 px-4 py-2 rounded font-semibold text-sm">
                Memuat Python...
            </button>
        </div>
    </div>

    <div class="flex-1 min-h-0 grid grid-cols-1 md:grid-cols-2">
        <div id="editor" class="h-full w-full border-r border-gray-700"></div>
        <div class="h-full min-h-0 p-4 bg-black font-mono text-sm flex flex-col">
            <div class="text-gray-400 text-xs mb-2 uppercase tracking-wider shrink-0">Console Output</div>
            <pre id="output" class="flex-1 text-green-400 whitespace-pre-wrap overflow-auto">{{ $submission->output }}</pre>
        </div>
    </div>

    <!-- Modal Hasil Penilaian Dosen (Muncul otomatis saat sesi berakhir) -->
    <div id="result-modal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-gray-800 border border-gray-700 rounded-xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-orange-500/20 text-orange-400 flex items-center justify-center font-bold text-xl">
                    ✓
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Sesi Praktikum Berakhir</h2>
                    <p class="text-xs text-gray-400">Berikut hasil evaluasi pengerjaan kode Anda</p>
                </div>
            </div>

            <div class="bg-gray-900/90 border border-gray-700 rounded-lg p-4 mb-4">
                <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Nilai Akhir</div>
                <div id="modal-score" class="text-3xl font-extrabold text-emerald-400">Memuat...</div>
            </div>

            <div class="bg-gray-900/90 border border-gray-700 rounded-lg p-4 mb-6">
                <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Catatan Dosen</div>
                <p id="modal-feedback" class="text-sm text-gray-200 leading-relaxed whitespace-pre-line">Memuat catatan...</p>
            </div>

            <a href="{{ $praktikum ? url('/mahasiswa/section/' . $praktikum->section_id) : url('/mahasiswa/dashboard') }}"
               class="block w-full text-center bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2.5 px-4 rounded-lg transition">
                Selesai & Kembali ke Kelas
            </a>
        </div>
    </div>

    <script type="module">
        import * as monaco from 'https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/+esm';

        let editor, pyodide, typingTimer;
        let isSessionEnded = false;
        const syncUrl = "{{ route('mahasiswa.lab.sync', $session->id) }}";
        const statusUrl = "{{ route('mahasiswa.lab.status', $session->id) }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        async function fetchAndShowGrade() {
            try {
                const res = await fetch(statusUrl);
                const data = await res.json();

                document.getElementById('modal-score').innerText =
                    (data.score !== null && data.score !== undefined) ? data.score + ' / 100' : 'Belum Dinilai';
                document.getElementById('modal-feedback').innerText =
                    data.feedback ? data.feedback : 'Tidak ada catatan tambahan dari dosen.';
            } catch (err) {
                document.getElementById('modal-score').innerText = '-';
                document.getElementById('modal-feedback').innerText = 'Silakan cek halaman nilai untuk detail evaluasi.';
            }
        }

        function handleSessionEnded(prefetchedData = null) {
            if (isSessionEnded) return;
            isSessionEnded = true;

            if (editor) editor.updateOptions({ readOnly: true });
            const runBtn = document.getElementById('run-btn');
            if (runBtn) runBtn.disabled = true;
            document.getElementById('sync-status').innerText = 'Sesi Berakhir';

            // Tampilkan modal hasil penilaian
            document.getElementById('result-modal').classList.remove('hidden');

            if (prefetchedData) {
                document.getElementById('modal-score').innerText =
                    (prefetchedData.score !== null && prefetchedData.score !== undefined) ? prefetchedData.score + ' / 100' : 'Belum Dinilai';
                document.getElementById('modal-feedback').innerText =
                    prefetchedData.feedback ? prefetchedData.feedback : 'Tidak ada catatan tambahan dari dosen.';
            } else {
                fetchAndShowGrade();
            }
        }

        // 1. Inisialisasi Monaco Editor (ESM tanpa RequireJS)
        editor = monaco.editor.create(document.getElementById('editor'), {
            value: @json($submission->code),
            language: 'python',
            theme: 'vs-dark',
            fontSize: 15,
            automaticLayout: true
        });

        // Kirim kode ke dosen setiap kali mahasiswa berhenti mengetik 700ms
        editor.onDidChangeModelContent(() => {
            if (isSessionEnded) return;
            document.getElementById('sync-status').innerText = 'Mengetik...';
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => syncToServer(), 700);
        });

        // 2. Muat Pyodide (Python Runtime)
        async function initPython() {
            try {
                pyodide = await window.loadPyodide();
                const btn = document.getElementById('run-btn');
                if (!isSessionEnded) {
                    btn.disabled = false;
                    btn.innerText = '▶ Jalankan Kode';
                }
            } catch (err) {
                console.error('Gagal memuat Pyodide:', err);
                document.getElementById('run-btn').innerText = 'Gagal Memuat Python';
            }
        }
        initPython();

        // 3. Eksekusi Python saat tombol Run diklik
        document.getElementById('run-btn').addEventListener('click', async () => {
            if (isSessionEnded || !pyodide) return;
            const outputEl = document.getElementById('output');
            outputEl.innerText = 'Menjalankan...';
            try {
                pyodide.runPython(`
                    import sys, io, builtins
                    from js import prompt

                    sys.stdout = io.StringIO()

                    def custom_input(text=""):
                        res = prompt(str(text))
                        if res is None:
                            return ""
                        print(f"{text}{res}")
                        return res

                    builtins.input = custom_input
                `);
                await pyodide.runPythonAsync(editor.getValue());
                const stdout = pyodide.runPython("sys.stdout.getvalue()");
                outputEl.innerText = stdout || '(Program selesai tanpa output)';
            } catch (err) {
                outputEl.innerText = err;
            }
            syncToServer(outputEl.innerText);
        });

        // 4. Sinkronisasi ke Backend & Reverb
        function syncToServer(output = null) {
            if (isSessionEnded) return;
            fetch(syncUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    code: editor.getValue(),
                    output: output
                })
            }).then(res => {
                if (res.status === 403) {
                    handleSessionEnded();
                    return;
                }
                document.getElementById('sync-status').innerText = 'Live Terhubung ✓';
            });
        }

        // 5. Dengarkan Sinyal Penutupan Sesi dari Dosen secara Real-Time (jika Reverb aktif)
        if (window.Echo) {
            window.Echo.private(`lab.session.{{ $session->id }}`)
                .listen('SessionEnded', (e) => {
                    handleSessionEnded();
                });
        }

        // 6. Polling otomatis setiap 4 detik (tetap jalan walau Reverb mati)
        setInterval(async () => {
            if (isSessionEnded) return;
            try {
                const res = await fetch(statusUrl);
                if (!res.ok) return;
                const data = await res.json();
                if (data.status === 'ended' || data.status === 'closed' || data.status === 'finished') {
                    handleSessionEnded(data);
                }
            } catch (e) {
                // Abaikan error jaringan sementara
            }
        }, 4000);
    </script>
</body>
</html>