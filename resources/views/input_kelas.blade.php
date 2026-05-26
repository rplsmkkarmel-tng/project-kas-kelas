@extends('dashboard')
@section('title','Form Data')
@section('content')
@section('judul-content','Input Data Kelas')  

    <form action="simpan_kelas" method="POST">
        @csrf
        <label>Nama Kelas :</label>
        <input class="form-control" type="text" name="nama_kelas" max="10" placeholder="Masukkan Nama" aria-label="default input example">

        <label>Tahun Ajar :</label>
        <input class="form-control" type="number" name="tahun_ajar" placeholder="Contoh : 2025/2026" aria-label="default input example">

        <label>Saldo Kelas :</label>
        <input class="form-control" type="number" name="saldo_kelas" aria-label="default input example">

        <button class="btn btn-primary" type="submit">SIMPAN</button>
    </form>
 
@endsection
<script>
      Swal.fire({
      title: "Drag me!",
      icon: "success",
      draggable: true
    });
</script>