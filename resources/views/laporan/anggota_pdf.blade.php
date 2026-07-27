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
    <h2>Laporan Data Anggota</h2>
    <p>Tanggal cetak: {{ date('d-m-Y') }}</p>

    <table>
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
</body>
</html>