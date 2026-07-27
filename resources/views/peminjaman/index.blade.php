<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Peminjaman
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <form method="GET" action="{{ route('peminjaman.index') }}" class="d-flex">
                        <input type="text" name="cari" value="{{ $keyword }}" class="form-control me-2" placeholder="Cari nama anggota/judul buku...">
                        <button type="submit" class="btn btn-outline-primary">Cari</button>
                    </form>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Catat Peminjaman</a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjamans as $p)
                            <tr>
                                <td>{{ $p->id_peminjaman }}</td>
                                <td>{{ $p->anggota->nama_anggota }}</td>
                                <td>{{ $p->buku->judul_buku }}</td>
                                <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td>
                                <td>{{ $p->tanggal_kembali->format('d-m-Y') }}</td>
                                <td>
                                    @if ($p->status === 'dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @elseif ($p->status === 'dikembalikan')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-danger">Terlambat</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('peminjaman.show', $p->id_peminjaman) }}" class="btn btn-sm btn-info">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Belum ada data peminjaman.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $peminjamans->links() }}
            </div>
        </div>
    </div>
</x-app-layout>