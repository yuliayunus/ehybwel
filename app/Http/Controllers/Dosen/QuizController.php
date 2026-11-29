<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Carbon\Carbon;


class QuizController extends Controller
{
    public function index(Section $section)
    {
        $quizzes = $section->quizzes()->latest()->get();

        return view('dosen.quiz.index', compact('section', 'quizzes'));
    }

    public function store(Request $request, Section $section)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'duration'    => 'required|integer|min:1',
            'start_time'  => 'nullable|date',
        ]);

        $startTime = null;
        $endTime   = null;

        if ($request->start_time && $request->duration) {

            $startTime = Carbon::parse($request->start_time);

            $duration = (int) $request->duration; 
            
            $endTime = $startTime->copy()->addMinutes($duration);

        }

        Quiz::create([
            'section_id'  => $section->id,
            'title'       => $request->title,
            'description' => $request->description,
            'duration'    => $request->duration,
            'start_time'  => $startTime,
            'end_time'    => $endTime,
            'is_published'=> false,
        ]);

        return back()->with('success', 'Quiz berhasil dibuat');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return back()->with('success', 'Quiz berhasil dihapus');
    }

    public function update(Request $request, Quiz $quiz)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|integer|min:1'
        ]);

        $quiz->update([
            'title' => $request->title,
            'description' => $request->description,
            'duration' => $request->duration,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return back()->with('success', 'Quiz berhasil diperbarui');
    }

    public function publish(Quiz $quiz)
    {
        // Cegah publish kalau belum ada soal
        if ($quiz->questions()->count() === 0) {
            return back()->withErrors('Quiz belum memiliki soal.');
        }

        $quiz->update([
            'is_published' => true
        ]);

        return back()->with('success', 'Quiz berhasil dipublish.');
    }

}