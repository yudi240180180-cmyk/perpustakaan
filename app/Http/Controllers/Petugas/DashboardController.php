<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->where('approval_status', 'approved')->count();
        $terlambat = Peminjaman::where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', Carbon::today())
            ->count();

        // Ambil peminjaman yang menunggu approval
        $peminjamanPending = Peminjaman::with(['buku', 'anggota'])
            ->where('approval_status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        $aktivitasTerbaru = Peminjaman::with(['buku', 'anggota'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'totalBuku', 'peminjamanAktif', 'terlambat', 'aktivitasTerbaru', 'peminjamanPending'
        ));
    }
}