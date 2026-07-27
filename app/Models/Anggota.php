<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'nama_anggota', 'jenis_kelamin', 'alamat',
        'no_telepon', 'email', 'user_id',
    ];

    public function user()
{
    return $this->belongsTo(User::class, 'id_anggota', 'id');
}

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'id_anggota', 'id_anggota');
    }
}
