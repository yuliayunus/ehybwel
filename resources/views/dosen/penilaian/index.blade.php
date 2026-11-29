@extends('layouts.dashboard')

@section('content')
<h2>Penilaian Tugas</h2>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<table>
    <tr>
        <th>Mahasiswa</th>
        <th>Jawaban</th>
        <th>Nilai</th>
        <th>Feedback</th>
        <th>Aksi</th>
    </tr>

    @foreach ($pengumpulan as $p)
    <tr>
        <td>{{ $p->mahasiswa->name }}</td>
        <td>
            @if ($p->file_path)
                <a href="{{ asset('storage/'.$p->file_path) }}" target="_blank">
                    Download
                </a>
            @else
                {{ $p->jawaban_teks }}
            @endif
        </td>

        <td>
            <form method="POST" action="{{ route('dosen.penilaian.update', $p->id) }}">
                @csrf
                <input type="number" name="nilai" value="{{ $p->nilai }}" min="0" max="100">
        </td>

        <td>
                <textarea name="feedback">{{ $p->feedback }}</textarea>
        </td>

        <td>
                <button>Simpan</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
