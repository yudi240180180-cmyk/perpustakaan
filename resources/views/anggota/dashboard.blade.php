<x-app-layout>
    <x-slot name="header">
        Dashboard Anggota
    </x-slot>

    <div class="welcome-banner">
        <h3>Selamat datang, {{ auth()->user()->name }} 👋</h3>
        <p>Berikut ringkasan aktivitas peminjaman kamu.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card-v2">
                <div class="stat-card-v2__icon stat-card-v2__icon--amber">
                    <i class="bi bi-journal-arrow-up"></i>
                </div>
                <div>
                    <div class="stat-card-v2__value">{{ $peminjamanAktif }}</div>
                    <div class="stat-card-v2__label">Peminjaman Aktif</div>
                </div>
            </div>
        </div>
    </div>

    @if($peminjamanPending->count() > 0)
        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Peminjaman Menunggu Konfirmasi</strong>
            <p class="mb-0 mt-2">Anda memiliki {{ $peminjamanPending->count() }} peminjaman yang sedang menunggu konfirmasi dari Admin/Petugas. Silakan tunggu notifikasi untuk status peminjaman Anda.</p>
        </div>

        <div class="card-surface p-4 mb-4">
            <h6 class="text-muted mb-3 fw-semibold">PEMINJAMAN MENUNGGU KONFIRMASI</h6>
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peminjamanPending as $p)
                        <tr>
                            <td>{{ $p->buku->judul_buku }}</td>
                            <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td>
                            <td>{{ $p->tanggal_kembali->format('d-m-Y') }}</td>
                            <td>
                                <span class="badge bg-secondary">Menunggu Konfirmasi</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="card-surface p-4">
        <h6 class="text-muted mb-3 fw-semibold">RIWAYAT PEMINJAMAN</h6>
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status Approval</th><th>Status Peminjaman</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatPeminjaman as $p)
                    <tr>
                        <td>{{ $p->buku->judul_buku }}</td>
                        <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td>
                        <td>{{ $p->tanggal_kembali->format('d-m-Y') }}</td>
                        <td>
                            @if ($p->approval_status === 'approved')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Peminjaman Dikonfirmasi
                                </span>
                                <div class="small text-muted mt-1">Silahkan ambil fisik buku ke petugas</div>
                            @elseif ($p->approval_status === 'rejected')
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle"></i> Peminjaman Ditolak
                                </span>
                                @if($p->rejection_reason)
                                    <div class="small text-muted mt-1">Alasan: {{ $p->rejection_reason }}</div>
                                @endif
                            @else
                                <span class="badge bg-secondary">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if ($p->status === 'dipinjam')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @elseif ($p->status === 'dikembalikan')
                                <span class="badge bg-success">Dikembalikan</span>
                            @else
                                <span class="badge bg-danger">Terlambat</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>