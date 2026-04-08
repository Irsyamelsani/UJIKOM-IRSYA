<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku - Library Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-10">
    <div class="max-w-6xl mx-auto bg-white p-10 rounded-[40px] shadow-2xl border border-slate-200">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-black uppercase italic text-slate-800 underline decoration-blue-500 decoration-8 text-center">Data Tabel Admin</h1>
            
            <a href="{{ route('admin.books.create') }}" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold hover:scale-105 transition shadow-lg shadow-blue-500/30 uppercase text-xs tracking-widest">
                + Tambah Buku
            </a>
        </div>

        <table class="w-full text-left">
            <thead>
                <tr class="border-b-4 border-slate-900 text-slate-400 uppercase text-[10px] tracking-widest font-black">
                    <th class="pb-6">Judul Buku</th>
                    <th class="pb-6">Penulis</th>
                    <th class="pb-6 text-center">Stok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($books as $book)
                <tr class="hover:bg-slate-50 transition">
                    <td class="py-6 font-black text-slate-800 uppercase italic">{{ $book->judul }}</td>
                    <td class="py-6 font-bold text-slate-500">{{ $book->penulis }}</td>
                    <td class="py-6 text-center">
                        <span class="bg-slate-100 px-4 py-1 rounded-full font-black text-xs">{{ $book->stok }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-8">
            <a href="{{ route('dashboard') }}" class="text-slate-400 font-bold uppercase text-[10px] hover:text-blue-500 tracking-tighter">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>