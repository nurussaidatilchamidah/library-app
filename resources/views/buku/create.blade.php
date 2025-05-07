@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Tambah Buku Baru</h2>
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

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <strong>Kode Buku:</strong>
            <input type="text" name="code" class="form-control" placeholder="Kode Buku">
        </div>
        <div class="form-group">
            <strong>Nama Buku:</strong>
            <input type="text" name="nama" class="form-control" placeholder="Nama Buku">
        </div>
        <div class="form-group">
            <strong>Stok:</strong>
            <input type="number" name="stok" class="form-control" placeholder="Stok">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
@endsection