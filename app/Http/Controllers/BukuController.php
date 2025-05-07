<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    public function index()
    {
        // Using Query Builder
        $bukus = DB::table('bukus')->get();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:bukus',
            'nama' => 'required',
            'stok' => 'required|integer|min:0',
        ]);

        // Using Query Builder
        DB::table('bukus')->insert([
            'code' => $request->code,
            'nama' => $request->nama,
            'stok' => $request->stok,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show($id)
    {
        // Using Query Builder
        $buku = DB::table('bukus')->where('id', $id)->first();
        
        return view('buku.show', compact('buku'));
    }

    public function edit($id)
    {
        // Using Query Builder
        $buku = DB::table('bukus')->where('id', $id)->first();
        
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:bukus,code,'.$id,
            'nama' => 'required',
            'stok' => 'required|integer|min:0',
        ]);

        // Using Query Builder
        DB::table('bukus')
            ->where('id', $id)
            ->update([
                'code' => $request->code,
                'nama' => $request->nama,
                'stok' => $request->stok,
                'updated_at' => now()
            ]);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diupdate.');
    }

    public function destroy($id)
    {
        // Using Query Builder
        DB::table('bukus')->where('id', $id)->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}