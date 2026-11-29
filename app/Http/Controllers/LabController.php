<?php

namespace App\Http\Controllers;

use App\Events\CodeUpdated;
use App\Events\SessionEnded;
use App\Models\LabSession;
use App\Models\LabSubmission;
use App\Models\PraktikumSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class LabController extends Controller
{
    // Halaman daftar sesi praktikum (untuk Dosen & Mahasiswa)
    public function index()
    {
        $sessions = LabSession::latest()->get();
        return view('lab.index', compact('sessions'));
    }

    // Dosen membuat sesi praktikum baru
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'instructions' => 'nullable|string',
            'starter_code' => 'nullable|string',
        ]);

        LabSession::create([
            'dosen_id'     => Auth::id(),
            'title'        => $request->title,
            'instructions' => $request->instructions,
            'starter_code' => $request->starter_code ?? "print('Halo dari e-Hybwel Lab!')",
        ]);

        return back()->with('success', 'Sesi laboratorium berhasil dibuat');
    }

    // Ruang Live Coding Mahasiswa
   // Ruang Live Coding Mahasiswa
public function workspace($id)
{
    $session = LabSession::findOrFail($id);

    // Cek apakah sesi praktikum sudah diakhiri oleh dosen
    $praktikum = PraktikumSession::where('lab_session_id', $session->id)->first();
    if ($praktikum && !$praktikum->is_active) {
        return redirect('/mahasiswa/section/' . $praktikum->section_id)
            ->with('error', 'Sesi praktikum live telah diakhiri oleh dosen.');
    }

    $submission = LabSubmission::firstOrCreate(
        ['lab_session_id' => $session->id, 'user_id' => Auth::id()],
        ['code' => $session->starter_code, 'output' => '']
    );

    return view('lab.workspace', compact('session', 'submission', 'praktikum'));
}

    // Endpoint AJAX saat mahasiswa mengetik atau menekan tombol Run
    public function syncCode(Request $request, $id)
    {
        // Tolak sinkronisasi jika sesi sudah dinonaktifkan dosen
        $praktikum = PraktikumSession::where('lab_session_id', $id)->first();
        if ($praktikum && !$praktikum->is_active) {
            return response()->json(['status' => 'ended', 'message' => 'Sesi praktikum telah berakhir'], 403);
        }

        $submission = LabSubmission::where('lab_session_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $submission->update([
            'code'   => $request->code,
            'output' => $request->output ?? $submission->output,
        ]);

        // Siarkan perubahan kode langsung ke layar dosen
        broadcast(new CodeUpdated($id, Auth::id(), $submission->code, $submission->output));

        return response()->json(['status' => 'synced']);
    }

    // Layar Monitoring Live untuk Dosen
    public function monitor($id)
    {
        $session = LabSession::with('submissions.user')->findOrFail($id);
        return view('lab.monitor', compact('session'));
    }

    // Dosen mengakhiri sesi Live Coding
    public function endSession($id)
    {
        $labSession = LabSession::findOrFail($id);

        // Nonaktifkan sesi praktikum yang terhubung dengan lab ini
        $praktikum = PraktikumSession::where('lab_session_id', $labSession->id)->first();

        if ($praktikum) {
            $praktikum->update(['is_active' => false]);

            // Siarkan sinyal penghentian sesi ke layar mahasiswa
            broadcast(new SessionEnded($labSession->id));

            return redirect('/dosen/section/' . $praktikum->section_id . '/praktikum')
                ->with('success', 'Sesi Live Coding telah diakhiri.');
        }

        broadcast(new SessionEnded($labSession->id));

        return redirect('/dashboard')->with('success', 'Sesi Live Coding telah diakhiri.');
    }
    
    // Simpan nilai & feedback per mahasiswa secara langsung (AJAX)
    public function gradeSubmission(Request $request, $id, $submissionId)
    {
        $request->validate([
            'score'    => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string|max:500',
        ]);

        $submission = LabSubmission::where('lab_session_id', $id)
            ->where('id', $submissionId)
            ->firstOrFail();

        $submission->update([
            'score'    => $request->score,
            'feedback' => $request->feedback,
        ]);

        return response()->json([
            'status'  => 'saved',
            'message' => 'Nilai berhasil disimpan'
        ]);
    }

    // Halaman Rekap & Report Hasil Praktikum (Siap Cetak / PDF)
    public function report($id)
    {
        $session = LabSession::with(['submissions.user'])->findOrFail($id);
        return view('lab.report', compact('session'));
    }

 // Analisis kode & output mahasiswa secara otomatis menggunakan AI (Groq)
    public function analyzeSubmission($id,$submissionId)
    {
        set_time_limit(60);

        $session = LabSession::findOrFail($id);
        $submission = LabSubmission::where('lab_session_id',$id)
            ->where('id', $submissionId)
            ->firstOrFail();

        $apiKey = env('GROQ_API_KEY');
        if (!$apiKey) {
            return response()->json(['message' => 'GROQ_API_KEY belum diatur di file .env'], 500);
        }

        $httpOptions = [
            'curl' => [
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            ],
            'connect_timeout' => 15,
            'timeout' => 30,
        ];

        // 1. Ambil daftar model aktif dari akun Groq Anda secara otomatis
        $modelsResponse = Http::withoutVerifying()
            ->withOptions($httpOptions)
            ->withToken($apiKey)
            ->get('https://api.groq.com/openai/v1/models');

        if (!$modelsResponse->successful()) {
            $err =$modelsResponse->json('error.message') ?? 'Gagal mengambil daftar model Groq';
            return response()->json(['message' => $err], 500);
        }

        $selectedModel = null;
        foreach ($modelsResponse->json('data', []) as$item) {
            $modelId =$item['id'] ?? '';
            if (
                $modelId !== '' and
                !str_contains($modelId, 'whisper') and
                !str_contains($modelId, 'guard') and
                !str_contains($modelId, 'tts')
            ) {
                $selectedModel =$modelId;
                if (str_contains($modelId, 'llama') or str_contains($modelId, 'qwen')) {
                    break;
                }
            }
        }

        if (!$selectedModel) {
            return response()->json(['message' => 'Tidak ada model teks yang aktif di akun Groq Anda.'], 500);
        }

        $instruksi =$session->instructions ? $session->instructions : 'Kerjakan kode Python';$outputConsole = $submission->output ? $submission->output : '(Belum dijalankan / tidak ada output)';

        $prompt = "Anda adalah asisten dosen praktikum pemrograman Python. Evaluasi hasil kerja mahasiswa berikut secara objektif, singkat, dan konstruktif dalam Bahasa Indonesia.\n\n"
                . "Instruksi Praktikum: " . $instruksi . "\n"
                . "Kode Mahasiswa:\n```python\n" . $submission->code . "\n```\n"
                . "Output Console:\n" . $outputConsole . "\n\n"
                . "Berikan respons HANYA dalam format JSON valid tanpa markdown dengan 2 kunci: "
                . "\"score\" (angka integer 0-100) dan \"feedback\" (catatan evaluasi singkat 1-2 kalimat mengenai ketepatan logika, error sintaks, atau output).";

        // 2. Kirim permintaan evaluasi menggunakan model yang terdeteksi aktif
        $response = Http::withoutVerifying()
            ->withOptions($httpOptions)
            ->withToken($apiKey)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $selectedModel,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ]);

        if (!$response->successful()) {
            $errorDetail = $response->json('error.message') ?? 'Gagal menghubungi layanan AI Groq (HTTP ' . $response->status() . ')';
            return response()->json(['message' => $errorDetail], 500);
        }

        $resultText = $response->json('choices.0.message.content');
        $analysis = json_decode($resultText, true);

        return response()->json([
            'score'    => $analysis['score'] ?? 0,
            'feedback' => $analysis['feedback'] ?? 'Analisis selesai.'
        ]);
    }

    // Contoh endpoint cek status / hasil mahasiswa
    public function checkStatus($id)
    {
        $session = LabSession::findOrFail($id);
        $submission = LabSubmission::where('lab_session_id', $id)
            ->where('user_id', auth()->id())
            ->first();

        return response()->json([
            'status'   => $session->status, // misal: 'active' atau 'ended'
            'score'    => $submission->score ?? null,
            'feedback' => $submission->feedback ?? null,
        ]);
    }
    // Export Laporan ke CSV (Bisa langsung dibuka di Microsoft Excel)
    public function exportReport($id)
    {
        $session = LabSession::with(['submissions.user'])->findOrFail($id);
        $fileName = 'Laporan_Praktikum_' . str_replace(' ', '_', $session->title) . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($session) {
            $file = fopen('php://output', 'w');
            // BOM UTF-8 agar karakter rapi saat dibuka di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['No', 'NIM / Username', 'Nama Mahasiswa', 'Nilai', 'Catatan Dosen', 'Output Program', 'Kode Program']);

            foreach ($session->submissions as $index => $sub) {
                fputcsv($file, [
                    $index + 1,
                    $sub->user->username ?? '-',
                    $sub->user->name ?? '-',
                    $sub->score ?? 'Belum Dinilai',
                    $sub->feedback ?? '-',
                    $sub->output ?: '(Tidak ada output)',
                    $sub->code
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}