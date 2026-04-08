<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Library Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 flex">

    <div class="w-72 bg-slate-900 min-h-screen p-8 text-white fixed shadow-2xl z-50">
        <div class="mb-12">
            <h1 class="text-2xl font-black uppercase italic text-blue-400 tracking-widest border-b border-slate-800 pb-4">
                Library Admin
            </h1>
        </div>
        
        <nav class="space-y-8">
            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4">Utama</p>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-blue-600 font-bold shadow-lg shadow-blue-500/20 transition-all hover:scale-105">
                    <span class="text-xl">🏠</span> Dashboard
                </a>
            </div>

            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4">Master Data</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.books.index') }}" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-800 transition-all font-bold text-slate-400 hover:text-white uppercase text-xs group">
                        <span class="text-lg group-hover:scale-110 transition">📚</span> Data Buku
                    </a>
                    <a href="{{ route('members.index') }}" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-800 transition-all font-bold text-slate-400 hover:text-white uppercase text-xs group">
                        <span class="text-lg group-hover:scale-110 transition">👥</span> Data Anggota
                    </a>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4">Sirkulasi</p>
                <a href="{{ route('loans.index') }}" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-800 transition-all font-bold text-slate-400 hover:text-white uppercase text-xs group">
                    <span class="text-lg group-hover:scale-110 transition">📑</span> Transaksi
                </a>
            </div>

            <div class="pt-10 border-t border-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-4 p-4 text-rose-400 font-bold text-xs uppercase hover:bg-rose-500/10 rounded-2xl transition-all group">
                        <span class="text-lg group-hover:rotate-12 transition">🚪</span> Logout
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <div class="flex-1 ml-72 p-12">
        <header class="flex justify-between items-center mb-12">
            <div>
                <h2 class="text-4xl font-black text-slate-800 uppercase tracking-tighter">Ringkasan Statistik</h2>
                <p class="text-slate-400 font-medium">Selamat bekerja, Admin Perpustakaan.</p>
            </div>
            <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
                <div class="flex items-center gap-3 px-4 py-2">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 font-bold">A</div>
                    <span class="font-bold text-slate-700 text-sm">Administrator</span>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all">📚</div>
                <p class="text-slate-400 font-black uppercase text-[10px] tracking-widest mb-1">Total Koleksi Buku</p>
                <h3 class="text-5xl font-black text-slate-800">{{ $totalBuku }}</h3>
            </div>

            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all">👥</div>
                <p class="text-slate-400 font-black uppercase text-[10px] tracking-widest mb-1">Anggota Aktif</p>
                <h3 class="text-5xl font-black text-slate-800">{{ $totalAnggota ?? 0 }}</h3>
            </div>

            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-amber-600 group-hover:text-white transition-all">📑</div>
                <p class="text-slate-400 font-black uppercase text-[10px] tracking-widest mb-1">Peminjaman Hari Ini</p>
                <h3 class="text-5xl font-black text-slate-800">{{ $totalPinjam ?? 0 }}</h3>
            </div>
        </div>

        <div class="mt-12 bg-gradient-to-br from-blue-900 to-indigo-900 rounded-[40px] p-12 text-white relative overflow-hidden shadow-2xl">
            <div class="relative z-10">
                <span class="bg-blue-500/30 text-blue-200 px-4 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">Update Terbaru</span>
                <h4 class="text-3xl font-bold mt-4 mb-2">Manajemen Perpustakaan Digital</h4>
                <p class="text-blue-200/80 text-lg max-w-xl leading-relaxed">Kelola semua data buku, pendaftaran anggota, hingga laporan transaksi peminjaman dalam satu panel kendali yang terintegrasi.</p>
                <div class="mt-8 flex gap-4">
                    <a href="{{ route('admin.books.index') }}" class="bg-white text-blue-900 px-8 py-3 rounded-2xl font-bold text-sm hover:bg-blue-50 transition">Lihat Semua Buku</a>
                </div>
            </div>
            <div class="absolute right-[-50px] bottom-[-50px] text-[200px] opacity-10 font-black rotate-12 pointer-events-none select-none">LIB</div>
        </div>
    </div>

</body>
</html>