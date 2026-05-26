<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::all();   
        return view('tampil_siswa', compact('siswa'));
    }

    public function create()
    {
        return view('input_siswa');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required|max:30', //ganti jadi field yang ada di siswa
            'alamat' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
        ]);

        Siswa::create([
            'nama_siswa' => $request->nama_siswa, // FIXED
            'alamat' => $request->alamat,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        return redirect('/lihat_siswa')->with('aksi', 'tambah')
            ->with('pesan', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect('/lihat_siswa')->with('aksi', 'hapus')
            ->with('pesan', 'Data berhasil dihapus');
    }
}
