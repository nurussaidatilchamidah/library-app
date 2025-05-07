@extends('layouts.app')

@section('content')
    <div class="row">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Data Mahasiswa</h2>
            <a class="btn btn-success" href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NRP</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th width="280px">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswas as $mahasiswa)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mahasiswa->nrp }}</td>
                <td>{{ $mahasiswa->nama }}</td>
                <td>{{ $mahasiswa->kelas }}</td>
                <td>
                    <form action="{{ route('mahasiswa.destroy',$mahasiswa->id) }}" method="POST">
                        <a class="btn btn-info" href="{{ route('mahasiswa.show',$mahasiswa->id) }}">Show</a>
                        <a class="btn" href="{{ route('mahasiswa.edit',$mahasiswa->id) }}">Edit</a>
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