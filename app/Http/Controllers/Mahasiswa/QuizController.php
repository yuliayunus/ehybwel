<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * Halaman mulai quiz
     */
    public function start(Quiz $quiz)
    {
        // Cek apakah quiz dipublish
        if (!$quiz->is_published) {
            abort(403, 'Quiz belum dipublish.');
        }

        // Cek waktu aktif quiz
        if ($quiz->start_time && now()->lt($quiz->start_time)) {
            abort(403, 'Quiz belum dimulai.');
        }

        if ($quiz->end_time && now()->gte($quiz->end_time)) {

            $attempt = $quiz->attempts()
                ->where('user_id', Auth::id())
                ->where('status','ongoing')
                ->first();

            if ($attempt) {

                // hitung nilai otomatis
                app()->call(
                    [self::class, 'autoSubmit'],
                    ['attempt' => $attempt]
                );
            }

            return redirect()
                ->route('mahasiswa.quiz.result', $quiz->id);
        }

        // Cek apakah sudah pernah attempt (jika hanya 1x)
        $existingAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingAttempt) {
            return redirect()->route('mahasiswa.quiz.show', $quiz->id);
        }

        // Buat attempt baru
        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => Auth::id(),
            'started_at' => now(),
            'status' => 'ongoing'
        ]);

        return redirect()->route('mahasiswa.quiz.show', $quiz->id);
    }

    public function autoSubmit($attempt)
    {
        $quiz = $attempt->quiz;

        $score = 0;

        foreach ($quiz->questions as $question) {

            $answer = QuizAnswer::where(
                'attempt_id',
                $attempt->id
            )->where(
                'question_id',
                $question->id
            )->first();

            /*
            =============================
            JIKA BELUM DIJAWAB
            =============================
            */
            if (!$answer) {

                QuizAnswer::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'selected_option_id' => null,
                    'essay_answer' => null,
                    'is_correct' => false
                ]);

                continue;
            }

            /*
            =============================
            HITUNG NILAI
            =============================
            */
            if ($answer->is_correct === true) {
                $score += $question->score ?? 0;
            }
        }

        $attempt->update([
            'score' => $score,
            'status' => 'finished',
            'finished_at' => now()
        ]);
    }

    /**
     * Tampilkan soal quiz
     */
    public function show(Quiz $quiz)
    {
        $now = now();

        // ===============================
        // GLOBAL VALIDATION 
        // ===============================

        $start = $quiz->start_time ? Carbon::parse($quiz->start_time) : null;
        $end   = $quiz->end_time ? Carbon::parse($quiz->end_time) : null;

        if ($start && $now->lt($start)) {
            abort(403, 'Quiz belum dimulai.');
        }

        if ($end && $now->gt($end)) {

            $attempt = QuizAttempt::where('quiz_id',$quiz->id)
                ->where('user_id',Auth::id())
                ->where('status','ongoing')
                ->first();

            if ($attempt) {
                $this->autoSubmit($attempt);
            }

            return redirect()->route('mahasiswa.quiz.result',$quiz->id);
        }

        // ===============================
        // GET ATTEMPT 
        // ===============================

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$attempt) {
            return redirect()->route('mahasiswa.quiz.start', $quiz->id);
        }

        // ===============================
        // STATUS CHECK
        // ===============================

        if (!in_array($attempt->status, ['ongoing', 'pending_review'])) {
            return redirect()->route('mahasiswa.quiz.result', $quiz->id);
        }

        // ===============================
        // PERSONAL TIMER CHECK
        // ===============================

        $personalEnd = Carbon::parse($attempt->started_at)
            ->addMinutes((int) $quiz->duration);

        if ($now->gt($personalEnd)) {

            $attempt->update([
                'finished_at' => $personalEnd,
                'status'      => 'timeout'
            ]);

            return redirect()->route('mahasiswa.quiz.result', $quiz->id);
        }

        // ===============================
        // LOAD QUESTIONS
        // ===============================

        $allQuestionIds = $quiz->questions()->pluck('id')->toArray();

        if (empty($allQuestionIds)) {
            abort(404, 'Quiz belum memiliki soal.');
        }

        $questionOrder = $attempt->question_order;

        if (is_string($questionOrder)) {
            $questionOrder = json_decode($questionOrder, true);
        }

        if (!is_array($questionOrder) || empty($questionOrder)) {

            shuffle($allQuestionIds);

            $attempt->update([
                'question_order' => json_encode($allQuestionIds)
            ]);

            $questionOrder = $allQuestionIds;
        }

        $questions = $quiz->questions()
            ->whereIn('id', $questionOrder)
            ->with('options')
            ->get()
            ->sortBy(function ($question) use ($questionOrder) {
                return array_search($question->id, $questionOrder);
            })
            ->values();

        return view('mahasiswa.quiz.show', [
            'quiz'        => $quiz,
            'attempt'     => $attempt,
            'questions'   => $questions,
            'personalEnd' => $personalEnd
        ]);
    }
    /**
     * Submit quiz
     */
    public function submit(Request $request, Quiz $quiz)
    {
   
    $attempt = QuizAttempt::where('quiz_id', $quiz->id)
        ->where('user_id', Auth::id())
        ->where('status', 'ongoing')
        ->first();

    if (!$attempt) {
        return redirect()->route('mahasiswa.quiz.show', $quiz->id)
            ->withErrors('Attempt tidak ditemukan.');
    }

    $now = now();

    $personalEnd = Carbon::parse($attempt->started_at)
        ->addMinutes((int) $quiz->duration);

    if ($now->gt($personalEnd)) {

        // tetap lanjut proses penyimpanan jawaban
        $request->merge(['force_submit' => true]);

    }

    DB::beginTransaction();

    try {

        $score = 0;

        QuizAnswer::where('attempt_id', $attempt->id)->delete();

        $questions = $quiz->questions()->with('options')->get();

        foreach ($questions as $question) {

            $answerInput = $request->input('question_' . $question->id);

            $isCorrect = null;
            $selectedOptionId = null;
            $essayAnswer = null;

            if (in_array($question->type, ['multiple_choice', 'true_false'])) {

                $selectedOptionId = $answerInput;

                $correctOption = $question->options
                    ->where('is_correct', true)
                    ->first();

                if (!empty($selectedOptionId)
                    && $correctOption
                    && $correctOption->id == $selectedOptionId) {

                    $isCorrect = true;
                    $score += ($question->score ?? 0);

                } else {

                    // kosong ATAU salah = 0
                    $isCorrect = false;
                }
            }

            if ($question->type === 'essay') {
                $essayAnswer = $answerInput;
            }

            QuizAnswer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'selected_option_id' => $selectedOptionId,
                'essay_answer' => $essayAnswer,
                'is_correct' => $isCorrect
            ]);
        }

        $hasEssay = $questions->contains('type', 'essay');

        $attempt->update([
            'score' => $score,
            'status' => $request->has('force_submit')
                ? 'timeout'
                : ($hasEssay ? 'pending_review' : 'finished'),
            'finished_at' => $now
        ]);

        DB::commit();

        return redirect()->route('mahasiswa.quiz.result', $quiz->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }


    /**
     * Halaman hasil quiz mahasiswa
     */
    public function result(Quiz $quiz)
    {
        $attempt = $quiz->attempts()
            ->where('user_id',Auth::id())
            ->first();

        if($attempt && $attempt->status === 'ongoing'
        && now()->gte($quiz->end_time)){

            $this->autoSubmit($attempt);
        }

        return view('mahasiswa.quiz.result', compact('quiz', 'attempt'));
    }
}