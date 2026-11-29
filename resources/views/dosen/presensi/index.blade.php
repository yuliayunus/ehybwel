@extends('layouts.dashboard')

@section('title', 'Presensi Kelas')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <h1 class="kelas-title">Presensi - {{ $kelas->nama_kelas }}</h1>

        <a href="{{ route('dosen.kelas.show', $kelas->id) }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    
</div>

<div class="materi-edit-card">

    <div class="dtp-toolbar">
        <div class="dmp-actions">
        <a href="{{ route('dosen.presensi.export.kelas', $kelas->id) }}"
            class="dmp-btn dmp-download">
            <i class="fas fa-file-excel"></i>
            Export Rekap Presensi
        </a>
        </div>
    </div>

    <div class="form-group">
        <label>Pilih Pertemuan</label>

        <select onchange="if(this.value) window.location=this.value" class="form-control">

            <option value="">-- Pilih Pertemuan --</option>

            @foreach($sections as $section)
                <option value="{{ route('dosen.presensi.section', $section->id) }}">
                    Pertemuan {{ $section->pertemuan_ke }}  ({{ $section->open_at ? $section->open_at->format('d M Y H:i') : 'Belum diatur' }})
                </option>
            @endforeach

        </select>
    </div>

</div>

@endsection
