@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2>Detail Buku</h2>
        <a class="btn" href="{{ route('buku.index') }}">Kembali</a>
    </div>

    <div>
        <div class="form-group">
            <strong>Kode Buku:</strong>
            {{ $buku->code }}
        </div>
        <div class="form-group">
            <strong>Nama Buku:</strong>
            {{ $buku->nama }}
        </div>
        <div class="form-group">
            <strong>Stok:</strong>
            {{ $buku->stok }}
        </div>
    </div>
@endsection