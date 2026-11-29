<?php

namespace App\Exports;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class QuizExport implements FromCollection, WithHeadings
{
    protected $quiz;

    public function __construct(Quiz $quiz)
    {
        $this->quiz = $quiz;
    }

    public function collection()
    {
        $attempts = QuizAttempt::with('user')
            ->where('quiz_id', $this->quiz->id)
            ->whereIn('status', ['finished','timeout'])
            ->get();

        $totalScore = $this->quiz->questions->sum('score');

        return $attempts->map(function ($attempt) use ($totalScore) {

            $nilai = $totalScore > 0
                ? round(($attempt->score / $totalScore) * 100)
                : 0;

            return [
                'Nomor BP'          => $attempt->user->username ?? '-',
                'Nama'              => $attempt->user->name,
                'Jam Submit'        => $attempt->finished_at,
                'Nilai'             => $nilai,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nomor BP',
            'Nama',
            'Jam Submit',
            'Nilai'
        ];
    }
}