@extends('layouts.app')

@section('content')
    <div class="row">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Data Peminjaman</h2>
            <a class="btn btn-success" href="{{ route('peminjaman.create') }}">Tambah Peminjaman</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Buku</th>
                <th>Mahasiswa</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th width="280px">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($peminjamans as $peminjaman)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $peminjaman->buku_nama }}</td>
                <td>{{ $peminjaman->mahasiswa_nama }}</td>
                <td>{{ $peminjaman->tanggal_pinjam }}</td>
                <td>{{ $peminjaman->tanggal_kembali ?? 'Belum dikembalikan' }}</td>
                <td>
                    <form action="{{ route('peminjaman.destroy',$peminjaman->id) }}" method="POST">
                        <a class="btn btn-info" href="{{ route('peminjaman.show',$peminjaman->id) }}">Show</a>
                        <a class="btn" href="{{ route('peminjaman.edit',$peminjaman->id) }}">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                        
                        @if(!$peminjaman->tanggal_kembali)
                            <a class="btn btn-success" href="{{ route('peminjaman.return',$peminjaman->id) }}">Kembalikan</a>
                        @endif
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection