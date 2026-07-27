<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Anggota
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <form method="GET" action="{{ route('anggota.index') }}" class="d-flex">
                        <input type="text" name="cari" value="{{ $keyword }}" class="form-control me-2" placeholder="Cari nama/ID anggota...">
                        <button type="submit" class="btn btn-outline-primary">Cari</button>
                    </form>
                    <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th>No. Telepon</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($anggotas as $anggota)
                            <tr>
                                <td>{{ $anggota->id_anggota }}</td>
                                <td>{{ $anggota->nama_anggota }}</td>
                                <td>{{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td>{{ $anggota->alamat }}</td>
                                <td>{{ $anggota->no_telepon }}</td>
                                <td>{{ $anggota->email }}</td>
                                <td>
                                    <a href="{{ route('anggota.edit', $anggota->id_anggota) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('anggota.destroy', $anggota->id_anggota) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Belum ada data anggota.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $anggotas->links() }}
            </div>
        </div>
    </div>
</x-app-layout>