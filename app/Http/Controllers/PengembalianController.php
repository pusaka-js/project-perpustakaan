<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengembalianController extends Controller
{
    // Menampilkan halaman pengembalian
    public function index()
    {
        return view('pengembalian.pengembalian');
    }

    // Mengambil buku yang masih dipinjam berdasarkan NIM
    public function getBukuPinjaman(Request $request)
    {
        $request->validate([
            'nim' => 'required'
        ]);

        $data = DB::table('detil_pinjams as dp')
            ->join('pinjams as p', 'p.id', '=', 'dp.pinjam_id')
            ->join('bukus as b', 'b.kode_buku', '=', 'dp.kode_buku')
            ->where('p.nim', $request->nim)
            ->where('dp.status', 1)
            ->select(
                'dp.id',
                'dp.pinjam_id',
                'dp.kode_buku',
                'b.judul',
                'dp.jml_pinjam as jumlah',
                'p.tanggal_pinjam',
                'p.tanggal_kembali'
            )
            ->orderBy('b.judul')
            ->get();

        return response()->json($data);
    }

    // Memproses pengembalian buku
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'row' => 'required|array',
            'id' => 'required|array',
            'id.*' => 'required|integer',
            'kode_buku' => 'required|array',
            'jml_pinjam' => 'required|array',
            'kembali' => 'nullable|array',
        ]);

        $urutan = $request->input('row', []);
        $checked = $request->input('kembali', []);
        $id = $request->input('id', []);
        $kode_buku = $request->input('kode_buku', []);

        // Memastikan minimal satu checkbox dipilih
        if (empty($checked)) {
            return back()->withErrors([
                'kembali' => 'Pilih minimal satu buku yang akan dikembalikan.'
            ]);
        }

        DB::transaction(function () use (
            $request,
            $urutan,
            $checked,
            $id,
            $kode_buku
        ) {
            for ($i = 0; $i < count($urutan); $i++) {

                // Memeriksa checkbox berdasarkan nomor urut
                if (!in_array((string) ($i + 1), array_map('strval', $checked), true)) {
                    continue;
                }

                // Mengambil detail peminjaman milik mahasiswa
                $detail = DB::table('detil_pinjams as dp')
                    ->join('pinjams as p', 'p.id', '=', 'dp.pinjam_id')
                    ->where('dp.id', $id[$i])
                    ->where('dp.kode_buku', $kode_buku[$i])
                    ->where('dp.status', 1)
                    ->where('p.nim', $request->nim)
                    ->select('dp.*')
                    ->lockForUpdate()
                    ->first();

                if (!$detail) {
                    throw ValidationException::withMessages([
                        'kembali' => 'Data buku tidak ditemukan atau sudah dikembalikan.'
                    ]);
                }

                // Mengubah status menjadi 2 (sudah dikembalikan)
                DB::table('detil_pinjams')
                    ->where('id', $detail->id)
                    ->update([
                        'status' => 2,
                        'updated_at' => now()
                    ]);

                // Menambahkan stok buku sesuai jumlah yang dipinjam
                DB::table('bukus')
                    ->where('kode_buku', $detail->kode_buku)
                    ->increment('jumlah', $detail->jml_pinjam);
            }
        });

        return redirect()->route('pengembalian.index');
    }
}
