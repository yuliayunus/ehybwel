@extends('layouts.dashboard')

@section('title','Detail Hasil Quiz')

@section('content')

<!-- HEADER -->
<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <div class="kelas-title">
            Detail Hasil Jawaban Quiz - {{ $attempt->user->name }}
        </div>

        <div class="kelas-header-actions">
            @if($attempt->status === 'finished')
                <span class="result-status-badge status-finished">FINISHED</span>
            @elseif($attempt->status === 'pending_review')
                <span class="result-status-badge status-pending">PENDING REVIEW</span>
            @else
                <span class="result-status-badge status-other">{{ strtoupper($attempt->status) }}</span>
            @endif
            <a href="{{ route('dosen.quiz.results', $quiz->id) }}" class="btn btn-secondary btn-kembali"> <i class="fas fa-arrow-left"></i> Kembali </a>
        </div>
    </div>

    <!-- SCROLLABLE QUESTION LIST -->
    <div class="questions-scroll">

        @foreach($answers as $answer)

        <div class="question-card">

            <div class="question-text">
                {{ $loop->iteration }}.
                {{ $answer->question->question_text }}
            </div>

            <!-- JAWABAN MAHASISWA -->
            <div class="answer-box">
                <strong>Jawaban Mahasiswa:</strong><br>

                @if($answer->question->type === 'essay')
                    {{ $answer->essay_answer ?? '-' }}
                @else
                    @php
                        $selected = $answer->question->options
                            ->where('id', $answer->selected_option_id)
                            ->first();
                    @endphp
                    {{ $selected->option_text ?? '-' }}
                @endif
            </div>

            <!-- NON ESSAY -->
            @if($answer->question->type !== 'essay')

                <div class="answer-box">
                    <strong>Jawaban Benar:</strong><br>
                    @php
                        $correct = $answer->question->options
                            ->where('is_correct', true)
                            ->first();
                    @endphp
                    {{ $correct->option_text ?? '-' }}
                </div>

                <div>
                    Status:
                    @if($answer->is_correct)
                        <span class="correct-text">Benar</span>
                    @else
                        <span class="wrong-text">Salah</span>
                    @endif
                </div>

            @endif

            <!-- ESSAY GRADING -->
            @if($answer->question->type === 'essay')


                <form action="{{ route('dosen.quiz.review', [$quiz->id, $answer->id]) }}"
                      method="POST">
                    @csrf

                    <div style="margin-bottom:10px;">
                        <label>Skor (Max {{ $answer->question->score }})</label>
                        <input type="number"
                               name="manual_score"
                               min="0"
                               max="{{ $answer->question->score }}"
                               value="{{ $answer->manual_score ?? 0 }}"
                               required
                               class="form-control"
                               style="max-width:120px;">
                    </div>

                    <div style="margin-bottom:10px;">
                        <label>Feedback Dosen</label>
                        <textarea name="feedback"
                                  rows="3"
                                  class="form-control">{{ $answer->feedback }}</textarea>
                    </div>

                    <button class="btn btn-primary btn-sm">
                        Simpan Penilaian
                    </button>
                </form>

                @if($answer->reviewed)
                    <div class="correct-text" style="margin-top:8px;">
                        ✔ Sudah Dinilai
                    </div>
                @endif

            @endif

        </div>

        @endforeach

    </div>

    <!-- TOTAL SCORE -->
    <div class="total-score-box">
        Total Nilai: {{ $attempt->score ?? 0 }}
    </div>

</div>

@endsection