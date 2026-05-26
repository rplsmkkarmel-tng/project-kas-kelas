@extends('dashboard')
@section('title','Data Siswa')
@section('content')
@section('judul-content','Data Siswa')

<a class="btn btn-outline-primary" href="/tambah_siswa" role="button">Data Baru</a>

<!-- Tabel Tampil Data -->
<table class="table" id="myTable" >
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nama Siswa</th>
      <th scope="col">Alamat</th>
      <th scope="col">Tempat Lahir</th>
      <th scope="col">Tanggal Lahir</th>
      <th scope="col">Ubah</th>
      <th scope="col">Hapus</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($siswa as $data )
      <tr>
      <th scope="row">1</th>
      <td>{{ $data->nama_siswa }}</td>
      <td>{{ $data->alamat }}</td>
      <td>{{ $data->tempat_lahir }}</td>
      <td>{{ $data->tanggal_lahir}}</td>
      <td>
        <a class="btn btn-outline-warning" href="#" role="button">Ubah</a>
      </td>
      <td>
        <form action="/hapus_siswa/{{ $data->id_siswa }}" method="post">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Kamu yakiiin mau hapus??')">
                Hapus
            </button>
        </form>
      </td>
      <!--<td>
        <form action="/hapus_siswa/{{ $data->id_siswa }}" method="post">
          //@csrf
          //@method('DELETE')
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
      </td>-->
    </tr>
    @endforeach
    
  </tbody>
</table>
  </div>
</div>
@endsection