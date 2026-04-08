<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota - Library Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex">

    <div class="w-72 bg-slate-900 min-h-screen p-8 text-white fixed shadow-2xl">
        <h1 class="text-2xl font-black mb-12 uppercase italic text-blue-400 border-b border-slate-800 pb-4">Library Admin</h1>
        <nav class="space-y-6">
            <a href="{{ route('dashboard') }}" class="block p-4 rounded-2xl hover:bg-slate-800 transition font-bold text-slate-400 uppercase text-xs">🏠 Dashboard</a>
            <a href="{{ route('admin.books.index') }}" class="block p-4 rounded-2xl hover:bg-slate-800 transition font-bold text-slate-400 uppercase text-xs">📚 Data Buku</a>
            <a href="{{ route('members.index') }}" class="block p-4 rounded-2xl bg-blue-600 font-bold text-xs uppercase shadow-lg shadow-blue-500/20">👥 Data Anggota</a>
            <a href="{{ route('loans.index') }}" class="block p-4 rounded-2xl hover:bg-slate-800 transition font-bold text-slate-400 uppercase text-xs">📑 Transaksi</a>
        </nav>
    </div>

    <div class="flex-1 ml-72 p-12">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-4xl font-black text-slate-800 uppercase tracking-tighter">Daftar Anggota</h2>
                <p class="text-slate-400 font-medium">Data member aktif perpustakaan.</p>
            </div>
            <a href="{{ route('members.create') }}" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition">
                + Tambah Anggota
            </a>
        </div>

        <div class="bg-white rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase">ID</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase">Nama</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase">Email</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($members as $m)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-6 font-bold text-blue-600 text-sm">#{{ $m->id }}</td>
                        <td class="p-6 font-bold text-slate-800 text-sm uppercase">{{ $m->nama }}</td>
                        <td class="p-6 text-slate-500 text-sm">{{ $m->email }}</td>
                        <td class="p-6 text-right">
                            <form action="{{ route('members.destroy', $m->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-500 font-black text-[10px] uppercase hover:underline" onclick="return confirm('Hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-12 text-center text-slate-400 italic">Data Kosong. Klik Tambah di atas!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>