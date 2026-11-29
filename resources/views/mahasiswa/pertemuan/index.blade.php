@foreach ($pertemuan as $p)
    @if ($p->bolehAkses)
        <a href="{{ route('mahasiswa.pertemuan.show', $p->id) }}">
            Pertemuan {{ $p->pertemuan_ke }}
        </a>
    @else
        <span class="locked">
            🔒 Pertemuan {{ $p->pertemuan_ke }}
        </span>
    @endif
@endforeach
