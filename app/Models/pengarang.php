<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengarang extends Model
{
    protected $table = 'pengarangs';

    protected $fillable = [
        'id',
        'nama',
        'kebangsaan',
        'biodata',
    ];

    // Relasi: Satu pengarang bisa menulis banyak buku
    public function buku(): HasMany
    {
        return $this->hasMany(Buku::class, 'pengarang_id', 'id');
    }
}
