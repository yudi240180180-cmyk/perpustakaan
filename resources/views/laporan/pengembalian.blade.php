<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Pengembalian</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('laporan.pengembalian.pdf') }}" class="btn btn-danger">🖨️ Cetak PDF</a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th><th>Anggota</th><th>Buku</th><th>Tgl Kembali (Seharusnya)</th><th>Tgl Pengembalian</th><th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengembalians as $p)
                            <tr>
                                <td>{{ $p->id_pengembalian }}</td>
                                <td>{{ $p->peminjaman->anggota->nama_anggota }}</td>
                                <td>{{ $p->peminjaman->buku->judul_buku }}</td>
                                <td>{{ $p->peminjaman->tanggal_kembali->format('d-m-Y') }}</td>
                                <td>{{ $p->tanggal_pengembalian->format('d-m-Y') }}</td>
                                <td>Rp {{ number_format($p->jumlah_denda, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>