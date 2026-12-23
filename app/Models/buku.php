<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'kode_buku',
        'judul',
        'tahun_terbit',
        'jumlah',
        'pengarang_id',
        'penerbit_id',
        'rak_kode_rak'
    ];

    // Relasi buku dengan pengarang
    public function pengarang(): BelongsTo
    {
        return $this->belongsTo(Pengarang::class);
    }
}
