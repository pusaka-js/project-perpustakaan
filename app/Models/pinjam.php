<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Buku;

class Pinjam extends Model
{
    use HasFactory;

    protected $table = 'pinjams';

    protected $fillable = [
        'tanggal_pinjam',
        'tanggal_kembali',
        'nim',
        'pegawai_id'
    ];

    public function detil()
    {
        return $this->belongsToMany(
            Buku::class,
            'detil_pinjams',
            'pinjam_id',
            'kode_buku',
            'id',
            'kode_buku'
        )->withPivot('jml_pinjam', 'status')
         ->withTimestamps();
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}