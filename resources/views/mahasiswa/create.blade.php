@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Tambah Mahasiswa Baru</h2>
        <a class="btn" href="{{ route('mahasiswa.index') }}">Back</a>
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

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <strong>NRP:</strong>
            <input type="text" name="nrp" class="form-control" placeholder="NRP">
        </div>
        <div class="form-group">
            <strong>Nama:</strong>
            <input type="text" name="nama" class="form-control" placeholder="Nama">
        </div>
        <div class="form-group">
            <strong>Kelas:</strong>
            <input type="text" name="kelas" class="form-control" placeholder="Kelas">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
@endsection