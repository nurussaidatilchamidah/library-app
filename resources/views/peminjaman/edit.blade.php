@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Edit Peminjaman</h2>
        <a class="btn" href="{{ route('peminjaman.index') }}">Kembali</a>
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

    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <strong>Buku:</strong>
            <select name="buku_id" class="form-control">
                @foreach($bukus as $buku)
                    <option value="{{ $buku->id }}" {{ $peminjaman->buku_id == $buku->id ? 'selected' : '' }}>
                        {{ $buku->code }} - {{ $buku->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <strong>Mahasiswa:</strong>
            <select name="mahasiswa_id" class="form-control">
                @foreach($mahasiswas as $mahasiswa)
                    <option value="{{ $mahasiswa->id }}" {{ $peminjaman->mahasiswa_id == $mahasiswa->id ? 'selected' : '' }}>
                        {{ $mahasiswa->nrp }} - {{ $mahasiswa->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <strong>Tanggal Pinjam:</strong>
            <input type="date" name="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}" class="form-control">
        </div>
        <div class="form-group">
            <strong>Tanggal Kembali:</strong>
            <input type="date" name="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}" class="form-control">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-success">Update</button>
        </div>
    </form>
@endsection