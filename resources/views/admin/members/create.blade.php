<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota - Library Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex">
    <div class="w-72 bg-slate-900 min-h-screen p-8 text-white fixed">
        <h1 class="text-2xl font-black mb-12 uppercase italic text-blue-400 border-b border-slate-800 pb-4">Library Admin</h1>
    </div>

    <div class="flex-1 ml-72 p-12">
        <div class="mb-10 max-w-2xl mx-auto">
            <h2 class="text-4xl font-black text-slate-800 uppercase tracking-tighter text-center">Tambah Anggota</h2>
        </div>

        <div class="bg-white rounded-[40px] p-10 shadow-sm border border-slate-100 max-w-2xl mx-auto">
            <form action="{{ route('members.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Contoh: Andi Wijaya" required class="w-full bg-slate-50 border border-slate-200 p-4 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase mb-2">Email</label>
                    <input type="email" name="email" placeholder="andi@gmail.com" required class="w-full bg-slate-50 border border-slate-200 p-4 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase mb-2">Alamat</label>
                    <input type="text" name="alamat" placeholder="Subang, Jawa Barat" required class="w-full bg-slate-50 border border-slate-200 p-4 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white p-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-lg hover:bg-blue-700 transition">
                    Simpan Anggota
                </button>
                <div class="text-center">
                    <a href="{{ route('members.index') }}" class="text-slate-400 text-[10px] font-bold uppercase hover:text-slate-600">Batal & Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>