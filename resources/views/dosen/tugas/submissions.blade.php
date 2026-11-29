@extends('layouts.dashboard')

@section('title', 'Kantong Tugas')

@section('content')

<div class="kelas-detail-header mb-4">
    <div class="kelas-header-top d-flex justify-content-between align-items-center">
        
        <h1 class="kelas-title mb-0">Kantong Tugas - {{ $tugas->judul }}</h1>

        <div class="header-actions d-flex gap-2">
            <a href="{{ route('dosen.tugas.downloadAll', $tugas->id) }}" 
               class="btn btn-primary" style="background-color: #fd7e14; border: none;"> 
               <i class="fas fa-file-archive"></i>
                Download Semua (.rar)
            </a>

            <a href="{{ route('dosen.tugas.show', $tugas->id) }}"
               class="btn btn-secondary text-dark" style="background-color: #e2e8f0; border: none;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

    </div>
</div>

<div class="card">
    <div class="kelas-section">

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>No BP</th>
                    <th>Status</th>
                    <th>Waktu Upload</th>
                    <th>File</th>
                    <th>Nilai</th>
                    <th width="1"style="text-align: center;">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @foreach($mahasiswaKelas as $mhs)

                @php
                    $submission = $pengumpulanMap[$mhs->id] ?? null;
                @endphp

                <tr>
                    <td>{{ $mhs->name }}</td>
                    <td>{{ $mhs->username }}</td>

                    <td>
                        @if($submission)
                            <span class="badge badge-success">
                                Sudah Kumpul
                            </span>
                        @else
                            <span class="badge badge-danger">
                                Belum Kumpul
                            </span>
                        @endif
                    </td>

                    <td>
                        {{ $submission->submitted_at ?? '-' }}
                    </td>

                    <td>
                        @if($submission)

                        <div style="display:flex; gap:6px;">

                            {{-- PREVIEW --}}
                            <button type="button"
                                class="btn btn-sm btn-preview preview-btn"
                                data-url="{{ route('dosen.pengumpulan.preview', $submission->id) }}"
                                title="Lihat Pratinjau Tugas">
                                <i class="fas fa-eye"></i>
                            </button>

                            {{-- DOWNLOAD --}}
                            <a href="{{ route('dosen.pengumpulan.download', $submission->id) }}"
                                class="btn btn-sm btn-success"
                                title="Download Tugas">
                                
                                <i class="fas fa-download"></i>
                            </a>

                        </div>

                        @else
                        -
                        @endif
                        </td>

                    <td>
                        {{ $submission->nilai ?? '-' }}
                    </td>

                    <td>
                    @if($submission)

                        <div style="display:flex; gap:6px; align-items:center;">

                            {{-- FORM NILAI --}}
                            <form method="POST"
                                action="{{ route('dosen.tugas.nilai', $submission->id) }}"
                                style="display:flex; gap:6px;">
                                @csrf

                                <input type="number"
                                    name="nilai"
                                    max="{{ $tugas->max_nilai }}"
                                    class="form-control"
                                    style="width:80px;">

                                <button type="submit" class="btn btn-primary btn-sm">
                                    Simpan
                                </button>
                            </form>

                            {{-- TOMBOL KOMENTAR --}}
                           <button type="button"
                                    class="btn btn-warning btn-sm comment-btn"
                                    data-id="{{ $submission->id }}">

                                <i class="fas fa-comments"></i>

                                @if($submission->comments
                                    ->where('is_read', 0)
                                    ->where('user_id', '!=', auth()->id())
                                    ->count() > 0)

                                    <span class="comment-badge"></span>

                                @endif

                            </button>

                        </div>

                    @endif
                    </td>

                </tr>

            @endforeach

            </tbody>
        </table>
        
        

    </div>
</div>
        @php
            $submissionData = collect($pengumpulanMap)->map(function($submission){

                if(!$submission) return null;

                return [
                    'id' => $submission->id,
                    'comments' => $submission->comments->sortBy('created_at')->map(function($c){
                        return [
                            'user' => $c->user->name,
                            'user_id' => $c->user_id,
                            'text' => $c->comment,
                            'time' => $c->created_at->format('d M Y H:i'),
                            'is_read' => $c->is_read
                        ];
                    })->values(),
                    'unread_count' => $submission->comments
                        ->where('is_read', 0)
                        ->where('user_id', '!=', auth()->id())
                        ->count()
                ];
            })->filter()->values();
        @endphp

        <div id="submission-data"
            data-submissions='@json($submissionData)'>
        </div>

{{-- ================= MODAL KOMENTAR ================= --}}
        <div id="commentModal" class="modal-overlay" style="display:none;">
            <div class="modal-box modal-medium">

                <div class="modal-header">
                    <h4>Diskusi Tugas</h4>
                    <button class="modal-close"
                            onclick="closeCommentModal()">
                        &times;
                    </button>
                </div>

                <div class="modal-body-scroll">

                    <div id="commentList" style="margin-bottom: 20px;"></div>

                    <form id="commentForm" method="POST">
                        @csrf
                        <textarea name="comment"
                                id="commentInput"
                                class="form-control"
                                placeholder="Tulis komentar..."
                                required></textarea>

                        <button type="submit"
                                class="btn btn-primary btn-sm"
                                style="margin-top:8px;">
                            Kirim
                        </button>
                    </form>

                </div>

            </div>
        </div>
<div id="app-data"
     data-user-id="{{ auth()->id() }}"
     data-mark-read-url="{{ url('/dosen/submission') }}">
</div>  

<!-- MODAL PREVIEW -->
<div id="previewModal" class="modal-overlay" style="display:none;">
    <div class="modal-box" style="width:90%; height:90%;">

        <div class="modal-header">
            <h4>Preview File Tugas</h4>
            <button onclick="closePreview()" class="modal-close">
                &times;
            </button>
        </div>

        <iframe id="previewFrame"
            style="width:100%; height:80vh; border:none;">
        </iframe>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){

    const modal = document.getElementById('commentModal');
    const commentList = document.getElementById('commentList');
    const commentForm = document.getElementById('commentForm');
    const dataElement = document.getElementById('submission-data');

    if(!dataElement) return;

    const submissionData = JSON.parse(
        dataElement.dataset.submissions
    );

    // Ambil user login (WAJIB ADA DI ATAS SCRIPT)
    const appData = document.getElementById('app-data').dataset;

    const CURRENT_USER_ID = appData.userId;

    document.querySelectorAll('.comment-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const id = this.getAttribute('data-id');
            openCommentModal(id);
        });
    });

    function openCommentModal(id){

        const submission = submissionData.find(s => s.id == id);
        if(!submission) return;

        commentList.innerHTML = '';

        if(submission.comments.length === 0){
            commentList.innerHTML =
                '<p style="color:#888;text-align:center;padding:15px;">Belum ada komentar</p>';
        }
        else{

            submission.comments.forEach(c => {

                const isMe = c.user_id == CURRENT_USER_ID;

                commentList.innerHTML += `
                    <div class="modal-comment-item ${isMe ? 'me' : 'other'}">
                        <div class="modal-comment-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div class="modal-comment-content">
                            <div class="modal-comment-header">
                                <strong>${c.user}</strong>
                                <span style="margin-left:8px;font-size:0.85em;color:#6c757d;">
                                    ${c.time}
                                </span>
                            </div>
                            <div class="modal-comment-text" style="margin-top:4px;">
                                ${c.text}
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        /* ================= SET ROUTE POST ================= */
        commentForm.action = "{{ url('dosen/submission') }}/" + id + "/comment";

        modal.style.display = 'flex';

        setTimeout(() => {
            commentList.scrollTop = commentList.scrollHeight;
        }, 100);

        fetch(`/dosen/submission/${id}/mark-read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });

        /* ================= HAPUS BADGE ================= */
        const btn = document.querySelector(`.comment-btn[data-id="${id}"]`);
        if(btn){
            const badge = btn.querySelector('.comment-badge');
            if(badge){
                badge.remove();
            }
        }
    }

    commentForm.addEventListener('submit', function(e){
        e.preventDefault();

        const formData = new FormData(commentForm);
        const actionUrl = commentForm.action;

        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(res => res.text())
        .then(() => {

            const text = document.getElementById('commentInput').value;

            commentList.innerHTML += `
                <div class="modal-comment-item me">
                    <div class="modal-comment-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="modal-comment-content">
                        <div class="modal-comment-header">
                            <strong>Anda</strong>
                            <span class="comment-time">Baru saja</span>
                        </div>
                        <div class="modal-comment-text">
                            ${text}
                        </div>
                    </div>
                </div>
            `;

            commentInput.value = '';

            commentList.scrollTop = commentList.scrollHeight;
        });
    });

    const commentInput = document.getElementById('commentInput');

    if (commentInput) {
        commentInput.addEventListener('keydown', function (e) {

            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault(); 

                if (commentInput.value.trim() !== '') {
                    commentForm.dispatchEvent(new Event('submit'));
                }
            }

        });
    }

    window.closeCommentModal = function(){
        modal.style.display = 'none';
    }

    modal.addEventListener('click', function(e){
        if(e.target === modal){
            closeCommentModal();
        }
    });

    document.querySelectorAll('.tugas-comment-list').forEach(function(list){
        list.scrollTop = list.scrollHeight;
    });

    /* ================= PREVIEW FILE ================= */

    const previewModal = document.getElementById('previewModal');
    const previewFrame = document.getElementById('previewFrame');

    document.querySelectorAll('.preview-btn').forEach(btn => {

        btn.addEventListener('click', function(){

            const url = this.dataset.url;

            previewFrame.src = url;
            previewModal.style.display = 'flex';
        });

    });

    window.closePreview = function(){
        previewModal.style.display = 'none';
        previewFrame.src = '';
    }

    previewModal.addEventListener('click', function(e){
        if(e.target === previewModal){
            closePreview();
        }
    });
    
    

});
</script>
@endsection