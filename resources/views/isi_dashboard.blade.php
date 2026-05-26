@extends('dashboard')
@section('title','Dashboard Admin')
@section('content')
@section('judul-content','Dashboard')  
    <!-- Summary Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <h5><i class="fas fa-wallet"></i> Jumlah Siswa</h5>
                    <h3 class="mt-3">{{ $jumlahSiswa }} </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <h5><i class="fas fa-arrow-circle-down"></i> Total Kelas</h5>
                    <h3 class="mt-3">{{ $jumlahKelas }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <h5><i class="fas fa-arrow-circle-up"></i> Total Pengeluaran</h5>
                    <h3 class="mt-3"></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <h5><i class="fas fa-exchange-alt"></i> Transaksi Hari Ini</h5>
                    <h3 class="mt-3"></h3>
                </div>
            </div>
        </div>
    </div>
@endsection