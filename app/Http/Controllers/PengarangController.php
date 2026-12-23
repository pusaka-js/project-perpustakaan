<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengarang;
use Validator;

class PengarangController extends Controller
{
    // Menampilkan data pengarang
    public function index()
    {
        $pengarang = Pengarang::all();

        return view('pengarang.pengarang', ['post' => $pengarang]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|unique:pengarangs,id',
            'nama' => 'required|unique:pengarangs,nama',
            'kebangsaan' => 'nullable',
            'biodata' => 'nullable'
        ], [
            'id.unique' => 'ID pengarang sudah digunakan!',
            'nama.unique' => 'Nama pengarang sudah ada!'
        ]);

        Pengarang::create([
            'id' => $request->id,
            'nama' => $request->nama,
            'kebangsaan' => $request->kebangsaan,
            'biodata' => $request->biodata
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Data pengarang berhasil ditambahkan!'
        ]);
    }

    public function edit($id)
    {
        $data = Pengarang::findOrFail($id);

        return response()->json($data);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:pengarangs,id',
            'nama' => 'required|unique:pengarangs,nama,' . $request->id . ',id',
            'kebangsaan' => 'nullable',
            'biodata' => 'nullable'
        ], [
            'nama.unique' => 'Nama pengarang sudah ada!'
        ]);

        $data = Pengarang::findOrFail($request->id);

        $data->update([
            'nama' => $request->nama,
            'kebangsaan' => $request->kebangsaan,
            'biodata' => $request->biodata
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data pengarang berhasil diubah!'
        ]);
    }

    // Proses hapus pengarang
    public function destroy($id)
    {
        $pengarang = Pengarang::findOrFail($id);

        $pengarang->delete();

        return response()->json([
            'data' => 1
        ], 200);
    }
}
