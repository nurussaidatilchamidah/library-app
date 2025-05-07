@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Detail Peminjaman</h2>
        <a class="btn" href="{{ route('peminjaman.index') }}">Kembali</a>
    </div>

    <div>
        <div class="form-group">
            <strong>Buku:</strong>
            {{ $peminjaman->buku_nama }}
        </div>
        <div class="form-group">
            <strong>Mahasiswa:</strong>
            {{ $peminjaman->mahasiswa_nama }}
        </div>
        <div class="form-group">
            <strong>Tanggal Pinjam:</strong>
            {{ $peminjaman->tanggal_pinjam }}
        </div>
        <div class="form-group">
            <strong>Tanggal Kembali:</strong>
            {{ $peminjaman->tanggal_kembali ?? 'Belum dikembalikan' }}
        </div>
    </div>
@endsection