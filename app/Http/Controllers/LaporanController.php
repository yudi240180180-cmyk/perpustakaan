<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    // ==== LAPORAN DATA BUKU ====
    public function buku()
    {
        $bukus = Buku::orderBy('judul_buku')->get();
        return view('laporan.buku', compact('bukus'));
    }

    public function bukuPdf()
    {
        $bukus = Buku::orderBy('judul_buku')->get();
        $pdf = Pdf::loadView('laporan.buku_pdf', compact('bukus'));
        return $pdf->download('laporan-data-buku.pdf');
    }

    // ==== LAPORAN DATA ANGGOTA ====
    public function anggota()
    {
        $anggotas = Anggota::orderBy('nama_anggota')->get();
        return view('laporan.anggota', compact('anggotas'));
    }

    public function anggotaPdf()
    {
        $anggotas = Anggota::orderBy('nama_anggota')->get();
        $pdf = Pdf::loadView('laporan.anggota_pdf', compact('anggotas'));
        return $pdf->download('laporan-data-anggota.pdf');
    }

    // ==== LAPORAN PEMINJAMAN ====
    public function peminjaman()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])->orderByDesc('tanggal_pinjam')->get();
        return view('laporan.peminjaman', compact('peminjamans'));
    }

    public function peminjamanPdf()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])->orderByDesc('tanggal_pinjam')->get();
        $pdf = Pdf::loadView('laporan.peminjaman_pdf', compact('peminjamans'));
        return $pdf->download('laporan-peminjaman.pdf');
    }

    // ==== LAPORAN PENGEMBALIAN ====
    public function pengembalian()
    {
        $pengembalians = Pengembalian::with(['peminjaman.buku', 'peminjaman.anggota'])->orderByDesc('tanggal_pengembalian')->get();
        return view('laporan.pengembalian', compact('pengembalians'));
    }

    public function pengembalianPdf()
    {
        $pengembalians = Pengembalian::with(['peminjaman.buku', 'peminjaman.anggota'])->orderByDesc('tanggal_pengembalian')->get();
        $pdf = Pdf::loadView('laporan.pengembalian_pdf', compact('pengembalians'));
        return $pdf->download('laporan-pengembalian.pdf');
    }
}