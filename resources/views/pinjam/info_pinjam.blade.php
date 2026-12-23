@extends('layout.master')

@section('content')

    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">
            Info Daftar Peminjaman Buku
        </h1>

        <div class="card shadow mb-4">

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Data Peminjaman
                </h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>

                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Judul Buku</th>
                                <th>Jumlah Pinjam</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Keterangan Waktu</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($pinjam as $p)
                                @foreach ($p->detil as $b)

                                    @php
                                        $hariIni = \Carbon\Carbon::today();
                                        $tanggalKembali = \Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay();

                                        if ($b->pivot->status == 2) {
                                            $keterangan = "Sudah Dikembalikan";
                                            $warna = "bg-success text-white";
                                        } elseif ($tanggalKembali->lt($hariIni)) {
                                            $selisih = $tanggalKembali->diffInDays($hariIni);
                                            $keterangan = $selisih . " hari";
                                            $warna = "bg-danger text-white";
                                        } elseif ($tanggalKembali->equalTo($hariIni)) {
                                            $keterangan = "Hari ini";
                                            $warna = "bg-warning text-dark";
                                        } else {
                                            $selisih = $hariIni->diffInDays($tanggalKembali);
                                            $keterangan = "-" . $selisih . " hari";
                                            $warna = "bg-success text-white";
                                        }
                                    @endphp

                                    {{-- @php
                                    $hariIni = \Carbon\Carbon::today();
                                    $tanggalKembali = \Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay();

                                    if ($b->pivot->status == 2) {
                                    $keterangan = "Sudah Dikembalikan";
                                    $warna = "bg-success text-white";

                                    } elseif ($tanggalKembali->lt($hariIni)) {

                                    // Menghitung keterlambatan
                                    $selisih = $tanggalKembali->diff($hariIni);
                                    $bagian = [];

                                    if ($selisih->y > 0) {
                                    $bagian[] = $selisih->y . " tahun";
                                    }

                                    if ($selisih->m > 0) {
                                    $bagian[] = $selisih->m . " bulan";
                                    }

                                    if ($selisih->d > 0) {
                                    $bagian[] = $selisih->d . " hari";
                                    }

                                    $keterangan = "-" . implode(" ", $bagian);
                                    $warna = "bg-danger text-white";

                                    } elseif ($tanggalKembali->equalTo($hariIni)) {

                                    $keterangan = "Hari ini";
                                    $warna = "bg-warning text-dark";

                                    } else {

                                    // Menghitung sisa waktu
                                    $selisih = $hariIni->diff($tanggalKembali);
                                    $bagian = [];

                                    if ($selisih->y > 0) {
                                    $bagian[] = $selisih->y . " tahun";
                                    }

                                    if ($selisih->m > 0) {
                                    $bagian[] = $selisih->m . " bulan";
                                    }

                                    if ($selisih->d > 0) {
                                    $bagian[] = $selisih->d . " hari";
                                    }

                                    $keterangan = implode(" ", $bagian);
                                    $warna = "bg-success text-white";
                                    }
                                    @endphp --}}


                                    <tr>

                                        <td>{{ $loop->parent->iteration }}</td>
                                        <td>{{ $p->nim }}</td>
                                        <td>{{ $p->mahasiswa->nama ?? '-' }}</td>
                                        <td>{{ $b->judul }}</td>
                                        <td>{{ $b->pivot->jml_pinjam }} Buku</td>
                                        <td>{{ $p->tanggal_pinjam }}</td>
                                        <td>{{ $p->tanggal_kembali }}</td>
                                        <td class="{{ $warna }}">
                                            <strong>{{ $keterangan }}</strong>
                                        </td>
                                        <td>
                                            @if ($b->pivot->status == 1)
                                                <span class="badge badge-warning">Dipinjam</span>
                                            @else
                                                <span class="badge badge-success">Dikembalikan</span>
                                            @endif
                                        </td>
                                        <!-- <td>
                                            {{ $b->pivot->status }}
                                        </td> -->
                                    </tr>

                                @endforeach
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>
        </div>

    </div>

@endsection