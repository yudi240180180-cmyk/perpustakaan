<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catat Pengembalian</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($peminjamans->isEmpty())
                    <p class="text-muted">Tidak ada peminjaman yang sedang aktif untuk dikembalikan.</p>
                @else
                    <form action="{{ route('pengembalian.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Pilih Peminjaman</label>
                            <select name="id_peminjaman" class="form-select">
                                <option value="">-- Pilih Peminjaman --</option>
                                @foreach ($peminjamans as $peminjaman)
                                    <option value="{{ $peminjaman->id_peminjaman }}" {{ old('id_peminjaman') == $peminjaman->id_peminjaman ? 'selected' : '' }}>
                                        {{ $peminjaman->anggota->nama_anggota }} — {{ $peminjaman->buku->judul_buku }}
                                        (Batas kembali: {{ $peminjaman->tanggal_kembali->format('d-m-Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Pengembalian</label>
                            <input type="date" name="tanggal_pengembalian" value="{{ old('tanggal_pengembalian', date('Y-m-d')) }}" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>