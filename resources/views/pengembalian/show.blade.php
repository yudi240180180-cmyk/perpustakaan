<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pengembalian</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <table class="table table-borderless">
                    <tr><th>Anggota</th><td>: {{ $pengembalian->peminjaman->anggota->nama_anggota }}</td></tr>
                    <tr><th>Buku</th><td>: {{ $pengembalian->peminjaman->buku->judul_buku }}</td></tr>
                    <tr><th>Tanggal Pinjam</th><td>: {{ $pengembalian->peminjaman->tanggal_pinjam->format('d-m-Y') }}</td></tr>
                    <tr><th>Batas Tanggal Kembali</th><td>: {{ $pengembalian->peminjaman->tanggal_kembali->format('d-m-Y') }}</td></tr>
                    <tr><th>Tanggal Pengembalian Aktual</th><td>: {{ $pengembalian->tanggal_pengembalian->format('d-m-Y') }}</td></tr>
                    <tr><th>Denda</th><td>: Rp {{ number_format($pengembalian->jumlah_denda, 0, ',', '.') }}</td></tr>
                </table>
                <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>