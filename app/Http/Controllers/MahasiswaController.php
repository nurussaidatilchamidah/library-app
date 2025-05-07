<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Using Query Builder
        $mahasiswas = DB::table('mahasiswas')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nrp' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'kelas' => 'required',
        ]);

        // Using Query Builder
        DB::table('mahasiswas')->insert([
            'nrp' => $request->nrp,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        // Using Query Builder
        $mahasiswa = DB::table('mahasiswas')->where('id', $id)->first();
        
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit($id)
    {
        // Using Query Builder
        $mahasiswa = DB::table('mahasiswas')->where('id', $id)->first();
        
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nrp' => 'required|unique:mahasiswas,nrp,'.$id,
            'nama' => 'required',
            'kelas' => 'required',
        ]);

        // Using Query Builder
        DB::table('mahasiswas')
            ->where('id', $id)
            ->update([
                'nrp' => $request->nrp,
                'nama' => $request->nama,
                'kelas' => $request->kelas,
                'updated_at' => now()
            ]);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil diupdate.');
    }

    public function destroy($id)
    {
        // Using Query Builder
        DB::table('mahasiswas')->where('id', $id)->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil dihapus.');
    }
}