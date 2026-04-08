<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Pinjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-10">
    <div class="max-w-xl mx-auto bg-white p-12 rounded-[40px] shadow-2xl">
        <h2 class="text-3xl font-black text-center mb-10 uppercase italic">Form Pinjam Buku</h2>
        <form action="{{ route('loans.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block font-black uppercase text-[10px] mb-2 text-slate-400 tracking-widest">Nama Peminjam</label>
                <input type="text" name="peminjam" required class="w-full p-5 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-blue-500 font-bold">
            </div>
            <div>
                <label class="block font-black uppercase text-[10px] mb-2 text-slate-400 tracking-widest">Judul Buku</label>
                <input type="text" name="buku" required class="w-full p-5 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-blue-500 font-bold">
            </div>
            <div>
                <label class="block font-black uppercase text-[10px] mb-2 text-slate-400 tracking-widest">Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" value="{{ date('Y-m-d') }}" required class="w-full p-5 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-blue-500 font-bold">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white p-6 rounded-2xl font-black uppercase tracking-widest hover:bg-blue-700 transition">Simpan Transaksi</button>
        </form>
    </div>
</body>
</html>