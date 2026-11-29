<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Termwind\Question;

class QuizQuestionController extends Controller
{
    public function index(Quiz $quiz)
    {
        $questions = $quiz->questions()->with('options')->get();

        return view('dosen.quiz.questions', compact('quiz', 'questions'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $request->validate([
            'question_text' => 'required',
            'type'          => 'required',
        ]);

        if ($request->type !== 'essay') {

            $validOptions = [];
            $hasCorrect   = false;

            if ($request->has('options')) {

                foreach ($request->options as $key => $optionText) {

                    $optionText = trim($optionText ?? '');
                    $optionImageExists = $request->hasFile("option_images.$key");

                    // cek opsi valid (punya text atau gambar)
                    if ($optionText !== '' || $optionImageExists) {

                        $validOptions[] = $key;

                        if ($request->correct_option == $key) {
                            $hasCorrect = true;
                        }
                    }
                }
            }

            // minimal 2 opsi valid
            if (count($validOptions) < 2) {
                return back()->withErrors([
                    'options' => 'Minimal harus memiliki 2 opsi jawaban.'
                ])->withInput();
            }

            // minimal 1 jawaban benar
            if (!$hasCorrect) {
                return back()->withErrors([
                    'correct_option' => 'Harus memilih satu jawaban yang benar.'
                ])->withInput();
            }
        }

        $questionImagePath = null;

        if ($request->hasFile('question_image')) {
            $questionImagePath = $request->file('question_image')
                ->store('quiz/questions', 'public');
        }

        $question = QuizQuestion::create([
            'quiz_id'        => $quiz->id,
            'question_text'  => $request->question_text,
            'question_image' => $questionImagePath,
            'type'           => $request->type,
            'score'          => $request->score ?? 1,
        ]);
        
        if ($request->type !== 'essay') {

            foreach ($request->options as $key => $optionText) {

                $optionText = trim($optionText ?? '');
                $optionImagePath = null;

                if ($request->hasFile("option_images.$key")) {
                    $optionImagePath = $request->file("option_images.$key")
                        ->store('quiz/options', 'public');
                }

                // hanya simpan opsi valid
                if ($optionText === '' && !$optionImagePath) {
                    continue;
                }

                QuizOption::create([
                    'question_id'  => $question->id,
                    'option_text'  => $optionText !== '' ? $optionText : null,
                    'option_image' => $optionImagePath,
                    'is_correct'   => $request->correct_option == $key,
                ]);
            }
        }

        return back()->with('success', 'Soal berhasil ditambahkan');
    }

    public function destroy(QuizQuestion $question)
    {
        // Optional: hapus gambar soal jika ada
        if ($question->question_image) {
            Storage::disk('public')->delete($question->question_image);
        }

        // Optional: hapus gambar opsi jika ada
        foreach ($question->options as $option) {
            if ($option->option_image) {
                Storage::disk('public')->delete($option->option_image);
            }
        }

        $question->delete();

        return back()->with('success', 'Soal dihapus');
    }

    public function update(Request $request, QuizQuestion $question)
    {
        $request->validate([
            'question_text' => 'required',
            'type'          => 'required',
            'score'         => 'required|numeric',
        ]);

        // ================= UPDATE GAMBAR SOAL =================
        if ($request->hasFile('question_image')) {

            if ($question->question_image) {
                Storage::disk('public')->delete($question->question_image);
            }

            $question->question_image = $request->file('question_image')
                ->store('quiz/questions', 'public');
        }

        $question->update([
            'question_text' => $request->question_text,
            'type'          => $request->type,
            'score'         => $request->score,
        ]);

        // ================= UPDATE OPSI =================
        if ($request->type !== 'essay') {

            // hapus opsi lama
            foreach ($question->options as $option) {
                if ($option->option_image) {
                    Storage::disk('public')->delete($option->option_image);
                }
            }

            $question->options()->delete();

            foreach ($request->options as $key => $optionText) {

                $optionText = trim($optionText ?? '');
                $optionImagePath = null;

                if ($request->hasFile("option_images.$key")) {
                    $optionImagePath = $request->file("option_images.$key")
                        ->store('quiz/options', 'public');
                }

                if ($optionText === '' && !$optionImagePath) {
                    continue;
                }

                QuizOption::create([
                    'question_id'  => $question->id,
                    'option_text'  => $optionText ?: null,
                    'option_image' => $optionImagePath,
                    'is_correct'   => $request->correct_option == $key,
                ]);
            }
        }

        return back()->with('success','Soal berhasil diupdate');
    }
}