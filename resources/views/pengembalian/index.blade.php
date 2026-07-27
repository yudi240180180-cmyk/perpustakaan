<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Pengembalian
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('pengembalian.create') }}" class="btn btn-primary">+ Catat Pengembalian</a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Kembali (Seharusnya)</th>
                            <th>Tgl Pengembalian (Aktual)</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengembalians as $p)
                            <tr>
                                <td>{{ $p->id_pengembalian }}</td>
                                <td>{{ $p->peminjaman->anggota->nama_anggota }}</td>
                                <td>{{ $p->peminjaman->buku->judul_buku }}</td>
                                <td>{{ $p->peminjaman->tanggal_kembali->format('d-m-Y') }}</td>
                                <td>{{ $p->tanggal_pengembalian->format('d-m-Y') }}</td>
                                <td>
                                    @if ($p->jumlah_denda > 0)
                                        <span class="badge bg-danger">Rp {{ number_format($p->jumlah_denda, 0, ',', '.') }}</span>
                                    @else
                                        <span class="badge bg-success">Tidak ada denda</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('pengembalian.show', $p->id_pengembalian) }}" class="btn btn-sm btn-info">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Belum ada data pengembalian.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $pengembalians->links() }}
            </div>
        </div>
    </div>
</x-app-layout>