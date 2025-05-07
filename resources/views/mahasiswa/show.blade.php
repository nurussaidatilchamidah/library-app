@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Detail Mahasiswa</h2>
        <a class="btn" href="{{ route('mahasiswa.index') }}">Kembali</a>
    </div>

    <div>
        <div class="form-group">
            <strong>NRP:</strong>
            {{ $mahasiswa->nrp }}
        </div>
        <div class="form-group">
            <strong>Nama:</strong>
            {{ $mahasiswa->nama }}
        </div>
        <div class="form-group">
            <strong>Kelas:</strong>
            {{ $mahasiswa->kelas }}
        </div>
    </div>
@endsection