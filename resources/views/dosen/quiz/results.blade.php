@extends('layouts.dashboard')

@section('title','Hasil Quiz')

@section('content')

<!-- PAGE HEADER -->
<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <div class="kelas-title">
            Hasil Quiz - {{ $quiz->title }}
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
    <div style="margin-bottom:20px;">
        <a href="{{ route('dosen.quiz.export', $quiz->id) }}"
          class="btn btn-success">
            <i class="fas fa-file-excel"></i>
            Export Excel
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NOBP</th>
                <th>Nama</th>
                <th>Submit At</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($attempts as $index => $attempt)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $attempt->user->username ?? '-' }}</td>
                <td>{{ $attempt->user->name }}</td>
                <td>{{ $attempt->finished_at }}</td>
                @php
                    $totalScore = $quiz->questions->sum('score');
                    $nilai = $totalScore > 0 
                        ? round(($attempt->score / $totalScore) * 100)
                        : 0;
                @endphp

                <td>{{ $nilai }}</td>
                <td>
                    <a href="{{ route('dosen.quiz.results.detail', [$quiz->id,$attempt->id]) }}"
                       class="btn btn-primary btn-sm">
                        Detail
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

@endsection