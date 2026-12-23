@extends('layout.master')

@section('content')

<div class="container-fluid">

    <!-- Judul Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Pengarang</h1>
    </div>

    <!-- Tombol Tambah Pengarang -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <button type="button" class="btn btn-primary" id="muncul_modal">
                    Tambah Pengarang
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel Pengarang -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Data Pengarang
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" width="100%" cellspacing="0">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pengarang</th>
                            <th>Kebangsaan</th>
                            <th>Biodata</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($post as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kebangsaan }}</td>
                            <td>{{ $item->biodata }}</td>

                            <td>
                                <a onclick="javascript:void(0)"
                                    data-id="{{ $item->id }}"
                                    class="btn btn-success btn-sm editCustomer">
                                    <span class="text">Edit</span>
                                </a>

                                <a onclick="javascript:void(0)"
                                    data-id="{{ $item->id }}"
                                    class="btn btn-warning btn-sm deleteCustomer">
                                    <span class="text">Hapus</span>
                                </a>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

<!-- Memanggil file form -->
@include('pengarang.form')

@endsection
