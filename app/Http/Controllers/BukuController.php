<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;
use Response;

class BukuController extends Controller
{
    public function index()
    {
        // View awal buku
        $buku = DB::table('bukus')->get();

        return view('buku.buku', ['buku' => $buku]);
    }

    // Tambah data buku

    public function store(Request $request)
    {
        // Tambah data
        $message = [
            'kode_buku.unique' => 'Kode Buku Sudah ada',
            'judul.unique' => 'Judul Buku Sudah ada',
            'kode_buku.required' => 'Kode Buku wajib diisi',
            'judul.required' => 'Judul Buku wajib diisi',
            'tahun_terbit.required' => 'Tahun Terbit wajib diisi',
            'jumlah.required' => 'Jumlah Buku wajib diisi',
            'pengarang_id.required' => 'Pengarang ID wajib diisi',
            'penerbit_id.required' => 'Penerbit ID wajib diisi',
            'rak_kode_rak.required' => 'Rak Kode Rak wajib diisi'
        ];

        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'kode_buku' => 'required|unique:bukus,kode_buku',
                'judul' => 'required|unique:bukus,judul',
                'tahun_terbit' => 'required',
                'jumlah' => 'required',
                'pengarang_id' => 'required',
                'penerbit_id' => 'required',
                'rak_kode_rak' => 'required',
            ], $message);

            if ($validator->passes()) {
                DB::table('bukus')->insert([
                    'kode_buku' => $request->kode_buku,
                    'judul' => $request->judul,
                    'tahun_terbit' => $request->tahun_terbit,
                    'jumlah' => $request->jumlah,
                    'pengarang_id' => $request->pengarang_id,
                    'penerbit_id' => $request->penerbit_id,
                    'rak_kode_rak' => $request->rak_kode_rak,
                ]);

                return response()->json([
                    'success' => 'Added new records.'
                ]);
            } else {
                return response()->json([
                    'error' => $validator->errors()->all()
                ], 422);
            }
        }
    }


    // Menampilkan data buku untuk diedit
    public function edit($id)
    {
        $buku = DB::table('bukus')
            ->where('kode_buku', $id)
            ->first();

        return response()->json(['data' => $buku]);
    }

    // Proses update buku
    public function update(Request $request)
    {
        try {
            $ubah = DB::table('bukus')
                ->where('kode_buku', $request->kode_buku)
                ->update([
                    'judul' => $request->judul,
                    'tahun_terbit' => $request->tahun_terbit,
                    'jumlah' => $request->jumlah,
                    'pengarang_id' => $request->pengarang_id,
                    'penerbit_id' => $request->penerbit_id,
                    'rak_kode_rak' => $request->rak_kode_rak,
                ]);

            return response()->json(['data' => $ubah], 200);

        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Proses hapus buku
    public function destroy($id)
    {
        $hapus = DB::table('bukus')
            ->where('kode_buku', $id)
            ->delete();

        return response()->json(['data' => $hapus], 200);
    }
}
