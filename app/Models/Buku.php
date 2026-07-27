<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';
    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'isbn', 'judul_buku', 'penulis', 'penerbit',
        'tahun_terbit', 'kategori', 'stok',
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'id_buku', 'id_buku');
    }
}
