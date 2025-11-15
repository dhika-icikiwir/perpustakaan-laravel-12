<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Buku_Controller extends Controller
{
    public function index()
    {
        // SELECT * FROM buku
        $buku = DB::table('buku')->get();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        // TAMPILKAN FORM TAMBAH DATA
        return view('buku.create');
    }

    public function store(Request $request)
    {
        // INSERT INTO buku (...)
        DB::table('buku')->insert([
            'kode_buku'   => $request->kode_buku,
            'judul'       => $request->judul,
            'penulis'     => $request->penulis,
            'penerbit'    => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok'        => $request->stok,
            'kategori'    => $request->kategori,
            'rak'         => $request->rak,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // KEMBALI KE INDEX
        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        // SELECT * FROM buku WHERE id = ?
        $buku = DB::table('buku')->where('id', $id)->first();
        return view('buku.show', compact('buku'));
    }

    public function edit(string $id)
    {
        // AMBIL DATA UNTUK DIEDIT
        $buku = DB::table('buku')->where('id', $id)->first();
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {
        // UPDATE buku SET ... WHERE id = ?
        DB::table('buku')
            ->where('id', $id)
            ->update([
                'kode_buku'   => $request->kode_buku,
                'judul'       => $request->judul,
                'penulis'     => $request->penulis,
                'penerbit'    => $request->penerbit,
                'tahun_terbit' => $request->tahun_terbit,
                'stok'        => $request->stok,
                'kategori'    => $request->kategori,
                'rak'         => $request->rak,
                'updated_at'  => now(),
            ]);

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        // DELETE FROM buku WHERE id = ?
        DB::table('buku')->where('id', $id)->delete();

        return redirect('/buku')->with('success', 'Data buku berhasil dihapus.');
    }
}
