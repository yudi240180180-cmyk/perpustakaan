<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Katalog Buku
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if (session('success'))
                    <div class="alert alert-success mb-3">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger mb-3">{{ session('error') }}</div>
                @endif

                <form method="GET" action="{{ route('anggota.katalog') }}" class="d-flex mb-3">
                    <input type="text" name="cari" value="{{ $keyword }}" class="form-control me-2" placeholder="Cari judul/penulis/kategori...">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                </form>

                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th> </tr>
                    </thead>
                    <tbody>
                        @forelse ($bukus as $buku)
                            <tr>
                                <td>{{ $buku->judul_buku }}</td>
                                <td>{{ $buku->penulis }}</td>
                                <td>{{ $buku->penerbit }}</td>
                                <td>{{ $buku->tahun_terbit }}</td>
                                <td>{{ $buku->kategori }}</td>
                                <td>
                                    @if ($buku->stok > 0)
                                        <span class="badge bg-success">Tersedia ({{ $buku->stok }})</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Tersedia</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($buku->stok > 0)
                                        <form action="{{ route('peminjaman.store') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin meminjam buku ini?')">
    @csrf
    <input type="hidden" name="buku_id" value="{{ $buku->id_buku }}"> <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm">Pinjam</button>
</form>
                                    @else
                                        <button class="btn btn-sm btn-secondary opacity-50" disabled>
                                            Habis
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Buku tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $bukus->links() }}
            </div>
        </div>
    </div>
</x-app-layout>