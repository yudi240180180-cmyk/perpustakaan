<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->where('approval_status', 'approved')->count();
        $totalDenda = Pengembalian::sum('jumlah_denda');

        // Ambil peminjaman yang menunggu approval
        $peminjamanPending = Peminjaman::with(['buku', 'anggota'])
            ->where('approval_status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        $aktivitasTerbaru = Peminjaman::with(['buku', 'anggota'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku', 'totalAnggota', 'peminjamanAktif', 'totalDenda', 'aktivitasTerbaru', 'peminjamanPending'
        ));
    }
}