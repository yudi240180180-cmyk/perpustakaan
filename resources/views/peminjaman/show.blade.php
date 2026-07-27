<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Peminjaman</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <table class="table table-borderless">
                    <tr><th>Anggota</th><td>: {{ $peminjaman->anggota->nama_anggota }}</td></tr>
                    <tr><th>Buku</th><td>: {{ $peminjaman->buku->judul_buku }}</td></tr>
                    <tr><th>Tanggal Pinjam</th><td>: {{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}</td></tr>
                    <tr><th>Tanggal Kembali</th><td>: {{ $peminjaman->tanggal_kembali->format('d-m-Y') }}</td></tr>
                    <tr><th>Status</th><td>: {{ ucfirst($peminjaman->status) }}</td></tr>
                </table>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>