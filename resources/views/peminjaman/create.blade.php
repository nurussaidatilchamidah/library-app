@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Tambah Peminjaman Baru</h2>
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

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <strong>Buku:</strong>
            <select name="buku_id" class="form-control">
                <option value="">-- Pilih Buku --</option>
                @foreach($bukus as $buku)
                    <option value="{{ $buku->id }}">{{ $buku->code }} - {{ $buku->nama }} (Stok: {{ $buku->stok }})</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <strong>Mahasiswa:</strong>
            <select name="mahasiswa_id" class="form-control">
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach($mahasiswas as $mahasiswa)
                    <option value="{{ $mahasiswa->id }}">{{ $mahasiswa->nrp }} - {{ $mahasiswa->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <strong>Tanggal Pinjam:</strong>
            <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}">
        </div>
        <div class="form-group">
            <strong>Tanggal Kembali:</strong>
            <input type="date" name="tanggal_kembali" class="form-control">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
@endsection