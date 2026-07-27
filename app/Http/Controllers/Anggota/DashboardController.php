<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $anggota = Anggota::where('email', $user->email)->first();

        $peminjamanAktif = 0;
        $peminjamanPending = collect();
        $riwayatPeminjaman = collect();

        if ($anggota) {
            // Hitung peminjaman aktif (sudah disetujui)
            $peminjamanAktif = $anggota->peminjamans()
                ->where('status', 'dipinjam')
                ->where('approval_status', 'approved')
                ->count();
            
            // Ambil peminjaman yang menunggu approval
            $peminjamanPending = $anggota->peminjamans()
                ->with('buku')
                ->where('approval_status', 'pending')
                ->orderByDesc('tanggal_pinjam')
                ->get();
            
            // Ambil riwayat peminjaman (sudah disetujui atau ditolak)
            $riwayatPeminjaman = $anggota->peminjamans()
                ->with('buku')
                ->whereIn('approval_status', ['approved', 'rejected'])
                ->orderByDesc('tanggal_pinjam')
                ->get();
        }

        return view('anggota.dashboard', compact('anggota', 'peminjamanAktif', 'peminjamanPending', 'riwayatPeminjaman'));
    }
}