@extends('layouts.dashboard')
@section('title', 'Kerjakan Quiz')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="quiz-container">

    <div class="quiz-header">
        <div class="quiz-title">
            {{ $quiz->title }}
        </div>

        <div id="quizTimer"
            class="quiz-timer-box"
            data-end="{{ $personalEnd->timestamp }}">
            Memuat waktu...
        </div>
    </div>

    <form method="POST"
          action="{{ route('mahasiswa.quiz.submit', $quiz->id) }}"
          id="quizForm">
        @csrf
        <input type="hidden" name="auto_submit" id="autoSubmitFlag" value="0">

        @foreach($questions as $question)

            <div class="qz-question-card">

                <div class="qz-question-text">
                    {{ $loop->iteration }}. {{ $question->question_text }}
                </div>

                @if($question->question_image)
                    <img src="{{ asset('storage/'.$question->question_image) }}"
                         style="max-width:100%; margin-bottom:15px; border-radius:8px;">
                @endif

                @if($question->type !== 'essay')

                    @foreach($question->options as $option)

                        <div class="qz-option-item">
                            
                            <label>
                                <input type="radio"
                                       name="question_{{ $question->id }}"
                                       value="{{ $option->id }}">
                                <span>{{ $option->option_text }}</span>
                            </label>

                            @if($option->option_image)
                                <img src="{{ asset('storage/'.$option->option_image) }}"
                                     style="max-width:200px; margin-left:30px; margin-top:5px;">
                            @endif
                        </div>

                    @endforeach

                @else

                    <textarea name="question_{{ $question->id }}"
                              class="form-control"
                              rows="4"></textarea>

                @endif

            </div>

        @endforeach

        <div class="quiz-submit-wrapper">
            <button type="submit"
                    id="submitQuizBtn"
                    class="btn btn-primary">
                Submit Quiz
            </button>
        </div>

    </form>

</div>

<style>
/* ===== FONT ===== */
.quiz-container,
.quiz-container * {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

/* ===== LAYOUT ===== */
.quiz-container {
    max-width: 820px;
    margin: 40px auto;
    padding: 0 16px 60px;
}

/* ===== HEADER ===== */
.quiz-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    position: sticky;
    top: 0;
    z-index: 50;
    background: rgba(245, 246, 250, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 14px 0 12px;
    border-bottom: 1px solid #eaecf0;
}

.quiz-title {
    font-size: 21px;
    font-weight: 800;
    color: #1a1a2e;
    letter-spacing: -0.3px;
}

/* ===== TIMER ===== */
.quiz-timer-box {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 2px solid #ff7a00;
    padding: 8px 18px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 14px;
    color: #ff7a00;
    box-shadow: 0 2px 10px rgba(255,122,0,0.12);
    transition: all 0.3s ease;
}

/* ===== QUESTION CARD ===== */
.qz-question-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 26px 28px;
    margin-bottom: 20px;
    border: 1.5px solid #eaecf0;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    transition: box-shadow 0.25s ease, border-color 0.25s ease;
    position: relative;
    overflow: hidden;

    /* Force column layout — override any flex/grid from parent theme */
    display: block !important;
}

/* Orange left accent line */
.qz-question-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #ff7a00, #ffb347);
    border-radius: 4px 0 0 4px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.qz-question-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.07);
    border-color: rgba(255,122,0,0.2);
}

.qz-question-card:hover::before {
    opacity: 1;
}

/* ===== QUESTION TEXT ===== */
.qz-question-text {
    font-weight: 700;
    font-size: 15.5px;
    color: #1a1a2e;
    line-height: 1.65;
    margin-bottom: 18px;
    width: 100% !important;
    display: block !important;
}

/* ===== OPTIONS WRAPPER ===== */
.qz-question-card > .qz-option-item,
.qz-question-card > form > .qz-option-item {
    width: 100% !important;
    float: none !important;
}

/* ===== OPTIONS ===== */
.qz-option-item {
    margin-bottom: 10px;
}

.qz-option-item label {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 1.5px solid #e8eaed;
    background: #fafafa;
    font-size: 14.5px;
    font-weight: 500;
    color: #374151;
    user-select: none;
}

.qz-option-item label:hover {
    background: #fff8f0;
    border-color: #ffb347;
    color: #1a1a2e;
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(255,122,0,0.08);
}

.qz-option-item input[type="radio"] {
    margin-right: 12px;
    accent-color: #ff7a00;
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    cursor: pointer;
}

/* Selected state — applied via JS */
.qz-option-item.selected label {
    border-color: #ff7a00;
    background: linear-gradient(135deg, #fff4e6, #fff8f0);
    color: #cc5f00;
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(255,122,0,0.12);
}

/* ===== TEXTAREA ===== */
textarea.form-control {
    border-radius: 10px;
    border: 1.5px solid #e8eaed;
    background: #fafafa;
    font-family: inherit;
    font-size: 14.5px;
    color: #374151;
    line-height: 1.65;
    padding: 12px 14px;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    resize: vertical;
}

textarea.form-control:focus {
    border-color: #ff7a00;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(255,122,0,0.1);
    outline: none;
}

textarea.form-control::placeholder {
    color: #c4cad4;
}

/* ===== SUBMIT BUTTON WRAPPER ===== */
.quiz-submit-wrapper {
    text-align: right;
    margin-top: 30px;
    padding: 22px 24px;
    background: #fff;
    border-radius: 16px;
    border: 1.5px solid #eaecf0;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
}

/* ===== SUBMIT BUTTON ===== */
#submitQuizBtn {
    padding: 12px 32px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 15px;
    font-family: inherit;
    background: linear-gradient(135deg, #ff7a00, #ff9a3c) !important;
    border: none !important;
    color: #fff !important;
    box-shadow: 0 4px 16px rgba(255,122,0,0.3);
    transition: all 0.25s ease;
    letter-spacing: 0.2px;
}

#submitQuizBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(255,122,0,0.38) !important;
    background: linear-gradient(135deg, #e86e00, #ff8c2a) !important;
}

#submitQuizBtn:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(255,122,0,0.25) !important;
}


/* ===== FORCE OPTIONS BELOW QUESTION (override Bootstrap/theme flex) ===== */
.qz-question-card > * {
    float: none !important;
    width: 100% !important;
    max-width: 100% !important;
    flex: none !important;
}
/* ===== CARD ENTRANCE ANIMATION ===== */
@keyframes cardFadeIn {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}

.qz-question-card {
    animation: cardFadeIn 0.4s ease both;
}

.qz-question-card:nth-child(1) { animation-delay: 0.05s; }
.qz-question-card:nth-child(2) { animation-delay: 0.10s; }
.qz-question-card:nth-child(3) { animation-delay: 0.15s; }
.qz-question-card:nth-child(4) { animation-delay: 0.20s; }
.qz-question-card:nth-child(5) { animation-delay: 0.25s; }
.qz-question-card:nth-child(n+6) { animation-delay: 0.30s; }

/* ===== RESPONSIVE ===== */
@media (max-width: 600px) {
    .qz-question-card { padding: 18px 16px; }
    .quiz-title { font-size: 17px; }
    #submitQuizBtn { width: 100%; }
    .quiz-submit-wrapper { text-align: center; }
}
</style>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const timerElement = document.getElementById("quizTimer");
    const form = document.getElementById("quizForm");
    const autoFlag = document.getElementById("autoSubmitFlag");

    if(!timerElement || !form) return;

    const endTimestamp = parseInt(timerElement.dataset.end);
    const endTime = endTimestamp * 1000;

    function updateCountdown() {

        const now = Date.now();
        const distance = endTime - now;

        if (distance <= 0) {

            timerElement.innerHTML = "Waktu Habis";
            timerElement.style.background = "#ffe5e5";
            timerElement.style.color = "#d90429";
            timerElement.style.borderColor = "#ff4d4f";

            // tandai autosubmit
            autoFlag.value = 1;

            // disable validation browser
            form.noValidate = true;

            // submit SEKALI SAJA
            clearInterval(timerInterval);

            form.submit();
            return;
        }

        const hours   = Math.floor(distance / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        timerElement.innerHTML =
            hours + "j " + minutes + "m " + seconds + "s";

        if (distance <= 5 * 60 * 1000) {
            timerElement.style.background = "#fff3cd";
            timerElement.style.color = "#856404";
        }

        if (distance <= 60 * 1000) {
            timerElement.style.background = "#ffe5e5";
            timerElement.style.color = "#d90429";
        }
    }

    updateCountdown();
    const timerInterval =
        setInterval(updateCountdown, 1000);
});
</script>
@endsection