<x-app-layout>
    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    <div class="welcome-banner">
        <h3>Selamat datang, {{ auth()->user()->name }} 👋</h3>
        <p>Berikut ringkasan aktivitas perpustakaan hari ini.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card-v2">
                <div class="stat-card-v2__icon stat-card-v2__icon--indigo">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <div class="stat-card-v2__value">{{ $totalBuku }}</div>
                    <div class="stat-card-v2__label">Total Buku</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-v2">
                <div class="stat-card-v2__icon stat-card-v2__icon--green">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="stat-card-v2__value">{{ $totalAnggota }}</div>
                    <div class="stat-card-v2__label">Total Anggota</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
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
        <div class="col-md-3">
            <div class="stat-card-v2">
                <div class="stat-card-v2__icon stat-card-v2__icon--red">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div>
                    <div class="stat-card-v2__value">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
                    <div class="stat-card-v2__label">Total Denda Terkumpul</div>
                </div>
            </div>
        </div>
    </div>

    @if($peminjamanPending->count() > 0)
        <div class="alert alert-warning mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>{{ $peminjamanPending->count() }} Peminjaman Menunggu Konfirmasi</strong>
            <p class="mb-0 mt-2">Ada peminjaman yang belum dikonfirmasi oleh Admin/Petugas. Silakan review dan setujui atau tolak peminjaman tersebut.</p>
        </div>

        <div class="card-surface p-4 mb-4">
            <h6 class="text-muted mb-3 fw-semibold">PEMINJAMAN MENUNGGU KONFIRMASI</h6>
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjamanPending as $p)
                            <tr>
                                <td><strong>{{ $p->anggota->nama_anggota }}</strong></td>
                                <td>{{ $p->buku->judul_buku }}</td>
                                <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td>
                                <td>{{ $p->tanggal_kembali->format('d-m-Y') }}</td>
                                <td>
                                    <form action="{{ route('peminjaman.approve', $p->id_peminjaman) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Setujui Peminjaman">
                                            <i class="bi bi-check-circle"></i> Setujui
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $p->id_peminjaman }}" title="Tolak Peminjaman">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>

                                    <!-- Modal Tolak -->
                                    <div class="modal fade" id="rejectModal{{ $p->id_peminjaman }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Tolak Peminjaman</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('peminjaman.reject', $p->id_peminjaman) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <p class="mb-3"><strong>Anggota:</strong> {{ $p->anggota->nama_anggota }}</p>
                                                        <p class="mb-3"><strong>Buku:</strong> {{ $p->buku->judul_buku }}</p>
                                                        <div class="mb-3">
                                                            <label class="form-label">Alasan Penolakan</label>
                                                            <textarea class="form-control @error('rejection_reason') is-invalid @enderror" name="rejection_reason" rows="3" placeholder="Jelaskan alasan penolakan peminjaman..." required></textarea>
                                                            @error('rejection_reason')
                                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card-surface p-4">
        <h6 class="text-muted mb-3 fw-semibold">AKTIVITAS PEMINJAMAN TERBARU</h6>

        @forelse ($aktivitasTerbaru as $item)
            <div class="activity-item">
                <div class="activity-item__icon">
                    <i class="bi bi-journal-arrow-up"></i>
                </div>
                <div>
                    <div class="activity-item__title">{{ $item->anggota->nama_anggota }}</div>
                    <div class="activity-item__subtitle">meminjam "{{ $item->buku->judul_buku }}"</div>
                </div>
                <div class="activity-item__time">{{ $item->tanggal_pinjam->format('d M Y') }}</div>
            </div>
        @empty
            <p class="text-muted text-center py-3 mb-0">Belum ada aktivitas peminjaman.</p>
        @endforelse
    </div>
</x-app-layout>