<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <!-- NAVBAR -->
    <nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
        <img src="{{ asset('img/logo-uang.jpg') }}" alt="Logo" width="50" height="30" class="d-inline-block align-text-top">
        Aplikasi Uang Kas
        </a>
    </div>
    </nav>
    <!-- END NAVBAR -->

    <div class="d-flex p-2">
      <!-- SIDEBAR -->
        <div class="d-flex flex-column flex-shrink-0 p-3 text-bg-dark vh-100">
            <ul class="nav nav-pills flex-column mb-auto">
              <li class="nav-item">
                <a href="/dashboard" class="nav-link text-blue">Dashboard</a>
              </li>
              <li class="nav-item">
                <a href="/lihat_kelas" class="nav-link text-blue">Data Kelas</a>
              </li>
              <li class="nav-item">
                <a href="/lihat_siswa" class="nav-link text-blue">Data Siswa</a>
              </li>
            </ul>
        </div>
      <!-- END SIDEBAR -->
      <!-- CONTENT -->
        <div class="p-4 flex-grow-1">
            <h2>@yield('judul-content')</h2>
            <hr>
            @yield('content')
        </div>
      <!-- END CONTENT -->

    </div>
        
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    @if (session('aksi'))
      <script>
          let aksi = "{{ session('aksi') }}";
          let pesan = "{{ session('pesan') }}";

          if (aksi === 'tambah') {
              Swal.fire({
                  title: 'Berhasil!',
                  text: pesan,
                  icon: 'success'
              });
          } 
          else if (aksi === 'ubah') {
              Swal.fire({
                  title: 'Berhasil Diubah!',
                  text: pesan,
                  icon: 'success'
              });
          } 

          else if (aksi === 'hapus') {
              Swal.fire({
                  title: 'Terhapus!',
                  text: pesan,
                  icon: 'success'
              });
          }
      </script>      
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>