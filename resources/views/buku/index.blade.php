@extends('layouts.app')

@section('content')
    <div class="row">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Data Buku</h2>
            <a class="btn btn-success" href="{{ route('buku.create') }}">Tambah Buku</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Buku</th>
                <th>Stok</th>
                <th width="280px">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bukus as $buku)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $buku->code }}</td>
                <td>{{ $buku->nama }}</td>
                <td>{{ $buku->stok }}</td>
                <td>
                    <form action="{{ route('buku.destroy',$buku->id) }}" method="POST">
                        <a class="btn btn-info" href="{{ route('buku.show',$buku->id) }}">Show</a>
                        <a class="btn" href="{{ route('buku.edit',$buku->id) }}">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection