@extends('dashboard')
@section('title','Data Kelas')
@section('content')
@section('judul-content','Data Kelas')

    <form action="/proses_update_kelas/{{ $kelas->id_kelas }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama Kelas :</label>
        <input class="form-control" type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" aria-label="default input example">

        <label>Tahun Ajar :</label>
        <input class="form-control" type="text" name="tahun_ajar" value="{{ $kelas->tahun_ajar }}" aria-label="default input example">

        <label>Saldo Kelas :</label>
        <input class="form-control" type="number" name="saldo_kelas" value="{{ $kelas->saldo_kelas }}" aria-label="default input example">

        <button class="btn btn-primary" type="submit">Ubah</button>
    </form>
@endsection