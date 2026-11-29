@extends('layouts.dashboard')

@section('title', 'Admin Chat')

@section('content')

<div class="kelas-detail-header">
  <div class="kelas-header-top">
    <h1 class="kelas-title">Helpdesk Chat</h1>
    <a href="{{ route('admin.dashboard') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
  </div>
</div>


<div class="helpdesk-container">
    {{-- SIDEBAR --}}
    <div class="helpdesk-sidebar">

        @foreach($students as $chat)
            @php
                $unread = \App\Models\HelpdeskMessage::where('user_id',$chat->user_id)
                    ->where('sender_type','student')
                    ->where('is_read',false)
                    ->count();
            @endphp

            <div class="student-item"
                 data-id="{{ $chat->user_id }}">

                <span>{{ $chat->user->name }}</span>

                @if($unread > 0)
                    <span class="unread-badge">{{ $unread }}</span>
                @endif

            </div>
        @endforeach

    </div>

    {{-- CHAT AREA --}}
    <div class="helpdesk-chat">

        <div id="adminMessages" class="chat-messages"></div>

        <div class="chat-input-wrapper">
            <textarea id="adminInput"
                      class="chat-input"
                      placeholder="Tulis balasan..."></textarea>

            <button id="adminSend"
                    class="send-btn">
                Kirim
            </button>
        </div>

    </div>

</div>

<script>

let selectedUserId = null;
const input = document.getElementById('adminInput');
const box = document.getElementById('adminMessages');

/* ================= SELECT STUDENT ================= */

document.querySelectorAll('.student-item').forEach(item => {

    item.addEventListener('click', function(){

        document.querySelectorAll('.student-item')
            .forEach(i => i.classList.remove('active'));

        this.classList.add('active');

        selectedUserId = this.dataset.id;
        loadAdminMessages(selectedUserId);

    });

});

/* ================= LOAD MESSAGE ================= */

function loadAdminMessages(userId) {

    fetch(`/admin/helpdesk/${userId}`)
        .then(res => res.json())
        .then(data => {

            box.innerHTML = '';

            data.forEach(msg => {

                const time = new Date(msg.created_at)
                    .toLocaleString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                box.innerHTML += `
                    <div class="chat-row ${msg.sender_type === 'admin' ? 'admin' : 'student'}">
                        <div class="chat-bubble">
                            <div class="chat-text">${msg.message}</div>
                            <div class="chat-time">${time}</div>
                        </div>
                    </div>
                `;
            });

            // 🔥 HAPUS BADGE DI SIDEBAR
            const activeItem = document.querySelector('.student-item.active');
            if(activeItem){
                const badge = activeItem.querySelector('.unread-badge');
                if(badge) badge.remove();
            }

            scrollToBottom();
        });
}

/* ================= SEND MESSAGE ================= */

function sendMessage(){

    if(!selectedUserId) return;

    const text = input.value.trim();
    if(text === '') return; // tidak boleh kosong

    fetch(`/admin/helpdesk/${selectedUserId}`, {
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        body: JSON.stringify({ message:text })
    })
    .then(()=> {
        input.value = '';
        loadAdminMessages(selectedUserId);
    });

}

document.getElementById('adminSend')
    .addEventListener('click', sendMessage);

/* ================= ENTER / SHIFT+ENTER ================= */

input.addEventListener('keydown', function(e){

    if(e.key === 'Enter' && !e.shiftKey){
        e.preventDefault();

        if(input.value.trim() !== ''){
            sendMessage();
        }
    }

});

/* ================= AUTO SCROLL ================= */

function scrollToBottom(){
    box.scrollTo({
        top: box.scrollHeight,
        behavior: 'smooth'
    });
}

</script>

@endsection