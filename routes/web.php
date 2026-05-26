<?php

use App\Http\Controllers\KelasController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/lihat_kelas',[KelasController::class, 'index']);
Route::get('/input_kelas',[KelasController::class, 'create']);
Route::post('/simpan_kelas',[KelasController::class, 'store']);
Route::get('/ubah_kelas/{id_kelas}',[KelasController::class, 'edit']);
Route::put('/proses_update_kelas/{id_kelas}',[KelasController::class, 'update']);
Route::delete('/hapus_kelas/{id_kelas}',[KelasController::class, 'destroy']);

Route::get('/lihat_siswa',[SiswaController::class, 'index']);
Route::get('/tambah_siswa',[SiswaController::class, 'create']);
Route::post('/simpan_siswa',[SiswaController::class, 'store'])->name('simpan.siswa');
Route::delete('/hapus_siswa/{id_siswa}',[SiswaController::class, 'destroy']);

Route::get('/',[AdminController::class, 'dashboard']);
Route::get('/dashboard',[AdminController::class, 'isi']);