<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    //
    public function index()
    {
        $jmlbuku=DB::table('bukus')->count();
        $jmlanggota = DB::table('mahasiswas')->count();
        return view('awal.index',['jmlbuku'=>$jmlbuku, 'anggota' => $jmlanggota]);
    }
    public function create()
    {
        $arrMhs=DB::table('mahasiswas')->get();
        return view('mahasiswa.tambah',['mahasiswa'=>$arrMhs]);
    }

    public function munculFormTambah()
    {
        return view('mahasiswa.form_tambah');
    }
    
    public function store(Request $request)
    {
    //---insert data ke table mahasiswa
        DB::table('mahasiswas')->insert([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir' => $request->tgl_lahir,
            'prodi_id' => $request->prodi_id,
            'th_masuk' => $request->th_masuk
        ]);

        return redirect('/mhs/show'); // kembali ke view utama
    }

    public function edit($id)
    {
        //ini untuk edit
        $mhs=DB::table('mahasiswas')->where('nim',$id)->get();
        return view('mahasiswa.edit_form',['mahasiswa'=>$mhs]);
    }

    public function update(Request $request,$id)
    {
        //untuk update
        DB::table('mahasiswas')->where('nim',$id)->update([
            'nama' => $request->nama_,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir' => $request->tgl_lahir,
            'prodi_id' => $request->prodi_id,
            'th_masuk' => $request->th_masuk  
        ]);
        return \redirect('/mhs/show');
    }

    public function destroy($id)
    {
        //hapus
        DB::table('mahasiswas')->where('nim',$id)->delete();
        return redirect('/mhs/show');
    }

}