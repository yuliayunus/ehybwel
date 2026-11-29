@extends('layouts.dashboard')

@section('title', 'Setting Presensi')

@section('content')

<div class="kelas-detail-header">
    <div class="kelas-header-top">
        <h1 class="kelas-title">Presensi - {{ $section->judul }}</h1>

        <a href="{{ route('dosen.kelas.presensi', $section->kelas->id) }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="kelas-meta">
        <span>{{ $section->kelas->mataKuliah->nama }}</span>
        <span class="separator">·</span>
        <span>{{ $section->kelas->nama_kelas }}</span>
    </div>
    
</div>

<div class="materi-edit-card">

    <!-- INFO PERTEMUAN -->
    <div class="dmp-card"">
        <div class="dmp-card-main">

            <div class="dmp-card-left">

                <h4 class="dmp-title-main">
                    Informasi Pertemuan
                </h4>

                <p class="dmp-desc">
                    Tanggal Pertemuan :
                    {{ \Carbon\Carbon::parse($section->open_at)->format('d M Y') }}
                </p>

                <p class="dmp-desc">
                    Waktu Dibuka :
                    {{ \Carbon\Carbon::parse($section->open_at)->format('H:i') }}
                </p>

                <div class="dmp-type">
                    @if($section->isPresensiOpen())
                        <span class="dmp-badge dmp-file">
                            Presensi Aktif (Sisa {{ $section->presensiRemainingTime () }})
                        </span>
                    @else
                        <span class="dmp-badge dmp-info">
                            Presensi Tidak Aktif
                        </span>
                    @endif
                </div>


            </div>

            

        </div>
    </div>

    <!-- TABEL MAHASISWA -->
    <div class="dmp-card" style="margin-top:20px;">

        <div class="dmp-card-main">

            <div style="width:100%; overflow-x:auto;">

                <table class="table" style="width:100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor BP</th>
                            <th>Nama Mahasiswa</th>
                            <th>Status</th>
                            <th>Waktu Presensi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($section->kelas->mahasiswa as $index => $mhs)

                            @php
                                $absen = $presensi[$mhs->id] ?? null;
                            @endphp


                            <tr>
                                <td>{{ $index+1 }}</td>

                                <td>
                                    {{ $mhs->username ?? '-' }}
                                </td>

                                <td>{{ $mhs->name }}</td>

                                <td>
                                    @if($absen)

                                        @if($absen->status === 'H')
                                            <span class="dmp-badge dmp-success">
                                                Hadir
                                            </span>
                                        @elseif($absen->status === 'A')
                                            <span class="dmp-badge dmp-danger">
                                                Alpha
                                            </span>
                                        @else
                                            <span class="dmp-badge">
                                                -
                                            </span>
                                        @endif

                                    @else
                                        <span class="dmp-badge dmp-danger">
                                            Alpha
                                        </span>
                                    @endif
                                </td>


                                <td>
                                    @if($absen)
                                        {{ \Carbon\Carbon::parse($absen->created_at)->format('H:i') }}
                                    @else
                                        -
                                    @endif
                                </td>

                            </tr>

                        @endforeach
                    </tbody>
                </table>

            </div>

        </div>

    </div>

</div>

@endsection
