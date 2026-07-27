<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Data Anggota</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('laporan.anggota.pdf') }}" class="btn btn-danger">🖨️ Cetak PDF</a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th><th>Nama</th><th>Jenis Kelamin</th><th>Alamat</th><th>No. Telepon</th><th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($anggotas as $anggota)
                            <tr>
                                <td>{{ $anggota->id_anggota }}</td>
                                <td>{{ $anggota->nama_anggota }}</td>
                                <td>{{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td>{{ $anggota->alamat }}</td>
                                <td>{{ $anggota->no_telepon }}</td>
                                <td>{{ $anggota->email }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>