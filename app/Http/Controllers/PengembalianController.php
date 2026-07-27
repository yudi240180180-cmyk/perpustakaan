<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    const DENDA_PER_HARI = 1000;

    public function index()
    {
        $pengembalians = Pengembalian::with(['peminjaman.buku', 'peminjaman.anggota'])
            ->orderByDesc('tanggal_pengembalian')
            ->paginate(10);

        return view('pengembalian.index', compact('pengembalians'));
    }

    public function create()
    {
        // Hanya peminjaman yang berstatus "dipinjam" yang bisa dikembalikan
        $peminjamans = Peminjaman::with(['buku', 'anggota'])
            ->where('status', 'dipinjam')
            ->orderBy('tanggal_kembali')
            ->get();

        return view('pengembalian.create', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_peminjaman' => 'required|exists:peminjamans,id_peminjaman',
            'tanggal_pengembalian' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $peminjaman = Peminjaman::where('id_peminjaman', $validated['id_peminjaman'])->lockForUpdate()->first();

            $tglKembaliSeharusnya = Carbon::parse($peminjaman->tanggal_kembali);
            $tglPengembalianAktual = Carbon::parse($validated['tanggal_pengembalian']);

            $terlambatHari = $tglPengembalianAktual->gt($tglKembaliSeharusnya)
                ? $tglKembaliSeharusnya->diffInDays($tglPengembalianAktual)
                : 0;

            $denda = $terlambatHari * self::DENDA_PER_HARI;

            Pengembalian::create([
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'tanggal_pengembalian' => $validated['tanggal_pengembalian'],
                'jumlah_denda' => $denda,
            ]);

            $peminjaman->update(['status' => 'dikembalikan']);

            // Tambah stok buku kembali
            $peminjaman->buku()->increment('stok');
        });

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dicatat, stok buku otomatis bertambah.');
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.buku', 'peminjaman.anggota']);
        return view('pengembalian.show', compact('pengembalian'));
    }
}