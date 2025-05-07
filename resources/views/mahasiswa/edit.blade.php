@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Edit Mahasiswa</h2>
        <a class="btn" href="{{ route('mahasiswa.index') }}">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error!</strong> <br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <strong>NRP:</strong>
            <input type="text" name="nrp" value="{{ $mahasiswa->nrp }}" class="form-control" placeholder="NRP">
        </div>
        <div class="form-group">
            <strong>Nama:</strong>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="form-control" placeholder="Nama">
        </div>
        <div class="form-group">
            <strong>Kelas:</strong>
            <input type="text" name="kelas" value="{{ $mahasiswa->kelas }}" class="form-control" placeholder="Kelas">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-success">Update</button>
        </div>
    </form>
@endsection