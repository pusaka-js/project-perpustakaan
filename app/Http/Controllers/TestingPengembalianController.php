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
            'nim' => 'required|integer'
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
            'nim' => 'required|integer',
            'items' => 'required|array',
            'items.*.pinjam_id' => 'required|integer',
            'items.*.kode_buku' => 'required|integer',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        // Ambil hanya buku yang checkbox-nya dicentang
        $itemsDipilih = collect($request->items)
            ->filter(function ($item) {
                return isset($item['pilih']);
            });

        if ($itemsDipilih->isEmpty()) {
            return back()
                ->withErrors(['items' => 'Pilih minimal satu buku yang akan dikembalikan.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $itemsDipilih) {

            foreach ($itemsDipilih as $item) {

                // Pastikan transaksi peminjaman milik mahasiswa tersebut
                $pinjam = DB::table('pinjams')
                    ->where('id', $item['pinjam_id'])
                    ->where('nim', $request->nim)
                    ->first();

                if (!$pinjam) {
                    throw ValidationException::withMessages([
                        'items' => 'Data peminjaman tidak ditemukan.'
                    ]);
                }

                // Ambil baris buku yang masih dipinjam
                $detail = DB::table('detil_pinjams')
                    ->where('pinjam_id', $item['pinjam_id'])
                    ->where('kode_buku', $item['kode_buku'])
                    ->where('status', 1)
                    ->lockForUpdate()
                    ->first();

                if (!$detail) {
                    throw ValidationException::withMessages([
                        'items' => 'Buku tersebut sudah dikembalikan atau tidak ditemukan.'
                    ]);
                }

                $jumlahAwal = $detail->jml_pinjam;
                $jumlahKembali = (int) $item['jumlah'];

                // Pastikan jumlah pengembalian tidak melebihi jumlah pinjaman
                if ($jumlahKembali > $jumlahAwal) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah pengembalian melebihi jumlah buku yang dipinjam.'
                    ]);
                }

                $sisa = $jumlahAwal - $jumlahKembali;

                if ($sisa > 0) {
                    // Jika masih ada sisa, perbarui baris aktif
                    DB::table('detil_pinjams')
                        ->where('id', $detail->id)
                        ->update([
                            'jml_pinjam' => $sisa,
                            'updated_at' => now()
                        ]);
                } else {
                    // Jika semuanya dikembalikan, hapus baris aktif
                    DB::table('detil_pinjams')
                        ->where('id', $detail->id)
                        ->delete();
                }

                // Buat baris baru untuk jumlah buku yang dikembalikan
                DB::table('detil_pinjams')->insert([
                    'pinjam_id' => $item['pinjam_id'],
                    'kode_buku' => $item['kode_buku'],
                    'jml_pinjam' => $jumlahKembali,
                    'status' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // Tambahkan stok sesuai jumlah yang dikembalikan
                DB::table('bukus')
                    ->where('kode_buku', $item['kode_buku'])
                    ->increment('jumlah', $jumlahKembali);
            }
        });

        return redirect()
            ->route('pengembalian.index');
            // ->with('success', 'Pengembalian buku berhasil diproses.');
    }
}
