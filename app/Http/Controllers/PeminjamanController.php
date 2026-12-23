<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Buku;
use App\Models\Pinjam;

class PeminjamanController extends Controller
{
    public function index()
    {
        $pinjam = DB::table('pinjams')->get();

        return view('pinjam.pinjam', ['pinjam' => $pinjam]);
    }

    public function aksiAutoComplete(Request $request)
    {
        //
        $search = $request->search;

        if ($search == '') {
            $cari = DB::table('mahasiswas')
                ->orderBy('nama', 'asc')
                ->select('nama', 'nim')
                ->limit(5)
                ->get();
        } else {
            $cari = DB::table('mahasiswas')
                ->orderBy('nama', 'asc')
                ->select('nama', 'nim')
                ->where('nama', 'like', '%' . $search . '%')
                ->limit(5)
                ->get();
        }

        $response = array();

        foreach ($cari as $mhs) {
            $response[] = array(
                "label" => $mhs->nama,
                "value" => $mhs->nim
            );
        }

        return response()->json($response);
    }

    public function getDataBuku(Request $request)
    {
        $search = $request->search;

        if ($search == '') {
            $buku = Buku::orderby('judul', 'asc')
                ->select('kode_buku', 'judul', 'jumlah')
                ->limit(5)
                ->get();
        } else {
            $buku = Buku::orderby('judul', 'asc')
                ->select('kode_buku', 'judul', 'jumlah')
                ->where('judul', 'like', '%' . $search . '%')
                ->limit(5)
                ->get();
        }

        $response = array();

        foreach ($buku as $buku) {
            $response[] = array(
                "value" => $buku->kode_buku,
                "label" => $buku->judul,
                "jumlah" => $buku->jumlah
            );
        }

        return response()->json($response);
    }

    public function store(Request $request)
    {
        $pinjam = Pinjam::create($request->all());

        $kode_buku = $request->input('kode_buku', []);
        $jml_pinjam = $request->input('jml_pinjam', []);
        $status = $request->input('status', []);
        $jumlah = $request->input('sisa', []);

        for ($i = 0; $i < count($kode_buku); $i++) {
            if ($kode_buku[$i] != '') {
                $pinjam->detil()->attach($kode_buku[$i], [
                    'jml_pinjam' => $jml_pinjam[$i],
                    'status' => $status[$i]
                ]);

                Buku::updateOrCreate(
                    ['kode_buku' => $kode_buku[$i]],
                    ['jumlah' => $jumlah[$i]]
                );
            }
        }

        return \redirect('/peminjaman');
    }
    public function infoPeminjaman()
    {
        $pinjam = Pinjam::with(['mahasiswa', 'detil'])->get();

        return view('pinjam.info_pinjam', [
            'pinjam' => $pinjam
        ]);
    }

}
