@extends('layouts.dashboard')

@section('title', 'Kelola Soal')
@section('page-title', 'Kelola Soal')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <div class="kelas-title">
            {{ $quiz->title }}
        </div>
        <div class="kelas-header-actions">
            <a href="{{ route('dosen.section.quiz', $quiz->section_id) }}"
               class="btn btn-secondary btn-kembali">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
    <button type="button"
            class="btn btn-primary"
            onclick="openCreateQuestionModal()">
        <i class="fas fa-plus"></i> Buat Soal
    </button>
    @if(!$quiz->is_published)
        <form action="{{ route('dosen.quiz.publish', $quiz->id) }}"
            method="POST"
            style="margin: 0;">
            @csrf
            @method('PATCH')
            <button type="submit"
                    class="btn btn-success"
                    onclick="return confirm('Publish quiz ini? Setelah publish mahasiswa bisa mengerjakan.')">
                <i class="fas fa-check-circle"></i> Publish Quiz
            </button>
        </form>
    @else
        <div class="alert alert-success" style="margin: 0;">
            Quiz sudah dipublish
        </div>
    @endif
</div>
    {{-- LIST SOAL --}}
    <div class="qz-list-wrapper">

        @foreach($questions as $index => $question)

            <div class="qz-question-card">

                <div class="qz-question-number">
                    {{ $index + 1 }}
                </div>

                <div class="qz-question-content">

                    <div class="qz-question-header">
                        <div class="qz-question-text">
                            {{ $question->question_text }}
                        </div>

                        <div class="qz-type-badge">
                            {{ strtoupper(str_replace('_', ' ', $question->type)) }}
                        </div>
                    </div>

                    {{-- GAMBAR SOAL --}}
                    @if($question->question_image)
                        <div style="margin-top:10px;">
                            <img src="{{ asset('storage/' . $question->question_image) }}"
                                 style="max-width:250px; border-radius:10px;">
                        </div>
                    @endif

                    {{-- OPSI --}}
                    @if($question->type !== 'essay')
                        <div class="qz-options-box">
                            @foreach($question->options as $option)
                                <div class="qz-option-item">

                                    @if($option->option_image)
                                        <div style="margin-bottom:5px;">
                                            <img src="{{ asset('storage/' . $option->option_image) }}"
                                                 style="max-width:120px; border-radius:8px;">
                                        </div>
                                    @endif

                                    @if($option->option_text)
                                        <div>
                                            {{ $option->option_text }}
                                            @if($option->is_correct)
                                                <span class="qz-option-correct">(Benar)</span>
                                            @endif
                                        </div>
                                    @endif

                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="qz-question-footer">
                        <div class="qz-question-meta">
                            Bobot: {{ $question->score }}
                        </div>

                        <div class="qz-question-actions" style="display:flex; gap:8px;">
                            {{-- EDIT BUTTON --}}
                            <button type="button" 
                                    class="btn btn-warning btn-sm btn-edit-trigger" 
                                    data-id="{{ $question->id }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            {{-- DELETE BUTTON --}}
                            <form action="{{ route('dosen.quiz.question.destroy', $question->id) }}" 
                                method="POST" 
                                onsubmit="return confirm('Hapus soal?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        @endforeach

    </div>
</div>

<style>
    .modal-medium {
    width: 100%;
    max-width: 650px;
    background: white;
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    max-height: 90vh;
}

.modal-body-scroll {
    overflow-y: auto;
    padding: 20px 25px;
}
</style>

{{-- ================= MODAL EDIT SOAL ================= --}}
<div id="editQuestionModal" class="modal-overlay">
    <div class="modal-box modal-medium">

        <div class="modal-header">
            <h3>Edit Soal</h3>
            <button type="button"
                    class="modal-close"
                    onclick="closeEditQuestionModal()">
                &times;
            </button>
        </div>

        <div class="modal-body-scroll">

            <form id="editQuestionForm"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <input type="hidden" name="type" id="edit_type">

                <div class="form-group">
                    <label>Pertanyaan</label>
                    <textarea name="question_text"
                              id="edit_question_text"
                              class="qz-input"
                              required></textarea>
                </div>

                <div class="form-group">
                    <label>Gambar Soal (Opsional)</label>
                    <input type="file"
                           name="question_image"
                           class="qz-input">
                </div>

                <div class="form-group">
                    <label>Bobot Nilai</label>
                    <input type="number"
                           name="score"
                           id="edit_score"
                           class="qz-input"
                           required>
                </div>

                <div id="editOptionsContainer"></div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            onclick="closeEditQuestionModal()">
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
</div>

{{-- ================= MODAL CREATE SOAL ================= --}}
<div id="createQuestionModal" class="modal-overlay">

    <div class="modal-box modal-medium">

        <div class="modal-header">
            <h3>Tambah Soal</h3>
            <button type="button"
                    class="modal-close"
                    onclick="closeCreateQuestionModal()">
                &times;
            </button>
        </div>

        <div class="modal-body-scroll">

            <form action="{{ route('dosen.quiz.questions.store', $quiz->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="createQuestionForm">
                @csrf

                <div class="form-group">
                    <label>Pertanyaan</label>
                    <textarea name="question_text"
                              class="qz-input"
                              required></textarea>
                </div>

                <div class="form-group">
                    <label>Gambar Soal (Opsional)</label>
                    <input type="file"
                           name="question_image"
                           class="qz-input">
                </div>

                <div class="form-group">
                    <label>Tipe Soal</label>
                    <select name="type"
                            id="createQuestionType"
                            class="qz-select"
                            required>
                        <option value="multiple_choice">Pilihan Ganda</option>
                        <option value="true_false">Benar / Salah</option>
                        <option value="essay">Essay</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Bobot Nilai</label>
                    <input type="number"
                           name="score"
                           value="1"
                           class="qz-input"
                           required>
                </div>

                <div id="createOptionsContainer"></div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            onclick="closeCreateQuestionModal()">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-warning">
                        Tambah Soal
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@php
$questionData = $questions->map(function($q){
    return [
        'id' => $q->id,
        'question_text' => $q->question_text,
        'type' => $q->type,
        'score' => $q->score,
        'options' => $q->options->map(function($o){
            return [
                'text' => $o->option_text,
                'is_correct' => $o->is_correct
            ];
        })
    ];
});
@endphp

<div id="question-data"
     data-questions="{{ json_encode($questionData) }}">
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ============================================================
       CONFIG ELEMENT
    ============================================================ */
    const questionDataElement   = document.getElementById('question-data');
    const editModal             = document.getElementById('editQuestionModal');
    const createModal           = document.getElementById('createQuestionModal');
    const editOptionsContainer  = document.getElementById('editOptionsContainer');
    const createOptionsContainer= document.getElementById('createOptionsContainer');
    const createType            = document.getElementById('createQuestionType');

    const questionsData = questionDataElement
        ? JSON.parse(questionDataElement.dataset.questions)
        : [];

    /* ============================================================
       UNIVERSAL MODAL CLOSE SYSTEM (NO DUPLICATE)
    ============================================================ */

    function closeModal(modal) {
        if (modal) modal.style.display = 'none';
    }

    function openModal(modal) {
        if (modal) modal.style.display = 'flex';
    }

    // Klik overlay = close
    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal(modal);
            }
        });
    });

    /* ============================================================
       EDIT MODAL
    ============================================================ */

    document.querySelectorAll('.btn-edit-trigger').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = parseInt(this.dataset.id);
            openEditQuestionModal(id);
        });
    });

    window.openEditQuestionModal = function(id) {

        const question = questionsData.find(q => q.id === id);
        if (!question) return;

        document.getElementById('edit_question_text').value = question.question_text;
        document.getElementById('edit_score').value = question.score;
        document.getElementById('edit_type').value = question.type;

        const baseUrl = "{{ url('dosen/quiz/question') }}";
        document.getElementById('editQuestionForm').action = `${baseUrl}/${id}`;

        renderEditOptions(question);

        openModal(editModal);
    }

    window.closeEditQuestionModal = function() {
        closeModal(editModal);
    }

    function renderEditOptions(question) {

        editOptionsContainer.innerHTML = '';
        if (question.type === 'essay') return;

        question.options.forEach((opt, index) => {
            addEditOption(opt.text ?? '', opt.is_correct, index, question.type);
        });

        if (question.type === 'multiple_choice') {
            editOptionsContainer.insertAdjacentHTML('beforeend',
                `<button type="button" class="btn btn-success mt-2"
                    onclick="addEditOption('', false, null, 'multiple_choice')">
                    <i class="fas fa-plus"></i> Tambah Opsi
                </button>`
            );
        }
    }

    window.addEditOption = function(value='', checked=false, index=null, type='multiple_choice') {

        const optionIndex = index ?? editOptionsContainer.querySelectorAll('.qz-option-row').length;

        let html = '';

        if (type === 'true_false') {
            html = `
                <div class="qz-option-row" style="margin-bottom:10px; display:flex; gap:10px;">
                    <input type="text" name="options[]" value="${value}" class="qz-input" style="flex:1;" readonly>
                    <input type="radio" name="correct_option" value="${optionIndex}" ${checked?'checked':''}>
                </div>`;
        } else {
            html = `
                <div class="qz-option-row" style="margin-bottom:10px; display:flex; gap:10px;">
                    <input type="text" name="options[]" value="${value}" class="qz-input" style="flex:1;">
                    <input type="radio" name="correct_option" value="${optionIndex}" ${checked?'checked':''}>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="removeEditOption(this)">
                        <i class="fas fa-times"></i>
                    </button>
                </div>`;
        }

        const btn = editOptionsContainer.querySelector('.btn-success');
        btn
            ? btn.insertAdjacentHTML('beforebegin', html)
            : editOptionsContainer.insertAdjacentHTML('beforeend', html);
    }

    window.removeEditOption = function(btn) {

        const rows = editOptionsContainer.querySelectorAll('.qz-option-row');
        if (rows.length <= 2) return alert('Minimal harus ada 2 opsi');

        btn.closest('.qz-option-row').remove();

        editOptionsContainer.querySelectorAll('input[type="radio"]')
            .forEach((r,i)=> r.value=i);
    }


    /* ============================================================
       CREATE MODAL
    ============================================================ */

    window.openCreateQuestionModal = function() {
        renderCreateOptions(createType.value);
        openModal(createModal);
    }

    window.closeCreateQuestionModal = function() {
        closeModal(createModal);
    }

    function renderCreateOptions(type) {

        createOptionsContainer.innerHTML = '';

        if (type === 'multiple_choice') {
            createMultipleChoiceOptions(4);
        }
        else if (type === 'true_false') {
            createOptionsContainer.innerHTML = `
                <div class="qz-option-row" style="display:flex; gap:10px;">
                    <input type="text" name="options[]" value="Benar" readonly class="qz-input" style="flex:1;">
                    <input type="radio" name="correct_option" value="0" checked>
                </div>
                <div class="qz-option-row" style="display:flex; gap:10px;">
                    <input type="text" name="options[]" value="Salah" readonly class="qz-input" style="flex:1;">
                    <input type="radio" name="correct_option" value="1">
                </div>`;
        }
    }

    function createMultipleChoiceOptions(count) {

        for (let i=0; i<count; i++) {
            createOptionsContainer.insertAdjacentHTML(
                'beforeend',
                generateCreateOptionHTML(i, i===0)
            );
        }

        createOptionsContainer.insertAdjacentHTML(
            'beforeend',
            `<button type="button" class="btn btn-success mt-2"
                onclick="addCreateOption()">
                <i class="fas fa-plus"></i> Tambah Opsi
            </button>`
        );
    }

    function generateCreateOptionHTML(index, checked=false) {
        return `
            <div class="qz-option-row" style="margin-bottom:10px; display:flex; gap:10px;">
                <input type="text" name="options[]" placeholder="Opsi ${index+1}" class="qz-input" style="flex:1;">
                <input type="radio" name="correct_option" value="${index}" ${checked?'checked':''}>
                <button type="button" class="btn btn-danger btn-sm"
                    onclick="removeCreateOption(this)">
                    Hapus
                </button>
            </div>`;
    }

    window.addCreateOption = function() {

        const count = createOptionsContainer.querySelectorAll('.qz-option-row').length;
        const btn   = createOptionsContainer.querySelector('.btn-success');

        btn.insertAdjacentHTML(
            'beforebegin',
            generateCreateOptionHTML(count)
        );
    }

    window.removeCreateOption = function(btn) {

        const rows = createOptionsContainer.querySelectorAll('.qz-option-row');
        if (rows.length <= 2) return alert('Minimal 2 opsi');

        btn.closest('.qz-option-row').remove();
    }

    createType.addEventListener('change', function(){
        renderCreateOptions(this.value);
    });

});
</script>

@endsection