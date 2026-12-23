{{-- @extends('layout.master')

@section('content')
<div class="container-fluid">



    <!-- @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif -->

    <form action="{{ route('pengembalian.proses') }}" method="POST">
        @csrf


        <div class="card shadow mb-4">


            <div class="card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Cari Nama Mahasiswa</label>
                            <input type="text" id="carimhs" class="form-control" placeholder="Ketik nama mahasiswa...">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>NIM</label>
                            <input type="text" id="nim" name="nim" class="form-control" placeholder="NIM mahasiswa"
                                readonly>
                        </div>
                    </div>

                </div>
            </div>
        </div>



        <div class="card shadow mb-4" id="daftar_buku" style="display: none;">

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Daftar Buku yang Sedang Dipinjam
                </h6>
            </div>

            <div class="card-body">

                <div class="form-group">
                    <label>Cari Buku yang Dikembalikan</label>
                    <input type="text" id="filter_buku" class="form-control" placeholder="Cari judul buku...">
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Pilih</th>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Kode Buku</th>
                                <th>Jumlah Masih Dipinjam</th>
                                <th>Jumlah Dikembalikan</th>
                            </tr>
                        </thead>

                        <tbody id="tabel_buku">
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i>
                    Proses Pengembalian
                </button>

            </div>
        </div>

    </form>
</div>--}}
@extends('layout.master')

@section('content')
    <div class="container-fluid">



        <!-- @if(session('success'))
                                                                                <div class="alert alert-success">
                                                                                    {{ session('success') }}
                                                                                </div>
                                                                            @endif -->

        <form action="{{ route('pengembalian.proses') }}" method="POST">
            @csrf

            <div class="row">

                <!-- Cari Mahasiswa -->
                <div class="col-lg-6 mb-4">
                    <div class="card bg-light text-black shadow">
                        <div class="card-body">
                            Cari Mahasiswa

                            <input type="text" class="form-control form-control-user" id="carimhs" name="carimhs"
                                placeholder="Cari Mahasiswa..." aria-label="Search">

                            <input type="hidden" id="csrf" value="{{ csrf_token() }}">
                        </div>
                    </div>
                </div>

                <!-- NIM -->
                <div class="col-lg-6 mb-4">
                    <div class="card bg-light text-black shadow">
                        <div class="card-body">
                            NIM

                            <input type="text" class="form-control form-control-user" id="nim" name="nim" placeholder="NIM"
                                value="" readonly>
                        </div>
                    </div>
                </div>

                <!-- Status Peminjaman -->
                <div class="col-lg-6 mb-2">
                    <div class="card bg-success text-white shadow">
                        <div class="card-body">
                            Status Peminjaman

                            <div class="text-white-50 small" id="status_peminjaman">
                                Tepat Waktu/Tidak
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Tampil Peminjaman -->
                    <div class="mt-2 mb-3" id="tombol_tampil" style="display: none;">
                        <button type="button" class="btn btn-success" id="tambah">
                            Tampil Peminjaman
                        </button>
                    </div>
                </div>
            </div>





            <div class="card shadow mb-4" id="daftar_buku" style="display: none;">

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nomor</th>
                                    <th>ID</th>
                                    <th>Kode Buku</th>
                                    <th>Nama Buku</th>
                                    <th>Jumlah Dipinjam</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Terlambat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="tabel_buku">
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn btn-success">
                        {{-- <i class="fas fa-check"></i>--}}
                        Kembalikan
                    </button>

                </div>
            </div>


        </form>
    </div>

    @push('page-script')
        <script>
            $(document).ready(function () {


                // Pencarian judul buku pada tabel
                // $("#filter_buku").on("keyup", function () {
                //     let cari = $(this).val().toLowerCase();

                //     $("#tabel_buku tr").filter(function () {
                //         $(this).toggle(
                //             $(this).text().toLowerCase().indexOf(cari) > -1
                //         );
                //     });
                // });


                // Autocomplete nama mahasiswa
                $("#carimhs").autocomplete({
                    source: function (request, response) {
                        $.ajax({
                            url: "{{ route('peminjam.cari') }}",
                            type: "POST",
                            dataType: "json",
                            data: {
                                _token: $("#csrf").val(),
                                search: request.term
                            },
                            success: function (data) {
                                response(data);
                            },
                            error: function (xhr) {
                                console.log("Autocomplete error:", xhr.responseText);
                            }
                        });
                    },

                    select: function (event, ui) {
                        $("#carimhs").val(ui.item.label);
                        $("#nim").val(ui.item.value);

                        // Tampilkan tombol setelah mahasiswa dipilih
                        $("#tombol_tampil").show();
                        // Sembunyikan daftar buku sebelum tombol diklik
                        $("#daftar_buku").hide();

                        // Ambil buku setelah mahasiswa dipilih
                        //tampilkanBuku(ui.item.value);

                        return false;
                    }
                });
                $("#tambah").on("click", function () {
                    let nim = $("#nim").val();

                    if (nim != "") {
                        tampilkanBuku(nim);
                    } else {
                        alert("Pilih mahasiswa terlebih dahulu!");
                    }
                });

                // Menampilkan buku berdasarkan NIM
                function tampilkanBuku(nim) {

                    $.ajax({
                        url: "{{ route('pengembalian.buku') }}",
                        type: "POST",
                        dataType: "json",
                        data: {
                            _token: "{{ csrf_token() }}",
                            nim: nim
                        },

                        success: function (data) {
                            $("#tabel_buku").empty();
                            $("#daftar_buku").show();

                            if (data.length === 0) {
                                $("#tabel_buku").append(
                                    '<tr><td colspan="8" class="text-center">' +
                                    'Mahasiswa tidak memiliki buku yang sedang dipinjam.' +
                                    '</td></tr>'
                                );
                                return;
                            }

                            {{--$.each(data, function (index, buku) {

                                        let pilihan = '';

                                        // Otomatis memilih jumlah maksimal yang masih dipinjam
                                        for (let i = 1; i <= buku.jumlah; i++) {
                                            pilihan += '<option value="' + i + '"' +
                                                (i == buku.jumlah ? ' selected' : '') +
                                                '>' + i + '</option>';
                                        }

                                        $("#tabel_buku").append(
                                            '<tr>' +

                                            // Checkbox untuk memilih buku
                                            '<td>' +
                                            '<input type="checkbox" name="items[' + index + '][pilih]" value="1">' +
                                            '</td>' +

                                            '<td>' + (index + 1) + '</td>' +
                                            '<td>' + $('<div>').text(buku.judul).html() + '</td>' +
                                            '<td>' + $('<div>').text(buku.kode_buku).html() + '</td>' +
                                            '<td>' + buku.jumlah + '</td>' +
                                            '<td>' +
                                            '<input type="hidden" name="items[' + index + '][pinjam_id]" value="' + buku.pinjam_id + '">' +
                                            '<input type="hidden" name="items[' + index + '][kode_buku]" value="' + $('<div>').text(buku.kode_buku).html() + '">' +
                                            '<select name="items[' + index + '][jumlah]" class="form-control">' +
                                            pilihan +
                                            '</select>' +
                                            '</td>' +
                                            '</tr>'
                                        );
                                    }); --}}


                            $.each(data, function (index, buku) {

                                let pilihan = '';

                                // Pilihan jumlah buku yang dikembalikan
                                for (let i = 1; i <= buku.jumlah; i++) {
                                    pilihan += '<option value="' + i + '"' +
                                        (i == buku.jumlah ? ' selected' : '') +
                                        '>' + i + '</option>';
                                }

                                // Menghitung keterlambatan
                                let tanggalKembali = new Date(buku.tanggal_kembali);
                                let tanggalSekarang = new Date();

                                tanggalKembali.setHours(0, 0, 0, 0);
                                tanggalSekarang.setHours(0, 0, 0, 0);

                                let miliday = 24 * 60 * 60 * 1000;

                                let telat = Math.floor(
                                    (tanggalSekarang - tanggalKembali) / miliday
                                );

                                let informasi = '';

                                if (telat > 0) {
                                    informasi = 'Terlambat ' + telat + ' Hari';
                                } else {
                                    informasi = 'Belum Terlambat';
                                }


                                $("#tabel_buku").append(
                                    '<tr>' +

                                    // Nomor
                                    '<td><input type="text" class="form-control form-control-user" name="row[]" value="' +
                                    (index + 1) + '" readonly></td>' +

                                    // ID detail peminjaman
                                    '<td><input type="text" class="form-control form-control-user" name="id[]" value="' +
                                    buku.id + '" readonly></td>' +

                                    // Kode Buku
                                    '<td><input type="text" class="form-control form-control-user" name="kode_buku[]" value="' +
                                    buku.kode_buku + '" readonly></td>' +

                                    // Nama Buku
                                    '<td><input type="text" class="form-control form-control-user" name="judul[]" value="' +
                                    $('<div>').text(buku.judul).html() + '" readonly></td>' +

                                    // Jumlah Dipinjam
                                    '<td><input type="text" class="form-control form-control-user" name="jml_pinjam[]" value="' +
                                    buku.jumlah + '" readonly></td>' +

                                    // Tanggal Pinjam
                                    '<td><input type="text" class="form-control form-control-user" name="tanggal_pinjam[]" value="' +
                                    buku.tanggal_pinjam + '" readonly></td>' +

                                    // Terlambat
                                    '<td><input type="text" class="form-control form-control-user" name="telat[]" value="' +
                                    informasi + '" readonly></td>' +

                                    // Checkbox
                                    '<td><input type="checkbox" name="kembali[]" value="' +
                                    (index + 1) + '"></td>' +

                                    '</tr>'
                                );

                            });

                        }
                    });
                }

            });
        </script>
    @endpush

@endsection