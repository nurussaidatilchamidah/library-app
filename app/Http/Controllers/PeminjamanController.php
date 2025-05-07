<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Using Query Builder with joins
        $peminjamans = DB::table('peminjamans')
            ->join('bukus', 'peminjamans.buku_id', '=', 'bukus.id')
            ->join('mahasiswas', 'peminjamans.mahasiswa_id', '=', 'mahasiswas.id')
            ->select('peminjamans.*', 'bukus.nama as buku_nama', 'mahasiswas.nama as mahasiswa_nama')
            ->get();
            
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        // Using Query Builder
        $bukus = DB::table('bukus')->where('stok', '>', 0)->get();
        $mahasiswas = DB::table('mahasiswas')->get();
        
        return view('peminjaman.create', compact('bukus', 'mahasiswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        // Using Query Builder - insert peminjaman
        DB::table('peminjamans')->insert([
            'buku_id' => $request->buku_id,
            'mahasiswa_id' => $request->mahasiswa_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Update stok buku
        DB::table('bukus')
            ->where('id', $request->buku_id)
            ->decrement('stok', 1);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function show($id)
    {
        // Using Query Builder with joins
        $peminjaman = DB::table('peminjamans')
            ->join('bukus', 'peminjamans.buku_id', '=', 'bukus.id')
            ->join('mahasiswas', 'peminjamans.mahasiswa_id', '=', 'mahasiswas.id')
            ->select('peminjamans.*', 'bukus.nama as buku_nama', 'mahasiswas.nama as mahasiswa_nama')
            ->where('peminjamans.id', $id)
            ->first();
            
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit($id)
    {
        // Using Query Builder
        $peminjaman = DB::table('peminjamans')->where('id', $id)->first();
        $bukus = DB::table('bukus')->get();
        $mahasiswas = DB::table('mahasiswas')->get();
        
        return view('peminjaman.edit', compact('peminjaman', 'bukus', 'mahasiswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        // Get current peminjaman data
        $oldPeminjaman = DB::table('peminjamans')->where('id', $id)->first();
        
        // If book changed, adjust stock
        if ($oldPeminjaman->buku_id != $request->buku_id) {
            // Increment old book's stock
            DB::table('bukus')
                ->where('id', $oldPeminjaman->buku_id)
                ->increment('stok', 1);
                
            // Decrement new book's stock
            DB::table('bukus')
                ->where('id', $request->buku_id)
                ->decrement('stok', 1);
        }

        // Update peminjaman
        DB::table('peminjamans')
            ->where('id', $id)
            ->update([
                'buku_id' => $request->buku_id,
                'mahasiswa_id' => $request->mahasiswa_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'updated_at' => now()
            ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil diupdate.');
    }

    public function destroy($id)
    {
        // Get peminjaman details before deleting
        $peminjaman = DB::table('peminjamans')->where('id', $id)->first();
        
        // Return book to stock
        if ($peminjaman) {
            DB::table('bukus')
                ->where('id', $peminjaman->buku_id)
                ->increment('stok', 1);
        }
        
        // Delete peminjaman
        DB::table('peminjamans')->where('id', $id)->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dihapus.');
    }
    
    public function returnBook($id)
    {
        // Mark book as returned
        DB::table('peminjamans')
            ->where('id', $id)
            ->update([
                'tanggal_kembali' => now()->toDateString(),
                'updated_at' => now()
            ]);
            
        // Get peminjaman details
        $peminjaman = DB::table('peminjamans')->where('id', $id)->first();
        
        // Add book back to stock
        DB::table('bukus')
            ->where('id', $peminjaman->buku_id)
            ->increment('stok', 1);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }
}