<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="list-group">
                    <a href="{{ route('laporan.buku') }}" class="list-group-item list-group-item-action">📚 Laporan Data Buku</a>
                    <a href="{{ route('laporan.anggota') }}" class="list-group-item list-group-item-action">👤 Laporan Data Anggota</a>
                    <a href="{{ route('laporan.peminjaman') }}" class="list-group-item list-group-item-action">📖 Laporan Peminjaman</a>
                    <a href="{{ route('laporan.pengembalian') }}" class="list-group-item list-group-item-action">🔄 Laporan Pengembalian</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>