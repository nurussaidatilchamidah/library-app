@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Edit Buku</h2>
        <a class="btn" href="{{ route('buku.index') }}">Kembali</a>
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

    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <strong>Kode Buku:</strong>
            <input type="text" name="code" value="{{ $buku->code }}" class="form-control" placeholder="Kode Buku">
        </div>
        <div class="form-group">
            <strong>Nama Buku:</strong>
            <input type="text" name="nama" value="{{ $buku->nama }}" class="form-control" placeholder="Nama Buku">
        </div>
        <div class="form-group">
            <strong>Stok:</strong>
            <input type="number" name="stok" value="{{ $buku->stok }}" class="form-control" placeholder="Stok">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-success">Update</button>
        </div>
    </form>
@endsection