@extends('layouts.dashboard')

@section('title', 'Kelola Quiz')
@section('page-title', 'Kelola Quiz')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
            <div class="kelas-title">
                Quiz - {{ $section->judul }}
            </div>
        <a href="{{ route('dosen.section.show', $section) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="kelas-meta">
        <span>{{ $section->kelas->mataKuliah->nama }}</span>
        <span class="separator">·</span>
        <span>{{ $section->kelas->nama_kelas }}</span>
        <span class="separator">·</span>
    </div>
</div>

<div class="card">
    <div class="card-body">

        <div style="margin-bottom:20px;">
            <button type="button"
                    class="btn btn-primary"
                    onclick="openCreateQuizModal()">
                <i class="fas fa-plus"></i> Buat Quiz
            </button>
        </div>

        {{-- LIST QUIZ --}}
        <div class="qz-quiz-wrapper">

        @forelse($quizzes as $quiz)

            <div class="qz-quiz-card">

                <div class="qz-quiz-left">
                    <div class="qz-quiz-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>

                    <div class="qz-quiz-info">
                        <div class="qz-quiz-title">
                            {{ $quiz->title }}
                        </div>

                        @php
                        $now = now();
                        $start = $quiz->start_time;
                        $end = $quiz->end_time;

                        $timeStatus = null;

                        if ($start && $end) {
                            if ($now->lt($start)) {
                                $timeStatus = 'not_started';
                            } elseif ($now->between($start, $end)) {
                                $timeStatus = 'running';
                            } else {
                                $timeStatus = 'expired';
                            }
                        }
                    @endphp

                    <div class="qz-quiz-meta">

                        <span>
                            <i class="fas fa-clock"></i>
                            {{ $quiz->duration }} menit
                        </span>

                        <span class="qz-dot">•</span>

                        {{-- Publish Status --}}
                        @if($quiz->is_published)
                            <span class="qz-status qz-status-published">
                                Published
                            </span>
                        @else
                            <span class="qz-status qz-status-draft">
                                Draft
                            </span>
                        @endif

                        {{-- START TIME --}}
                        @if($start)
                            <span class="qz-dot">•</span>
                            <span>
                                <i class="fas fa-play-circle"></i>
                                {{ $start->format('d M Y H:i') }}
                            </span>
                        @endif

                        {{-- END TIME --}}
                        @if($end)
                            <span class="qz-dot">•</span>
                            <span>
                                <i class="fas fa-stop-circle"></i>
                                {{ $end->format('d M Y H:i') }}
                            </span>
                        @endif

                        {{-- TIME STATUS --}}
                        @if($timeStatus)
                            <span class="qz-dot">•</span>

                            @if($timeStatus === 'not_started')
                                <span class="qz-time-badge qz-time-waiting">
                                    Belum Mulai
                                </span>

                            @elseif($timeStatus === 'running')
                                <span class="qz-time-badge qz-time-running"
                                    data-end="{{ $end->timestamp }}">
                                    Sedang Berlangsung
                                </span>

                            @else
                                <span class="qz-time-badge qz-time-expired">
                                    Waktu Habis
                                </span>
                            @endif
                        @endif

                    </div>
                    </div>
                </div>

                <div class="qz-quiz-actions">

                    <a href="{{ route('dosen.quiz.results', $quiz->id) }}"
                    class="btn btn-success btn-sm">
                        <i class="fas fa-chart-bar"></i>
                    </a>
                
                    <a href="{{ route('dosen.quiz.questions', $quiz->id) }}"
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-list"></i>
                    </a>

                    <button type="button"
                            class="btn btn-warning btn-sm"
                            data-id="{{ $quiz->id }}"
                            onclick="openEditQuizModal(this)">
                        <i class="fas fa-edit"></i>
                    </button>

                    <form action="{{ route('dosen.quiz.destroy', $quiz->id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus quiz ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>

                </div>

            </div>

        @empty
            <div class="dd-empty" style="padding:2rem;">
                Belum ada quiz
            </div>
        @endforelse

        </div>
</div>
</div>

{{-- MODAL CREATE QUIZ --}}
<div id="createQuizModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Buat Quiz Baru</h3>
            <button class="modal-close" onclick="closeCreateQuizModal()">
                &times;
            </button>
        </div>

        <form action="{{ route('dosen.section.quiz.store', $section->id) }}"
              method="POST">
            @csrf

            <div class="form-group">
                <label>Judul Quiz</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi (opsional)</label>
                <textarea name="description"
                          class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Waktu Mulai</label>
                <input type="datetime-local"
                       id="create_start_time"
                       name="start_time"
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Durasi (menit)</label>
                <input type="number"
                       id="create_duration"
                       name="duration"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Waktu Selesai</label>
                <input type="datetime-local"
                       id="create_end_time"
                       name="end_time"
                       class="form-control">
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        onclick="closeCreateQuizModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Buat Quiz
                </button>
            </div>

        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="editQuizModal" class="modal-overlay" style="display: none;" >
    <div class="modal-box">

        <div class="modal-header">
            <h3>Edit Quiz</h3>
            <button class="modal-close" onclick="closeEditQuizModal()">
                &times;
            </button>
        </div>

        <form id="editQuizForm" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul Quiz</label>
                <input type="text" id="edit_title" name="title" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="edit_description" name="description" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Waktu Mulai</label>
                <input type="datetime-local"
                       id="edit_start_time"
                       name="start_time"
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Durasi (menit)</label>
                <input type="number"
                       id="edit_duration"
                       name="duration"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Waktu Selesai</label>
                <input type="datetime-local"
                       id="edit_end_time"
                       name="end_time"
                       class="form-control">
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        onclick="closeEditQuizModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- SCRIPT FINAL CLEAN & SYNC --}}
@php
$quizData = $quizzes->map(function($quiz){
    return [
        'id' => $quiz->id,
        'title' => $quiz->title,
        'description' => $quiz->description,
        'duration' => $quiz->duration,
        'start_time' => optional($quiz->start_time)?->format('Y-m-d\TH:i'),
        'end_time' => optional($quiz->end_time)?->format('Y-m-d\TH:i'),
    ];
});
@endphp

<div id="quiz-data"
     data-quizzes='@json($quizData)'>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    /* =========================
       HELPER: HITUNG END TIME
    ========================== */
    function calculateEndTime(startInput, durationInput, endInput) {

        if (!startInput || !durationInput || !endInput) return;

        const startValue = startInput.value;
        const duration   = parseInt(durationInput.value);

        if (!startValue || !duration) return;

        // Manual parsing supaya tidak kena timezone shift
        const [datePart, timePart] = startValue.split('T');
        const [year, month, day]   = datePart.split('-').map(Number);
        const [hour, minute]       = timePart.split(':').map(Number);

        const startDate = new Date(year, month - 1, day, hour, minute);

        startDate.setMinutes(startDate.getMinutes() + duration);

        const yyyy = startDate.getFullYear();
        const mm   = String(startDate.getMonth() + 1).padStart(2,'0');
        const dd   = String(startDate.getDate()).padStart(2,'0');
        const hh   = String(startDate.getHours()).padStart(2,'0');
        const mi   = String(startDate.getMinutes()).padStart(2,'0');

        endInput.value = `${yyyy}-${mm}-${dd}T${hh}:${mi}`;
    }

    /* =========================
       CREATE FORM AUTO END
    ========================== */
    const createStart = document.getElementById('create_start_time');
    const createDur   = document.getElementById('create_duration');
    const createEnd   = document.getElementById('create_end_time');

    if (createStart && createDur) {
        createStart.addEventListener('change', () =>
            calculateEndTime(createStart, createDur, createEnd)
        );
        createDur.addEventListener('input', () =>
            calculateEndTime(createStart, createDur, createEnd)
        );
    }

    /* =========================
       EDIT MODAL AUTO END
    ========================== */
    const editStart = document.getElementById('edit_start_time');
    const editDur   = document.getElementById('edit_duration');
    const editEnd   = document.getElementById('edit_end_time');

    if (editStart && editDur) {
        editStart.addEventListener('change', () =>
            calculateEndTime(editStart, editDur, editEnd)
        );
        editDur.addEventListener('input', () =>
            calculateEndTime(editStart, editDur, editEnd)
        );
    }

    /* =========================
       DATA QUIZ (NO TIMEZONE SHIFT)
    ========================== */
    const quizDataElement = document.getElementById('quiz-data');
    const quizzes = JSON.parse(quizDataElement.dataset.quizzes);

    // ================= EDIT QUIZ MODAL =================

    window.openEditQuizModal = function(button) {

        const id = parseInt(button.getAttribute('data-id'));
        const quiz = quizzes.find(q => q.id === id);
        if (!quiz) return;

        document.getElementById('editQuizModal').style.display = 'flex';

        document.getElementById('edit_title').value       = quiz.title;
        document.getElementById('edit_description').value = quiz.description ?? '';
        editDur.value   = quiz.duration;
        editStart.value = quiz.start_time ?? '';
        editEnd.value   = quiz.end_time ?? '';

        document.getElementById('editQuizForm').action =
            `/dosen/quiz/${id}`;
    }

    window.closeEditQuizModal = function() {
        document.getElementById('editQuizModal').style.display = 'none';
    }
    // ================= CREATE QUIZ MODAL =================

    window.openCreateQuizModal = function() {
        document.getElementById('createQuizModal').style.display = 'flex';
    }

    window.closeCreateQuizModal = function() {
        document.getElementById('createQuizModal').style.display = 'none';
    }

    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal-overlay')) {
            event.target.style.display = 'none';
        }
    });

    /* =========================
       COUNTDOWN DOSEN CARD
    ========================== */
    function updateQuizCountdown() {

        const elements = document.querySelectorAll('.qz-time-running');

        elements.forEach(function(el) {

            const endTimestamp = parseInt(el.dataset.end) * 1000;
            const now = Date.now();
            const distance = endTimestamp - now;

            if (distance <= 0) {
                el.innerHTML = "Waktu Habis";
                el.classList.remove('qz-time-running');
                el.classList.add('qz-time-expired');
                return;
            }

            const hours   = Math.floor(distance / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

            el.innerHTML = `Sisa ${hours}j ${minutes}m`;
        });
    }

    updateQuizCountdown();
    setInterval(updateQuizCountdown, 60000);

});
</script>

@endsection