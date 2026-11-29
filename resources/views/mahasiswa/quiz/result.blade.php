@extends('layouts.dashboard')

@section('title', 'Hasil Quiz')

@section('content')


<div style="max-width:700px; margin:auto;">

    <div class="card" style="padding:30px; text-align:center;">

        <h2>{{ $quiz->title }}</h2>

        <hr style="margin:20px 0;">

        <h4>Status:</h4>

        @if($attempt->status === 'finished')
            <span style="color:green; font-weight:bold;">
                Quiz Selesai
            </span>

        @elseif($attempt->status === 'pending_review')
            <span style="color:orange; font-weight:bold;">
                Menunggu Review Dosen
            </span>

        @elseif($attempt->status === 'timeout')
            <span style="color:red; font-weight:bold;">
                Waktu Habis
            </span>

        @endif

        <hr style="margin:20px 0;">

        <h4>Nilai:</h4>

        <div style="font-size:32px; font-weight:bold;">
            {{ $attempt->score ?? 0 }}
        </div>

        @if($attempt->status === 'pending_review')
            <p style="margin-top:10px; color:#666;">
                Nilai dapat berubah setelah dosen melakukan review soal essay.
            </p>
        @endif

        <div style="margin-top:25px;">
            <a href="{{ route('mahasiswa.section.show', $quiz->section_id) }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>

</div>

@endsection