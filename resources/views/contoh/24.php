@extends('contoh.tampilan')
@section('judul','AKB')
@section('content')
<ol>
    <li>Rudi Permana</li>
    <li>Sari Citra Lestari</li>
    <li>Rina Kumala Sari</li>
    <li>James Situmorang</li>
</ol>
@endsection
@extends('layout.master')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>nim</th>
                        <th>nama</th>
                        <th>tempat_lahir</th>
                        <th>tgl_lahir</th>
                        <th>prodi_id</th>
                        <th>th_masuk</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($mahasiswa as $mhs)
                    <tr>
                        <td>{{ $mhs->id }}</td>
                        <td>{{ $mhs->nim }}</td>
                        <td>{{ $mhs->nama }}</td>
                        <td>{{ $mhs->tempat_lahir }}</td>
                        <td>{{ $mhs->tgl_lahir }}</td>
                        <td>{{ $mhs->prodi_id }}</td>
                        <td>{{ $mhs->th_masuk }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });
</script>
@endsection