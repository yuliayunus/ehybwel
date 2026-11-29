@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('mahasiswa.pertemuan.selesai', $pertemuan->id) }}">
    @csrf
    <button type="submit" class="btn-selesai">
        Tandai Pertemuan Selesai
    </button>
</form>

@if (!$alreadyDone)
    <form method="POST" action="{{ route('mahasiswa.pertemuan.selesai', $pertemuan->id) }}">
        @csrf
        <button class="btn-selesai">Tandai Pertemuan Selesai</button>
    </form>
@else
    <p class="badge-done">✅ Pertemuan sudah diselesaikan</p>
@endif


<h3>Materi</h3>

<ul>
@foreach ($pertemuan->materi as $materi)
    <li>
        {{ $materi->judul }}
        @if ($materi->file_path)
            <a href="{{ asset('storage/'.$materi->file_path) }}" target="_blank">
                Lihat
            </a>
        @endif
    </li>
@endforeach
</ul>

<h3>Tugas</h3>

@foreach ($pertemuan->tugas as $tugas)
    <h4>{{ $tugas->judul }}</h4>
    <p>{{ $tugas->deskripsi }}</p>

    <form method="POST" action="{{ route('mahasiswa.tugas.kumpul', $tugas->id) }}"
          enctype="multipart/form-data">
        @csrf

        <textarea name="jawaban_teks" placeholder="Jawaban (opsional)"></textarea>
        <input type="file" name="file">

        <button>Kumpulkan Tugas</button>
    </form>
@endforeach

@if ($pengumpulan = $tugas->pengumpulan->where('mahasiswa_id', auth()->id())->first())
    @if (!is_null($pengumpulan->nilai))
        <p><strong>Nilai:</strong> {{ $pengumpulan->nilai }}</p>
        <p><strong>Feedback:</strong> {{ $pengumpulan->feedback }}</p>
    @endif
@endif

