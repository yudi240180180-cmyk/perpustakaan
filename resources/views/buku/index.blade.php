<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Buku
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <form method="GET" action="{{ route('buku.index') }}" class="d-flex">
                        <input type="text" name="cari" value="{{ $keyword }}" class="form-control me-2" placeholder="Cari judul/penulis/kategori...">
                        <button type="submit" class="btn btn-outline-primary">Cari</button>
                    </form>
                    <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ISBN</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bukus as $buku)
                            <tr>
                                <td>{{ $buku->isbn }}</td>
                                <td>{{ $buku->judul_buku }}</td>
                                <td>{{ $buku->penulis }}</td>
                                <td>{{ $buku->penerbit }}</td>
                                <td>{{ $buku->tahun_terbit }}</td>
                                <td>{{ $buku->kategori }}</td>
                                <td>{{ $buku->stok }}</td>
                                <td>
                                    @if ($buku->stok > 0)
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Kosong</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('buku.edit', $buku->id_buku) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('buku.destroy', $buku->id_buku) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center">Belum ada data buku.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $bukus->links() }}
            </div>
        </div>
    </div>
</x-app-layout>