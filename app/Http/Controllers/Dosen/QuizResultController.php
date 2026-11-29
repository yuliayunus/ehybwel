<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use App\Exports\QuizExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizResultController extends Controller
{
    /**
     * Halaman daftar hasil quiz
     */
    public function index(Quiz $quiz)
    {
        $attempts = QuizAttempt::with('user')
            ->where('quiz_id', $quiz->id)
            ->whereIn('status', ['finished','timeout', 'pending_review'])
            ->latest()
            ->get();

        return view('dosen.quiz.results', compact('quiz','attempts'));
    }

    /**
     * Detail hasil per mahasiswa
     */
    public function detail(Quiz $quiz, QuizAttempt $attempt)
    {
        $attempt->load('user');

        $answers = QuizAnswer::with(['question.options'])
            ->where('attempt_id', $attempt->id)
            ->get();

        return view('dosen.quiz.result_detail', compact('quiz','attempt','answers'));
    }

    /**
     * Export ke Excel
     */
    public function export(Quiz $quiz)
    {
        return Excel::download(new QuizExport($quiz), 'rekap-quiz-'.$quiz->id.'.xlsx');
    }

    public function review(Request $request, Quiz $quiz, QuizAnswer $answer)
    {
        $request->validate([
            'manual_score' => 'required|numeric|min:0'
        ]);

        $answer->update([
            'manual_score' => $request->manual_score,
            'reviewed'     => true,
            'feedback'     => $request->feedback
        ]);

        $attempt = $answer->attempt;

        $totalScore = 0;

        foreach ($attempt->answers()->with('question')->get() as $ans) {

            if ($ans->question->type === 'essay') {
                $totalScore += $ans->manual_score ?? 0;
            } else {
                if ($ans->is_correct) {
                    $totalScore += $ans->question->score;
                }
            }
        }

        $attempt->update([
            'score'  => $totalScore,
            'status' => 'finished'
        ]);

        return back()->with('success','Nilai berhasil diperbarui.');
    }
}