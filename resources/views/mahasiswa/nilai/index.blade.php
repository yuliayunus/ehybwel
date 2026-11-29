@extends('layouts.dashboard')

@section('content')
<h2>Rekap Nilai</h2>

<p>
    <strong>Nilai Akhir:</strong>
    {{ number_format($nilaiAkhir ?? 0, 2) }}
</p>
@endsection
