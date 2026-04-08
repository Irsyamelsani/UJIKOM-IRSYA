<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-10">
    <div class="max-w-6xl mx-auto bg-white p-10 rounded-[40px] shadow-2xl">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-black uppercase tracking-tighter">Data Peminjaman</h1>
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-slate-400 hover:text-black uppercase tracking-widest">← Kembali</a>
        </div>

        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black uppercase text-slate-400 border-b">
                    <th class="pb-4">Nama Peminjam</th>
                    <th class="pb-4">Judul Buku</th>
                    <th class="pb-4">Tgl Pinjam</th>
                    <th class="pb-4">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm font-bold text-slate-700">
                <tr class="border-b">
                    <td class="py-6" colspan="4 text-center text-slate-300 italic">Belum ada transaksi yang tercatat.</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>