<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /** Tampil Data Kelas */
    public function index()
    {
        $kelas = Kelas::all();   
        return view('tampil_kelas', compact('kelas'));
    }

    /** Form tambah */
    public function create()
    {
        return view('input_kelas');
    }

    /** Simpan data */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|max:10',
            'tahun_ajar' => 'required|max:10',
            'saldo_kelas' => 'required|numeric'
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas, // FIXED
            'tahun_ajar' => $request->tahun_ajar,
            'saldo_kelas' => $request->saldo_kelas
        ]);

        return redirect('/lihat_kelas')->with('aksi', 'tambah')
            ->with('pesan', 'Data berhasil ditambahkan');
    }

    /** Form edit */
    public function edit(string $id)
    {
        $kelas = Kelas::findOrFail($id);   
        return view('ubah_kelas', compact('kelas'));
    }

    /** Update data */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kelas' => 'required|max:10',
            'tahun_ajar' => 'required|max:10',
            'saldo_kelas' => 'required|numeric'
        ]);

        $kelas = Kelas::findOrFail($id);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'tahun_ajar' => $request->tahun_ajar,
            'saldo_kelas' => $request->saldo_kelas
        ]);

        return redirect('/lihat_kelas')->with('aksi', 'ubah')
            ->with('pesan', 'Data berhasil diubah');
    }

    /** Hapus data */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect('/lihat_kelas')
            ->with('aksi', 'hapus')
            ->with('pesan', 'Data berhasil dihapus');
    }
}