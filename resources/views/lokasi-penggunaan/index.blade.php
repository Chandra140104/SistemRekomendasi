<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Lokasi Penggunaan | AdminLTE</title>

  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

@include('layouts.sidebar')

<div class="content-wrapper">

<section class="content-header">
  <div class="container-fluid">
    <h1>Data Lokasi Penggunaan</h1>
  </div>
</section>

<section class="content">
<div class="container-fluid">

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Lokasi Penggunaan</h3>
  </div>

  <div class="card-body">
    <table id="example1" class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Lokasi Penggunaan</th>
          <th width="160" class="text-center">Aksi</th>
        </tr>
      </thead>

      <tbody>
        @foreach($lokasiPenggunaan as $item)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $item->nama }}</td>

          <td class="text-center">
            <button class="btn btn-info btn-sm"
              data-toggle="modal"
              data-target="#modalShow"
              data-url="{{ route('lokasi-penggunaan.show', $item->id_lokasi_penggunaan) }}">
              <i class="fas fa-eye"></i>
            </button>

            <a href="{{ route('lokasi-penggunaan.edit', $item->id_lokasi_penggunaan) }}"
               class="btn btn-warning btn-sm">
              <i class="fas fa-edit"></i>
            </a>

            <form action="{{ route('lokasi-penggunaan.destroy', $item->id_lokasi_penggunaan) }}"
              method="POST"
              class="d-inline">
              @csrf
              @method('DELETE')
              <button type="button" class="btn btn-danger btn-sm btn-delete">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

</div>
</section>
</div>

<footer class="main-footer">
  <strong>Foxapaint &copy; 2026</strong>
</footer>
</div>

<div class="modal fade" id="modalShow">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-body" id="modalContent"></div>
    </div>
  </div>
</div>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function () {
  $('#example1').DataTable();

  $('.dataTables_filter').append(`
    <a href="{{ route('lokasi-penggunaan.create') }}" class="btn btn-primary btn-sm ml-2">
      <i class="fas fa-plus"></i> Tambah Lokasi Penggunaan
    </a>
  `);
});

$('#modalShow').on('show.bs.modal', function (e) {
  let url = $(e.relatedTarget).data('url');
  $('#modalContent').load(url);
});

$(document).on('click', '.btn-delete', function () {
  let form = $(this).closest('form');

  Swal.fire({
    title: 'Yakin hapus?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya!'
  }).then((result) => {
    if (result.isConfirmed) form.submit();
  });
});
</script>

@if(session('success'))
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil',
  text: @json(session('success'))
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal',
  text: @json(session('error'))
});
</script>
@endif

</body>
</html>
