@extends('dashboard')
@section('title','Form Data')
@section('content')
@section('judul-content','Input Data Siswa')  

    <form action="{{ route('simpan.siswa') }}" method="POST">
        @csrf
        <label>Nama Siswa :</label>
        <input class="form-control" type="text" name="nama_siswa" max="10" placeholder="Masukkan Nama" aria-label="default input example">

        <label>Alamat :</label>
        <textarea class="form-control" name="alamat"></textarea>

        <label>Tempat Lahir :</label>
        <input class="form-control" type="text" name="tempat_lahir" aria-label="default input example">

        <label>Tanggal Lahir :</label>
        <input class="form-control" type="date" name="tanggal_lahir" aria-label="default input example">

        <button class="btn btn-primary mt-3" type="submit">SIMPAN</button>
    </form>
 
@endsection
<script>
      Swal.fire({
      title: "Drag me!",
      icon: "success",
      draggable: true
    });
</script>