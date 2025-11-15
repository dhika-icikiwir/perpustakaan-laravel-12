<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Anggota_Controller extends Controller
{
    public function index()
    {
        $anggota = DB::table('anggota')->get();
        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        DB::table('anggota')->insert([
            'kode_anggota' => $request->kode_anggota,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        return redirect('/anggota')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $anggota = DB::table('anggota')->where('id', $id)->first();
        return view('anggota.show', compact('anggota'));
    }

    public function edit(string $id)
    {
        $anggota = DB::table('anggota')->where('id', $id)->first();
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, string $id)
    {
        DB::table('anggota')
            ->where('id', $id)
            ->update([
                'kode_anggota'  => $request->kode_anggota,
                'nama'          => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'telepon'       => $request->telepon,
                'alamat'        => $request->alamat,
            ]);
        return redirect('/anggota')->with('success', 'data berhasil di perbarui!');
    }
    public function destroy(string $id)
    {
        DB::table('anggota')->where('id', $id)->delete();

        return redirect('/anggota')->with('success', 'data berhasil dihapus!');
    }
}
