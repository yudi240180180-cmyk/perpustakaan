<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2>Laporan Pengembalian</h2>
    <p>Tanggal cetak: {{ date('d-m-Y') }}</p>

    <table>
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
</body>
</html>