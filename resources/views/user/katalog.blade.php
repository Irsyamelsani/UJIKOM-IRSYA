<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50">
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b p-6 flex justify-between items-center px-12">
        <h1 class="text-2xl font-black text-blue-600 tracking-tighter italic">LIBRARY.</h1>
        <div class="space-x-8 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
            <a href="#" class="text-blue-600">Katalog</a>
            <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Login Admin</a>
        </div>
    </nav>

    <div class="p-12 max-w-7xl mx-auto">
        <div class="mb-16">
            <h2 class="text-6xl font-extrabold text-slate-900 tracking-tighter uppercase">Katalog Buku</h2>
            <p class="text-slate-400 font-bold mt-4 uppercase text-xs tracking-widest italic">Silahkan pilih buku yang ingin dipinjam.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            @forelse($books as $book)
            <div class="bg-white rounded-[40px] p-8 shadow-xl shadow-slate-200/50 border border-slate-100 hover:-translate-y-3 transition-all duration-500 group">
                <div class="aspect-[3/4] bg-slate-100 rounded-[30px] mb-8 flex items-center justify-center text-6xl group-hover:bg-blue-50 transition-colors">
                    📖
                </div>
                <h3 class="text-xl font-black text-slate-800 uppercase leading-tight">{{ $book->judul }}</h3>
                <p class="text-slate-400 text-[10px] font-black mt-2 uppercase tracking-widest border-b pb-4">{{ $book->penulis }}</p>
                
                <div class="flex justify-between items-center mt-6">
                    <span class="px-4 py-2 rounded-full text-[9px] font-black {{ $book->stok > 0 ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }} uppercase">
                        STOK: {{ $book->stok }}
                    </span>
                    <button class="bg-slate-900 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-blue-600 transition shadow-lg">
                        →
                    </button>
                </div>
            </div>
            @empty
            <p class="col-span-full text-center text-slate-300 font-black uppercase tracking-widest py-20 italic">Belum ada koleksi buku.</p>
            @endforelse
        </div>
    </div>
</body>
</html>