<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perpustakaan</title>
    <style>
        body { font-family: sans-serif; padding: 40px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        .header { text-align: center; border-bottom: 3px double #000; margin-bottom: 20px; padding-bottom: 10px; }
        @media print { .btn-back { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1 style="margin:0;">LAPORAN PEMINJAMAN BUKU</h1>
        <h2 style="margin:0;">PERPUSTAKAAN DIGITAL PRO</h2>
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $index => $loan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $loan->user->name }}</td>
                <td>{{ $loan->book->judul }}</td>
                <td>{{ $loan->loan_date }}</td>
                <td>{{ $loan->return_date ?? '-' }}</td>
                <td style="text-transform: uppercase;">{{ $loan->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <button onclick="window.history.back()" class="btn-back" style="margin-top:20px; padding:10px 20px;">Kembali</button>
</body>
</html>