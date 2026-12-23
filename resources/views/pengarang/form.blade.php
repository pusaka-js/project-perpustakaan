
<!-- Modal Tambah / Edit Pengarang -->
<div class="modal fade" id="addTodoModal" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Tambah Pengarang</h4>
            </div>

            <div class="modal-body">

                <input type="hidden" name="_token" id="csrf"
                    value="{{ csrf_token() }}">

                <input type="hidden" name="ver" id="ver" value="0">

                <div class="form-group">
                    <label>ID Pengarang</label>
                    <input type="text" class="form-control"
                        id="id" name="id"
                        placeholder="ID Pengarang">
                </div>

                <div class="form-group">
                    <label>Nama Pengarang</label>
                    <input type="text" class="form-control"
                        id="nama" name="nama"
                        placeholder="Nama Pengarang">
                </div>

                <div class="form-group">
                    <label>Kebangsaan</label>
                    <input type="text" class="form-control"
                        id="kebangsaan" name="kebangsaan"
                        placeholder="Kebangsaan">
                </div>

                <div class="form-group">
                    <label>Biodata</label>
                    <textarea class="form-control"
                        id="biodata" name="biodata"
                        placeholder="Biodata"></textarea>
                </div>

                <span id="taskError" class="alert-message"></span>

            </div>

            <div class="modal-footer">

                <button type="button"
                    class="btn btn-primary btn-user btn-block"
                    id="tambah_pengarang">
                    Save
                </button>

                <button type="button"
                    class="btn btn-google btn-user btn-block"
                    data-dismiss="modal">
                    Close
                </button>

            </div>

        </div>
    </div>
</div>


@push('page-script')

<script type="text/javascript">

$(document).ready(function () {

    // Menampilkan modal tambah pengarang
    $('#muncul_modal').click(function () {

        $('#addTodoModal').modal('show');

        $('#ver').val("0");

        $('.modal-title').html('Tambah Pengarang');
        $('#tambah_pengarang').html('Save');

        $('#id').val('');
        $('#id').prop('readonly', false);

        $('#nama').val('');
        $('#kebangsaan').val('');
        $('#biodata').val('');

    });


    // Proses tambah dan edit pengarang
    $('#tambah_pengarang').click(function () {

        let id = $('#id').val();
        let nama = $('#nama').val();
        let kebangsaan = $('#kebangsaan').val();
        let biodata = $('#biodata').val();
        let ver = $('#ver').val();


        // Proses tambah pengarang
        if (nama != "" && ver == "0") {

            $.ajax({

                url: "/pengarang/tambah",
                type: "POST",

                data: {
                    _token: $("#csrf").val(),
                    id: id,
                    nama: nama,
                    kebangsaan: kebangsaan,
                    biodata: biodata
                },

                success: function (data) {
                    alert(data.message);
                    window.location = "/pengarang";
                },

                error: function (xhr) {

                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function (key, value) {
                            alert(value[0]);
                        });

                    } else {
                        alert('Terjadi kesalahan saat menambahkan data!');
                    }

                }

            });

        }


        // Proses edit pengarang
        else if (nama != "" && ver == "1") {

            $.ajax({

                url: "/pengarang/edit-pengarang",
                type: "POST",

                data: {
                    _token: $("#csrf").val(),
                    id: id,
                    nama: nama,
                    kebangsaan: kebangsaan,
                    biodata: biodata
                },

                success: function (data) {
                    alert(data.message);
                    window.location = "/pengarang";
                },

                error: function (response) {
                    console.log('Error:', response);
                    alert('Data pengarang gagal diubah');
                }

            });

        }

        else {
            alert('Nama pengarang wajib diisi!');
        }

    });


    // Menampilkan data pengarang yang akan diedit
    $('body').on('click', '.editCustomer', function () {

        var id = $(this).data('id');

        $.ajax({

            url: "/pengarang/edit/" + id,
            type: "GET",
            dataType: 'json',

            success: function (data) {

                $('#addTodoModal').modal('show');

                $('#tambah_pengarang').html('Edit');
                $('#ver').val("1");

                $('.modal-title').html('Edit Pengarang');

                $('#id').val(data.id);
                $('#id').prop('readonly', true);

                $('#nama').val(data.nama);
                $('#kebangsaan').val(data.kebangsaan);
                $('#biodata').val(data.biodata);

            },

            error: function (xhr) {

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        alert(value[0]);
                    });

                } else {
                    alert('Data pengarang gagal diubah!');
                }

            }

        });

    });


    // Proses hapus pengarang
    $('body').on('click', '.deleteCustomer', function () {

        var id = $(this).data('id');

        if (confirm("Apakah Anda yakin ingin menghapus pengarang ini?")) {

            $.ajax({

                type: "DELETE",
                url: "/pengarang/delete/" + id,

                data: {
                    _token: $("#csrf").val()
                },

                success: function (data) {
                    alert('Pengarang berhasil dihapus');
                    window.location = "/pengarang";
                },

                error: function (data) {
                    console.log('Error:', data);
                    alert('Data pengarang gagal dihapus');
                }

            });

        }

    });

});

</script>

@endpush
