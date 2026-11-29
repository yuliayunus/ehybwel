@extends('layouts.dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Import Mahasiswa</h1>
        <p class="text-muted">
            Upload file CSV / Excel berisi data mahasiswa.
        </p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.pengguna.import') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>File CSV</label>
                <input type="file"
                       name="file"
                       accept=".csv,.xlsx,.xls"
                       class="form-control"
                       required>
            </div>

            <div class="mt-3">
                <button class="btn btn-primary">
                    <i class="fas fa-upload"></i>
                    Import Mahasiswa
                </button>

                <a href="{{ route('admin.pengguna.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
