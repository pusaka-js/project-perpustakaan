@extends('layout.master')

@section('content')

    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Data Buku</h1>
        </div>

        <!-- Tombol Tambah Buku -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <button type="button" class="btn btn-primary" id="muncul_modal">
                        Tambah Buku
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabel Buku -->
        <div class="container-fluid">
            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Data Buku
                    </h6>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered" width="100%" cellspacing="0">

                            <thead>
                                <tr>
                                    <th>Kode Buku</th>
                                    <th>Judul Buku</th>
                                    <th>Tahun Terbit</th>
                                    <th>Jumlah</th>
                                    <th>Pengarang ID</th>
                                    <th>Penerbit ID</th>
                                    <th>Rak Kode Rak</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($buku as $b)

                                    <tr>
                                        <td>{{ $b->kode_buku }}</td>
                                        <td>{{ $b->judul }}</td>
                                        <td>{{ $b->tahun_terbit }}</td>
                                        <td>{{ $b->jumlah }}</td>
                                        <td>{{ $b->pengarang_id }}</td>
                                        <td>{{ $b->penerbit_id }}</td>
                                        <td>{{ $b->rak_kode_rak }}</td>

                                        <td>
                                            <a onclick="javascript:void(0)" data-id="{{ $b->kode_buku }}"
                                                class="btn btn-success btn-sm editCustomer">
                                                <span class="icon text-white-50">
                                                    <i class="fas fa-check"></i>
                                                </span>
                                                <span class="text">Edit</span>
                                            </a>

                                            <a onclick="javascript:void(0)" data-id="{{ $b->kode_buku }}"
                                                class="btn btn-warning btn-sm deleteCustomer">
                                                <span class="icon text-white-50">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </span>
                                                <span class="text">Hapus</span>
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Form Modal Tambah / Edit Buku -->
    <div class="modal fade" id="addTodoModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">Tambah Buku</h4>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="ver" id="ver" value="0">

                    <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">

                    <div class="form-group">
                        <input type="number" class="form-control" id="kode_buku" name="kode_buku" placeholder="Kode Buku">
                    </div>

                    <div class="form-group">
                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Judul Buku">
                    </div>

                    <div class="form-group">
                        <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit"
                            placeholder="Tahun Terbit">
                    </div>

                    <div class="form-group">
                        <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Jumlah Buku">
                    </div>

                    <div class="form-group">
                        <input type="number" class="form-control" id="pengarang_id" name="pengarang_id"
                            placeholder="Pengarang ID">
                    </div>

                    <div class="form-group">
                        <input type="number" class="form-control" id="penerbit_id" name="penerbit_id"
                            placeholder="Penerbit ID">
                    </div>

                    <div class="form-group">
                        <input type="number" class="form-control" id="rak_kode_rak" name="rak_kode_rak"
                            placeholder="Rak Kode Rak">
                    </div>

                    <span id="taskError" class="alert-message"></span>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-user btn-block" id="tambah_bukus">
                        Save</button>
                    <button type="button" class="btn btn-google btn-user btn-block" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    @push('page-script')
        <script type="text/javascript">

            $(document).ready(function () {

                // Menampilkan modal tambah buku
                $('#muncul_modal').click(function () {
                    $('#addTodoModal').modal('show');
                    $('#ver').val("0");

                    $('.modal-title').html('Tambah Bukus');
                    $('#tambah_bukus').html('Save');

                    $('#kode_buku').prop('readonly', false);

                    $('#kode_buku').val("");
                    $('#judul').val("");
                    $('#tahun_terbit').val("");
                    $('#jumlah').val("");
                    $('#pengarang_id').val("");
                    $('#penerbit_id').val("");
                    $('#rak_kode_rak').val("");

                });

                // Proses tambah dan edit buku
                $('#tambah_bukus').click(function () {

                    let kode_buku = $('#kode_buku').val();
                    let judul = $('#judul').val();
                    let tahun_terbit = $('#tahun_terbit').val();
                    let jumlah = $('#jumlah').val();
                    let pengarang_id = $('#pengarang_id').val();
                    let penerbit_id = $('#penerbit_id').val();
                    let rak_kode_rak = $('#rak_kode_rak').val();
                    let ver = $('#ver').val();

                    // Proses tambah buku
                    if (
                        kode_buku != "" &&
                        judul != "" &&
                        tahun_terbit != "" &&
                        jumlah != "" &&
                        pengarang_id != "" &&
                        penerbit_id != "" &&
                        rak_kode_rak != "" &&
                        ver == "0"
                    ) {

                        $.ajax({
                            url: "/buku/tambah",
                            type: "POST",
                            data: {
                                _token: $("#csrf").val(),
                                kode_buku: kode_buku,
                                judul: judul,
                                tahun_terbit: tahun_terbit,
                                jumlah: jumlah,
                                pengarang_id: pengarang_id,
                                penerbit_id: penerbit_id,
                                rak_kode_rak: rak_kode_rak
                            },

                            success: function (data) {
                                alert('Sukses');
                                window.location = "/buku";
                            },

                            error: function (response) {
                                let data = response.responseJSON.error;

                                $.each(data, function (key, value) {
                                    alert(value);
                                });

                                /* Kosongkan semua input
                                $('#kode_buku').val("");
                                $('#judul').val("");
                                $('#tahun_terbit').val("");
                                $('#jumlah').val("");
                                $('#pengarang_id').val("");
                                $('#penerbit_id').val("");
                                $('#rak_kode_rak').val("");*/
                            }
                        });

                    }

                    // Proses edit buku
                    else if (
                        kode_buku != "" &&
                        judul != "" &&
                        tahun_terbit != "" &&
                        jumlah != "" &&
                        pengarang_id != "" &&
                        penerbit_id != "" &&
                        rak_kode_rak != "" &&
                        ver == "1"
                    ) {

                        $.ajax({
                            url: "/buku/edit-buku",
                            type: "POST",
                            data: {
                                _token: $("#csrf").val(),
                                kode_buku: kode_buku,
                                judul: judul,
                                tahun_terbit: tahun_terbit,
                                jumlah: jumlah,
                                pengarang_id: pengarang_id,
                                penerbit_id: penerbit_id,
                                rak_kode_rak: rak_kode_rak
                            },

                            success: function (data) {
                                alert('Sukses');
                                window.location = "/buku";
                            },

                            error: function (response) {
                                console.log('Error:', response);
                            }
                        });

                    }

                    else {
                        alert('Lengkapi isian data !');
                    }

                });

                // Menampilkan data buku yang akan diedit
                $('body').on('click', '.editCustomer', function () {
                    var id = $(this).data('id');

                    $.ajax({
                        url: "/buku/edit/" + id,
                        type: "GET",
                        dataType: 'json',
                        success: function (data) {
                            console.log(data);

                            $('#addTodoModal').modal('show');
                            $('#tambah_bukus').html('Edit');
                            $('#ver').val("1");

                            $('.modal-title').html('Edit Buku');

                            $('#kode_buku').prop('readonly', false);

                            $('#kode_buku').val(data.data.kode_buku);
                            $('#judul').val(data.data.judul);
                            $('#tahun_terbit').val(data.data.tahun_terbit);
                            $('#jumlah').val(data.data.jumlah);
                            $('#pengarang_id').val(data.data.pengarang_id);
                            $('#penerbit_id').val(data.data.penerbit_id);
                            $('#rak_kode_rak').val(data.data.rak_kode_rak);
                        },
                        error: function (response) {
                            console.log('Error:', response);
                            alert('Gagal mengambil data buku');
                        }
                    });
                });

                // Proses hapus buku

                $('body').on('click', '.deleteCustomer', function () {
                    var id = $(this).data('id');

                    if (confirm("Apakah Anda yakin ingin menghapus buku ini?")) {
                        $.ajax({
                            type: "DELETE",
                            url: "/buku/delete/" + id,
                            data: {
                                _token: $("#csrf").val(),
                            },
                            success: function (data) {
                                alert('Buku berhasil dihapus');
                                window.location = "/buku";
                            },
                            error: function (data) {
                                console.log('Error:', data);
                                alert('Data buku gagal dihapus');
                            }
                        });
                    }
                });


            });

        </script>
    @endpush


@endsection