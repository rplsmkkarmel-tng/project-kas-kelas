<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Routing\Controller;
//use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(){
        return view('dashboard');
    }

    public function isi(){
        $siswa = Siswa::all();
        $jumlahSiswa = $siswa->count();

        $kelas = Kelas::all();
        $jumlahKelas = $kelas->count();
        return view('isi_dashboard', compact('siswa', 'jumlahSiswa', 'jumlahKelas'));
    }

}
