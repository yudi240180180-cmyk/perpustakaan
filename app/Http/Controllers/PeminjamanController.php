<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('cari');

        $peminjamans = Peminjaman::with(['buku', 'anggota'])
            ->when($keyword, function ($query, $keyword) {
                $query->whereHas('anggota', function ($q) use ($keyword) {
                    $q->where('nama_anggota', 'like', "%{$keyword}%");
                })->orWhereHas('buku', function ($q) use ($keyword) {
                    $q->where('judul_buku', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('tanggal_pinjam')
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjamans', 'keyword'));
    }

    public function create()
    {
        $bukus = Buku::where('stok', '>', 0)->orderBy('judul_buku')->get();
        $anggotas = Anggota::orderBy('nama_anggota')->get();

        return view('peminjaman.create', compact('bukus', 'anggotas'));
    }

    public function store(Request $request)
    {
        // 1. JALUR FORM KATALOG ANGGOTA (Jika request datang dari tombol pinjam katalog)
        if ($request->has('buku_id')) {
            $user = Auth::user();
            
            // Cari data id_anggota di tabel anggotas berdasarkan email user yang sedang login
            $anggota = Anggota::where('email', $user->email)->first();

            if (!$anggota) {
                return redirect()->back()->with('error', 'Profil Anggota Anda belum terdaftar lengkap di sistem. Silakan hubungi admin.');
            }

            $id_buku = $request->input('buku_id');
            $id_anggota = $anggota->id_anggota;
            $tanggal_pinjam = now()->toDateString();
            $tanggal_kembali = now()->addDays(7)->toDateString(); // Default pinjam 7 hari
            $is_anggota_route = true;
        } 
        // 2. JALUR INPUT FORM ADMIN / PETUGAS
        else {
            $validated = $request->validate([
                'id_anggota' => 'required|exists:anggotas,id_anggota',
                'id_buku' => 'required|exists:bukus,id_buku',
                'tanggal_pinjam' => 'required|date',
                'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            ]);

            $id_buku = $validated['id_buku'];
            $id_anggota = $validated['id_anggota'];
            $tanggal_pinjam = $validated['tanggal_pinjam'];
            $tanggal_kembali = $validated['validated'];
            $tanggal_kembali = $validated['tanggal_kembali'];
            $is_anggota_route = false;
        }

        // 3. PROSES TRANSAKSI DATABASE (Berlaku untuk Admin maupun Anggota)
        try {
            DB::transaction(function () use ($id_buku, $id_anggota, $tanggal_pinjam, $tanggal_kembali) {
                $buku = Buku::where('id_buku', $id_buku)->lockForUpdate()->first();

                if (!$buku || $buku->stok < 1) {
                    throw new \Exception('Stok buku tidak mencukupi.');
                }

                Peminjaman::create([
                    'id_anggota' => $id_anggota,
                    'id_buku' => $id_buku,
                    'tanggal_pinjam' => $tanggal_pinjam,
                    'tanggal_kembali' => $tanggal_kembali,
                    'status' => 'dipinjam',
                ]);

                $buku->decrement('stok');
            });
        } catch (\Exception $e) {
            if ($is_anggota_route) {
                return redirect()->back()->with('error', 'Gagal meminjam: ' . $e->getMessage());
            }
            abort(422, $e->getMessage());
        }

        // 4. PENGALIHAN HALAMAN BERDASARKAN SIAPA YANG MENGAKSES
        if ($is_anggota_route) {
            return redirect()->back()->with('success', 'Buku berhasil dipinjam! Silakan ambil fisik buku ke petugas.');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat, stok buku otomatis berkurang.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['buku', 'anggota']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Setujui peminjaman (untuk Admin/Petugas)
     */
    public function approve(Peminjaman $peminjaman)
    {
        // Cek apakah user adalah admin atau petugas
        if (!in_array(Auth::user()->role, ['admin', 'petugas'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengkonfirmasi peminjaman.');
        }

        try {
            DB::transaction(function () use ($peminjaman) {
                // Update status approval
                $peminjaman->update([
                    'approval_status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                ]);
            });

            return redirect()->back()->with('success', 'Peminjaman berhasil dikonfirmasi. Anggota telah diberitahu.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengkonfirmasi peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Tolak peminjaman (untuk Admin/Petugas)
     */
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        // Cek apakah user adalah admin atau petugas
        if (!in_array(Auth::user()->role, ['admin', 'petugas'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menolak peminjaman.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|min:5',
        ]);

        try {
            DB::transaction(function () use ($peminjaman, $request) {
                // Kembalikan stok buku karena peminjaman ditolak
                $peminjaman->buku->increment('stok');

                // Update status approval
                $peminjaman->update([
                    'approval_status' => 'rejected',
                    'rejection_reason' => $request->input('rejection_reason'),
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                ]);
            });

            return redirect()->back()->with('success', 'Peminjaman berhasil ditolak dan stok buku telah dikembalikan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menolak peminjaman: ' . $e->getMessage());
        }
    }
}