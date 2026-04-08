<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-10">
    <div class="max-w-2xl mx-auto bg-white p-10 rounded-[40px] shadow-2xl border border-slate-100">
        <div class="mb-8">
            <h2 class="text-3xl font-black text-blue-600 uppercase tracking-tighter">TAMBAH BUKU BARU</h2>
        </div>

        <form action="{{ route('books-management.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black text-slate-500 uppercase mb-2">Judul Buku</label>
                <input type="text" name="judul" class="w-full p-4 rounded-2xl border border-slate-100 bg-slate-50 outline-none font-bold" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase mb-2">Penulis</label>
                    <input type="text" name="penulis" class="w-full p-4 rounded-2xl border border-slate-100 bg-slate-50 outline-none font-bold" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase mb-2">Penerbit</label>
                    <input type="text" name="penerbit" class="w-full p-4 rounded-2xl border border-slate-100 bg-slate-50 outline-none font-bold" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase mb-2">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="w-full p-4 rounded-2xl border border-slate-100 bg-slate-50 outline-none font-bold" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase mb-2">Stok</label>
                    <input type="number" name="stok" class="w-full p-4 rounded-2xl border border-slate-100 bg-slate-50 outline-none font-bold" required>
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <a href="{{ route('admin.books.index') }}" class="flex-1 text-center p-4 rounded-2xl font-bold text-slate-400 uppercase text-xs border border-slate-100 hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="flex-[2] bg-blue-600 text-white p-4 rounded-2xl font-black uppercase text-xs shadow-lg hover:bg-blue-700 transition">Simpan Koleksi</button>
            </div>
        </form>
    </div>
</body>
</html>