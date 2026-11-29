@extends('layouts.dashboard')

@section('title', 'Detail Pertemuan')

@section('content')

<link rel="stylesheet" href="{{ asset('css/section-detail.css') }}">

<!-- HEADER  -->
<div class="kelas-detail-header">
   <div class="kelas-header-top">

    <h1 class="kelas-title">
        {{ $section->judul }} |
        {{ $section->open_at ? $section->open_at->format('d M Y H:i') : 'Belum diatur' }}
    </h1>

    <div class="kelas-header-actions">

        {{-- TOMBOL ABSENSI --}}
        @php
            $batas = $section->open_at?->copy()->addMinutes(15);
        @endphp

        @if($section->isPresensiOpen() && !$presensi)

            <form method="POST"
                action="{{ route('mahasiswa.presensi.ambil', $section->id) }}"
                style="display:inline-block;">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check-circle"></i>
                    Ambil Absensi
                </button>
            </form>

        @elseif($presensi && $presensi->status === 'H')

            <button class="btn btn-success" disabled>
                <i class="fas fa-check"></i>
                Hadir
            </button>

        @elseif($presensi && $presensi->status === 'A')

            <button class="btn btn-danger" disabled>
                <i class="fas fa-times"></i>
                Alpha
            </button>

        @elseif($batas && now()->gt($batas))

            <button class="btn btn-danger" disabled>
                <i class="fas fa-times"></i>
                Absensi Berakhir
            </button>

        @endif


        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('mahasiswa.kelas.show', $section->kelas_id) }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

    </div>

</div>


    <div class="kelas-meta">
        <span>{{ $section->kelas->mataKuliah->nama }}</span>
        <span class="separator">·</span>
        <span>{{ $section->kelas->nama_kelas }}</span>
        <span class="separator">·</span>
        <span>Dosen: {{ $section->kelas->dosen->name ?? '-' }}</span>
    </div>
</div>

<div class="pertemuan-detail-container">

        <!-- ================= MATERI ================= -->
        <div class="pertemuan-detail-card">
            <div class="pertemuan-detail-header pertemuan-materi">
                <h3 class="pertemuan-detail-title">
                    <i class="fas fa-book-open"></i>
                    Materi Pembelajaran
                </h3>
            </div>

            <div class="pertemuan-detail-body">
                @forelse($section->materi as $materi)
                    <div class="pertemuan-content-item">
                        <div class="pertemuan-item-header">
                            <div class="pertemuan-item-info">
                                <h5 class="pertemuan-item-title">{{ $materi->judul }}</h5>
                                @if($materi->deskripsi)
                                    <p class="pertemuan-item-description">{{ $materi->deskripsi }}</p>
                                @endif
                            </div>

                            <div class="pertemuan-item-actions">
                                @if($materi->file_path)
                                    <a href="{{ route('mahasiswa.materi.download', $materi->id) }}"
                                       class="pertemuan-btn pertemuan-btn-download">
                                        <i class="fas fa-download"></i>
                                        Download
                                    </a>
                                @endif
                
                                @if($materi->link)
                                    <a href="{{ $materi->link }}"
                                       target="_blank"
                                       class="pertemuan-btn pertemuan-btn-link">
                                        <i class="fas fa-external-link-alt"></i>
                                        Buka Link
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="pertemuan-empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>Belum ada materi tersedia untuk pertemuan ini</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- ================= TUGAS ================= -->
        <div class="pertemuan-detail-card">
            <div class="pertemuan-detail-header pertemuan-tugas">
                <h3 class="pertemuan-detail-title">
                    <i class="fas fa-tasks"></i>
                    Tugas Perkuliahan
                </h3>
            </div>

            <div class="pertemuan-detail-body">

                @forelse($section->tugas as $tugas)

                    @php
                        $pengumpulan = $tugas->pengumpulanTugas
                            ->where('mahasiswa_id', auth()->id())
                            ->first();
                    @endphp

                    <div class="pertemuan-tugas-item">
                        <div class="pertemuan-tugas-content">

                            <!-- ================= INFO TUGAS ================= -->
                            <div class="pertemuan-tugas-info">

                                <h5 class="pertemuan-item-title">
                                    {{ $tugas->judul }}
                                </h5>

                                <p class="pertemuan-item-description">
                                    {{ $tugas->deskripsi }}
                                </p>

                                <div class="pertemuan-deadline-info">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>
                                        Deadline:
                                        {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y H:i') }}
                                    </span>
                                </div>

                                <div class="pertemuan-countdown-timer" data-deadline="{{ \Carbon\Carbon::parse($tugas->deadline)->timestamp }}"> <i class="fas fa-clock"></i> <span class="timer-text"></span> 
                                </div>

                                @if($tugas->file_path)
                                    <div class="pertemuan-task-file">
                                        <a href="{{ route('mahasiswa.tugas.download', $tugas->id) }}"
                                        class="pertemuan-btn pertemuan-btn-taskfile">
                                            <i class="fas fa-file-download"></i>
                                            Download File Tugas
                                        </a>
                                    </div>
                                @endif

                            </div>

                            <!-- ================= AREA SUBMISSION ================= -->
                            <div class="pertemuan-tugas-submission">

                                {{-- STATUS --}}
                                @if($pengumpulan)

                                    <div class="pertemuan-status-badge pertemuan-status-submitted">
                                        <i class="fas fa-check-circle"></i>
                                        Sudah Dikumpulkan
                                        <span class="pertemuan-submission-date">
                                            {{ \Carbon\Carbon::parse($pengumpulan->submitted_at)->format('d M Y H:i') }}
                                        </span>
                                    </div>

                                    @if(!is_null($pengumpulan->nilai))
                                        <div class="pertemuan-status-badge pertemuan-status-graded">
                                            <i class="fas fa-star"></i>
                                            Nilai:
                                            {{ $pengumpulan->nilai }}
                                            / {{ $tugas->max_nilai ?? 100 }}
                                        </div>
                                    @endif

                                @endif


                                {{-- FORM UPLOAD --}}
                                @if(!$pengumpulan)

                                    <form method="POST"
                                        action="{{ route('mahasiswa.tugas.kumpul', $tugas->id) }}"
                                        enctype="multipart/form-data"
                                        class="pertemuan-upload-form">
                                        @csrf

                                        <input type="file"
                                            name="file"
                                            required>

                                        <button type="submit"
                                                class="pertemuan-btn pertemuan-btn-upload">
                                            <i class="fas fa-upload"></i>
                                            Upload Tugas
                                        </button>
                                    </form>

                                @endif

                            </div>

                        </div>


                        {{-- ================= KOMENTAR ================= --}}
                        @if($pengumpulan)

                            <div class="tugas-comment-wrapper">

                                <h5 style="margin-bottom:20px;">
                                    <i class="fas fa-comments"></i>
                                    Diskusi & Feedback
                                </h5>

                                {{-- LIST KOMENTAR --}}
                                <div class="tugas-comment-list">

                                    @foreach($pengumpulan->comments as $comment)

                                        <div class="tugas-comment-item">

                                            <div class="tugas-comment-avatar">
                                                <i class="fas fa-user-circle"></i>
                                            </div>

                                            <div class="tugas-comment-content">

                                                <div class="tugas-comment-header">
                                                    <strong>
                                                        {{ $comment->user->name }}
                                                    </strong>

                                                    <span>
                                                        {{ $comment->created_at->format('d M Y H:i') }}
                                                    </span>
                                                </div>

                                                <div class="tugas-comment-text">
                                                    {{ $comment->comment }}
                                                </div>

                                            </div>
                                        </div>

                                    @endforeach

                                </div>

                                {{-- FORM KOMENTAR --}}
                                <form method="POST"
                                    action="{{ route('mahasiswa.submission.comment', $pengumpulan->id) }}"
                                    class="tugas-comment-form">
                                    @csrf

                                    <textarea name="comment"
                                            id="studentCommentInput"
                                            placeholder="Tulis komentar..."
                                            required></textarea>

                                    <button type="submit"
                                        style="cursor:pointer;">
                                        Kirim
                                    </button>
                                </form>

                            </div>

                        @endif

                    </div>

                @empty

                    <div class="pertemuan-empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <p>Belum ada tugas untuk pertemuan ini</p>
                    </div>

                @endforelse

            </div>
        </div>

        <!-- ================= QUIZ ================= -->
        @if($section->quizzes->count())
        <div class="pertemuan-detail-card">

            <div class="pertemuan-detail-header pertemuan-quiz">
                <h3 class="pertemuan-detail-title">
                    <i class="fas fa-clipboard-question"></i>
                    Quiz
                </h3>
            </div>

            <div class="pertemuan-detail-body">

                @foreach($section->quizzes()->latest()->get() as $quiz)
                    @php
                        $now = now();

                        $isStarted = $quiz->start_time && $now->gte($quiz->start_time);
                        $isEnded   = $quiz->end_time && $now->gte($quiz->end_time);
                        $canAccess = $quiz->is_published && $isStarted && !$isEnded;

                        // Cek attempt mahasiswa
                        $attempt = $quiz->attempts()
                            ->where('user_id', auth()->id())
                            ->first();

                        $isFinished = $attempt &&
                        in_array($attempt->status, [
                            'finished',
                            'timeout',
                            'pending_review'
                        ]);
                    @endphp

                    <div class="pertemuan-content-item 
                        {{ !$attempt ? 'quiz-unread' : 'quiz-read' }}">

                        <div class="pertemuan-item-header">

                            <div class="pertemuan-item-info">

                                <h5 class="pertemuan-item-title">
                                    {{ $quiz->title }}
                                </h5>

                                @if($quiz->description)
                                    <p class="pertemuan-item-description">
                                        {{ $quiz->description }}
                                    </p>
                                @endif

                                <div class="pertemuan-deadline-info">
                                    <i class="fas fa-clock"></i>
                                    <span>
                                        Mulai:
                                        {{ optional($quiz->start_time)->format('d M Y H:i') ?? '-' }}
                                    </span>
                                </div>

                                <div class="pertemuan-deadline-info">
                                    <i class="fas fa-hourglass-end"></i>
                                    <span>
                                        Selesai:
                                        {{ optional($quiz->end_time)->format('d M Y H:i') ?? '-' }}
                                    </span>
                                </div>

                                <div class="pertemuan-deadline-info">
                                    <i class="fas fa-stopwatch"></i>
                                    <span>
                                        Durasi: {{ $quiz->duration }} menit
                                    </span>
                                </div>
                                
                                
                                @if($isFinished)
                                <div class="pertemuan-deadline-info">
                                    <i class="fas fa-star"></i>
                                    <span>
                                        Nilai Quiz: {{ $attempt->score }}/100
                                    </span>
                                </div>
                                @endif

                            </div>

                            <div class="pertemuan-item-actions">

                                {{-- SUDAH SELESAI --}}
                                
                                @if(!$quiz->is_published)

                                <button class="pertemuan-btn pertemuan-btn-disabled" disabled>
                                    Quiz Belum Dipublish
                                </button>

                                @elseif($isFinished)

                                <button class="pertemuan-btn pertemuan-btn-disabled" disabled>
                                    Quiz Selesai
                                </button>

                                @elseif($canAccess)

                                <a href="{{ route('mahasiswa.quiz.show',$quiz->id) }}"
                                class="pertemuan-btn pertemuan-btn-link">
                                Kerjakan Quiz
                                </a>

                                @elseif($isEnded)

                                <button class="pertemuan-btn pertemuan-btn-disabled" disabled>
                                    Waktu Quiz Berakhir
                                </button>

                                @else

                                <button class="pertemuan-btn pertemuan-btn-disabled" disabled>
                                    Belum Dimulai
                                </button>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>
        </div>
        @endif

    <!-- ================= PRAKTIKUM ================= -->
        <div class="pertemuan-detail-card">
            <div class="pertemuan-detail-header pertemuan-praktikum">
                <h3 class="pertemuan-detail-title">
                    <i class="fas fa-code"></i>
                    Sesi Praktikum
                </h3>
            </div>

            <div class="pertemuan-detail-body" style="display: flex; flex-direction: column; gap: 14px;">
                @forelse($section->praktikumSessions as $session)
                    @php
                        $liveSub = $session->lab_session_id
                            ? \App\Models\LabSubmission::where('lab_session_id', $session->lab_session_id)
                                ->where('user_id', auth()->id())
                                ->first()
                            : null;

                        $instruksi = $session->description 
                            ?? $session->deskripsi 
                            ?? $session->instructions 
                            ?? ($session->lab_session_id ? \App\Models\LabSession::find($session->lab_session_id)?->instructions : null);
                    @endphp

                    <div style="width: 100%; box-sizing: border-box; padding: 14px 16px; border: 1px solid #e5e7eb; border-radius: 10px; background: #ffffff;">
                        {{-- Baris Atas: Judul + Status + Tombol Aksi --}}
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 200px;">
                                <h5 style="margin: 0; font-size: 16px; font-weight: 700; color: #111827; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span>{{ $session->title }}</span>
                                    @if($session->is_active)
                                        <span style="font-size: 11px; background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 999px; font-weight: 600;">
                                            Aktif
                                        </span>
                                    @else
                                        <span style="font-size: 11px; background: #e5e7eb; color: #374151; padding: 2px 8px; border-radius: 999px; font-weight: 600;">
                                            Selesai
                                        </span>
                                    @endif
                                </h5>

                                @if($instruksi)
                                    <p style="margin: 6px 0 0 0; font-size: 13px; color: #4b5563; line-height: 1.5; white-space: pre-line;">{{ $instruksi }}</p>
                                @endif
                            </div>

                            <div style="display: flex; gap: 8px; flex-wrap: wrap; shrink: 0;">
                                @if($session->lab_session_id && $session->is_active)
                                    <a href="{{ route('mahasiswa.lab.workspace', $session->lab_session_id) }}"
                                       class="pertemuan-btn"
                                       style="background: #ea580c; color: white;">
                                        <i class="fas fa-terminal"></i>
                                        Masuk Ruang Coding
                                    </a>
                                @endif

                                @if($session->colab_url)
                                    <a href="{{ $session->colab_url }}"
                                       target="_blank"
                                       class="pertemuan-btn pertemuan-btn-colab">
                                        <i class="fab fa-google"></i>
                                        Buka Colab
                                    </a>
                                @endif

                                @if($session->meet_url)
                                    <a href="{{ $session->meet_url }}"
                                       target="_blank"
                                       class="pertemuan-btn pertemuan-btn-meet">
                                        <i class="fas fa-video"></i>
                                        Join Meet
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Riwayat Nilai & Catatan Hasil Live Coding --}}
                        @if($liveSub)
                            <div style="width: 100%; box-sizing: border-box; margin-top: 12px; padding: 12px 14px; border-radius: 8px; border: 1px solid #a7f3d0; background-color: #ecfdf5;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span style="font-size: 12px; font-weight: 700; color: #065f46; text-transform: uppercase; letter-spacing: 0.03em;">
                                        <i class="fas fa-chart-bar"></i> Hasil Live Coding Lab
                                    </span>

                                    @if($liveSub->score !== null)
                                        <span style="background: #059669; color: #ffffff; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                                            Nilai: {{ $liveSub->score }} / 100
                                        </span>
                                    @else
                                        <span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600;">
                                            Menunggu Penilaian Dosen
                                        </span>
                                    @endif
                                </div>

                                @if($liveSub->feedback)
                                    <p style="margin: 8px 0 0 0; font-size: 13px; color: #1f2937; line-height: 1.5; word-break: break-word;">
                                        <strong>Catatan Dosen:</strong> {{ $liveSub->feedback }}
                                    </p>
                                @endif

                                @if($liveSub->code)
                                    <details style="margin-top: 8px; font-size: 12px;">
                                        <summary style="cursor: pointer; font-weight: 600; color: #ea580c;">
                                            Lihat Kode Terakhir Anda
                                        </summary>
                                        <pre style="margin-top: 6px; padding: 10px; background: #111827; color: #4ade80; border-radius: 6px; overflow-x: auto; font-size: 12px; max-width: 100%; box-sizing: border-box;">{{ $liveSub->code }}</pre>
                                    </details>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="pertemuan-empty-state">
                        <i class="fas fa-flask"></i>
                        <p>Belum ada sesi praktikum</p>
                    </div>
                @endforelse
            </div>
        </div>
        <!-- ================= VIDEO PEMBELAJARAN ================= -->
            @if($section->videos->count())
            <div class="pertemuan-detail-card">

                <div class="pertemuan-detail-header pertemuan-video">
                    <h3 class="pertemuan-detail-title">
                        <i class="fas fa-video"></i>
                        Video Pembelajaran
                    </h3>
                </div>

                <div class="pertemuan-detail-body">

                    @foreach($section->videos as $video)

                        <div class="pertemuan-video-item">

                            <div class="pertemuan-video-info">
                                <h5 class="pertemuan-item-title">
                                    {{ $video->judul }}
                                </h5>

                                @if($video->deskripsi)
                                    <p class="pertemuan-item-description">
                                        {{ $video->deskripsi }}
                                    </p>
                                @endif
                            </div>

                            <div class="pertemuan-video-player">

                            {{-- ================= YOUTUBE ================= --}}
                            @if($video->link && 
                                (str_contains($video->link, 'youtube.com') || 
                                str_contains($video->link, 'youtu.be')))

                                @php
                                    $youtubeId = null;

                                    if (preg_match('/v=([^&]+)/', $video->link, $match)) {
                                        $youtubeId = $match[1];
                                    }
                                    elseif (preg_match('/youtu\.be\/([^?]+)/', $video->link, $match)) {
                                        $youtubeId = $match[1];
                                    }
                                @endphp

                                @if($youtubeId)
                                    <div class="video-wrapper">
                                        <iframe 
                                            src="https://www.youtube.com/embed/{{ $youtubeId }}"
                                            allowfullscreen>
                                        </iframe>
                                    </div>

                                    <div class="video-action">
                                        <a href="{{ $video->link }}" 
                                        target="_blank"
                                        class="pertemuan-btn pertemuan-btn-link">
                                            <i class="fas fa-external-link-alt"></i>
                                            Buka di YouTube
                                        </a>
                                    </div>
                                @endif
                            @endif


                            {{-- ================= GOOGLE DRIVE ================= --}}
                            @if($video->link && str_contains($video->link, 'drive.google'))

                                @php
                                    // Convert share link ke embed link
                                    if (preg_match('/\/d\/(.*?)\//', $video->link, $match)) {
                                        $driveId = $match[1];
                                        $embedDrive = "https://drive.google.com/file/d/$driveId/preview";
                                    } else {
                                        $embedDrive = $video->link;
                                    }
                                @endphp

                                <div class="video-wrapper">
                                    <iframe 
                                        src="{{ $embedDrive }}"
                                        allow="autoplay">
                                    </iframe>
                                </div>

                            @endif


                            {{-- ================= UPLOAD FILE ================= --}}
                            @if($video->file_path)

                                <div class="video-wrapper">
                                    <video controls>
                                        <source src="{{ asset('storage/'.$video->file_path) }}">
                                    </video>
                                </div>
                            @endif
                        </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ================= FLOATING BUTTON ================= --}}
            <div class="floating-wrapper">

                {{-- GEMINI --}}
                <a href="https://gemini.google.com/"
                target="_blank"
                class="fab-btn fab-gemini"
                title="Buka Gemini">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/8/8f/Google-gemini-icon.svg"
                        alt="Gemini">
                </a>

                {{-- HELPDESK --}}
                    <button type="button"
                            class="fab-btn fab-helpdesk"
                            id="openHelpdesk"
                            title="Helpdesk"
                            style="position:relative;">

                        <i class="fas fa-headset"></i>

                        <span id="helpdeskBadge" class="fab-badge"
                            style="
                                display:none;
                                position:absolute;
                                top:-4px;
                                right:-4px;
                                background:#ef4444;
                                color:white;
                                font-size:11px;
                                padding:3px 6px;
                                border-radius:50px;
                                font-weight:600;">
                        </span>

                    </button>

            </div>

            {{-- ================= HELPDESK POPUP ================= --}}
            <div id="helpdeskBox" class="helpdesk-box">

                <div class="helpdesk-header">
                    <span>Admin Helpdesk</span>
                    <button id="closeHelpdesk">&times;</button>
                </div>

                <div class="helpdesk-body" id="helpdeskMessages">
                    <div class="helpdesk-message admin">
                        👋 Halo! Ada yang bisa kami bantu?
                    </div>
                </div>

                <div class="helpdesk-footer">
                    <input type="text"
                        id="helpdeskInput"
                        placeholder="Tulis pesan...">
                    <button id="sendHelpdesk">Kirim</button>
                </div>

            </div>


</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    
    function updateCountdown() {
        document.querySelectorAll('.pertemuan-countdown-timer').forEach(function(el) {
            const deadline = parseInt(el.dataset.deadline) * 1000;
            const now = new Date().getTime();
            const distance = deadline - now;
            const timerText = el.querySelector('.timer-text');

            if (distance <= 0) {
                timerText.innerHTML = "Deadline sudah lewat";
                el.classList.add('pertemuan-expired');
                el.querySelector('i').classList.remove('fa-clock');
                el.querySelector('i').classList.add('fa-exclamation-triangle');
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

            let timeString = "Sisa waktu: ";
            if (days > 0) timeString += `${days} hari `;
            if (hours > 0 || days > 0) timeString += `${hours} jam `;
            timeString += `${minutes} menit`;

            timerText.innerHTML = timeString;
        });
    }

    // Update countdown setiap menit
    updateCountdown();
    setInterval(updateCountdown, 60000);


    document.querySelectorAll('.tugas-comment-form').forEach(function(form){

        const textarea = form.querySelector('textarea[name="comment"]');

        if (!textarea) return;

        textarea.addEventListener('keydown', function(e){

            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();

                if (textarea.value.trim() !== '') {
                    form.submit();
                }
            }

        });

    });

    /* ================= HELPDESK REAL ================= */

    const helpdeskBox = document.getElementById('helpdeskBox');
    const openHelpdesk = document.getElementById('openHelpdesk');
    const closeHelpdesk = document.getElementById('closeHelpdesk');
    const helpdeskInput = document.getElementById('helpdeskInput');
    const sendHelpdesk = document.getElementById('sendHelpdesk');
    const helpdeskMessages = document.getElementById('helpdeskMessages');

    if (openHelpdesk) {

        openHelpdesk.addEventListener('click', function () {

            helpdeskBox.style.display = 'flex';

            loadMessages();

            fetch('{{ route("mahasiswa.helpdesk.mark.read") }}', {
                method:'POST',
                headers:{
                    'X-CSRF-TOKEN':'{{ csrf_token() }}'
                }
            })
            .then(() => {
                checkUnreadBadge(); 
            });

        });

        closeHelpdesk.addEventListener('click', function () {
            helpdeskBox.style.display = 'none';
        });

        document.addEventListener('click', function (event) {
            if (helpdeskBox.style.display === 'flex') {
                if (!helpdeskBox.contains(event.target) && !openHelpdesk.contains(event.target)) {
                    helpdeskBox.style.display = 'none'; 
                }
            }
        });

        sendHelpdesk.addEventListener('click', function () {
            sendMessage();
        });

        helpdeskInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        
        fetch('/helpdesk/mark-read', { method:'POST',
            headers:{
                'X-CSRF-TOKEN':'{{ csrf_token() }}'
            }
        });

    }

    /* ================= LOAD MESSAGE ================= */

    function loadMessages() {
        fetch('/helpdesk/messages')
            .then(res => res.json())
            .then(data => {
                helpdeskMessages.innerHTML = '';

                if (data.length === 0) {
                    helpdeskMessages.innerHTML = `
                        <div class="helpdesk-message admin">
                            👋 Halo! Ada yang bisa kami bantu?
                        </div>
                    `;
                    return;
                }

                data.forEach(msg => {
                    let timeString = '';
                    if (msg.created_at) {
                        const date = new Date(msg.created_at);
                        const day = String(date.getDate()).padStart(2, '0');
                        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
                        const month = months[date.getMonth()];
                        const year = date.getFullYear();
                        const hours = String(date.getHours()).padStart(2, '0');
                        const minutes = String(date.getMinutes()).padStart(2, '0');
                        
                        timeString = `${day} ${month} ${year}, ${hours}.${minutes}`;
                    }

                    // Tambahkan style flex-direction: column agar waktu turun ke bawah pesan
                    helpdeskMessages.innerHTML += `
                        <div class="helpdesk-message ${msg.sender_type === 'admin' ? 'admin' : 'user'}" 
                             style="display: flex; flex-direction: column;">
                            
                            <div class="msg-text">
                                ${msg.message}
                            </div>
                            
                            <div class="msg-time" style="font-size: 0.75em; margin-top: 4px; opacity: 0.6;">
                                ${timeString}
                            </div>
                            
                        </div>
                    `;
                });

                // Auto-scroll ke pesan terbaru
                helpdeskMessages.scrollTop = helpdeskMessages.scrollHeight;
            });
    }

    /* ================= SEND MESSAGE ================= */

    function sendMessage() {

        const text = helpdeskInput.value.trim();
        if (!text) return;

        fetch('/helpdesk/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: text })
        })
            .then(res => res.json())
            .then(() => {
                helpdeskInput.value = '';
                loadMessages();
            });

    }

    /* ================= CHECK BADGE  ================= */

    function checkUnreadBadge() {

        fetch('{{ route("mahasiswa.helpdesk.unread.count") }}')
            .then(res => res.json())
            .then(data => {

                const badge = document.getElementById('helpdeskBadge');
                if(!badge) return;

                if(data.count > 0){
                    badge.style.display = 'inline-block';
                    badge.innerText = data.count;
                } else {
                    badge.style.display = 'none';
                }

            });
    }

    /* Auto update setiap 2 detik */
    setInterval(checkUnreadBadge, 2000);

    /* Jalankan saat load */
    checkUnreadBadge();
});
</script>

@endsection