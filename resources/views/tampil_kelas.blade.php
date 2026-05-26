@extends('dashboard')
@section('title','Data Kelas')
@section('content')
@section('judul-content','Data Kelas')
    <a class="btn btn-primary mt-2" href="/input_kelas" role="button">Data Baru</a>

  <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nama Kelas</th>
      <th scope="col">Tahun Ajar</th>
      <th scope="col">Saldo Kelas</th>
      <th>Ubah</th>
      <th>Hapus</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($kelas as $data)       
    <tr>
      <th scope="row"> </th>
      <td>{{ $data->nama_kelas }}</td>
      <td>{{ $data->tahun_ajar }}</td>
      <td>{{ $data->saldo_kelas }}</td>
      <td>
        <a class="btn btn-warning" href="/ubah_kelas/{{ $data->id_kelas }}" role="button">Ubah</a>
      </td>
      <td>
        <form action="/hapus_kelas/{{ $data->id_kelas }}" method="post">
          @csrf
          @method('DELETE')
          <button class="btn btn-danger btn-hapus" 
                  type="submit"
                  onclick="event.preventDefault();
                  Swal.fire({
                  title: 'Yakin?',
                  icon: 'warning',
                  showCancelButton: true
              })">Hapus
          </button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@endsection
<script>
    Swal.fire({
      title: 'Berhasil Terhapus!',
      text: 'Data berhasil dihapus',
      icon: 'delete'
  });
  </script>