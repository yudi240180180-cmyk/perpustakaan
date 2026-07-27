<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_anggota', 'id_buku', 'tanggal_pinjam',
        'tanggal_kembali', 'status', 'approval_status',
        'rejection_reason', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'approved_at' => 'datetime',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    // Scope untuk mendapatkan peminjaman yang menunggu approval
    public function scopePending($query)
    {
        return $query->where('approval_status', 'pending');
    }

    // Scope untuk mendapatkan peminjaman yang sudah disetujui
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    // Scope untuk mendapatkan peminjaman yang ditolak
    public function scopeRejected($query)
    {
        return $query->where('approval_status', 'rejected');
    }
}
