<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - Library Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans text-slate-800">
    <div class="flex">
        <div class="w-64 bg-slate-900 min-h-screen p-6 text-white shadow-2xl">
            <h1 class="text-xl font-black mb-10 uppercase tracking-tighter italic">Library <span class="text-blue-400">Pro</span></h1>
            <nav class="space-y-4">
                <a href="{{ route('books.index') }}" class="block p-4 rounded-2xl hover:bg-slate-800 transition font-bold text-slate-400">Data Buku</a>
                <a href="{{ route('members.index') }}" class="block p-4 rounded-2xl bg-blue-600 shadow-lg shadow-blue-500/50 font-bold text-white">Data Anggota</a>
                <a href="{{ route('loans.index') }}" class="block p-4 rounded-2xl hover:bg-slate-800 transition font-bold text-slate-400">Transaksi</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-10">
                    @csrf
                    <button class="w-full text-left p-4 text-rose-400 font-bold hover:bg-rose-500/10 rounded-2xl transition uppercase text-xs tracking-widest">Logout</button>
                </form>
            </nav>
        </div>

        <div class="flex-1 p-10">
            @if(session('success'))
                <div class="bg-emerald-100 text-emerald-600 p-4 rounded-2xl mb-6 font-bold shadow-sm border border-emerald-200">
                    <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-4xl font-black tracking-tighter uppercase">Kelola Anggota</h2>
                    <p class="text-slate-400 font-bold italic text-sm">Daftar Siswa Perpustakaan Digital</p>
                </div>
                <button onclick="document.getElementById('modalMember').classList.remove('hidden')" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-black shadow-xl hover:bg-blue-700 transition transform hover:-translate-y-1 active:scale-95 text-xs uppercase tracking-widest">
                    <i class="fa-solid fa-plus mr-2"></i> Anggota Baru
                </button>
            </div>

            <div class="bg-white rounded-[32px] shadow-2xl overflow-hidden border border-slate-100">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b-2 border-slate-100">
                        <tr>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Nama Siswa</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Email Address</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 text-center tracking-widest">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $m)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                            <td class="p-6 font-black text-slate-700 tracking-tight text-lg">{{ $m->name }}</td>
                            <td class="p-6 text-slate-500 font-medium italic">{{ $m->email }}</td>
                            <td class="p-6 text-center">
                                <form action="{{ route('members.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus anggota ini?')">
                                    @csrf @method('DELETE')
                                    <button class="bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white p-3 rounded-xl transition shadow-sm">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-20 text-center text-slate-300">
                                <i class="fa-solid fa-user-slash text-6xl mb-4 block opacity-20"></i>
                                <p class="font-bold uppercase tracking-widest text-xs">Belum ada anggota terdaftar</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modalMember" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-[40px] p-10 w-full max-w-md shadow-2xl border-t-8 border-blue-600">
            <h3 class="text-2xl font-black mb-6 uppercase tracking-tighter text-center italic">Tambah Siswa</h3>
            <form action="{{ route('members.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Contoh: Irsyamelsani" class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-blue-500 font-bold transition" required>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Email Address</label>
                    <input type="email" name="email" placeholder="siswa@sekolah.com" class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-blue-500 font-bold transition" required>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Password</label>
                    <input type="password" name="password" placeholder="Min. 6 karakter" class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-blue-500 font-bold transition" required>
                </div>
                <div class="flex gap-4 mt-8">
                    <button type="button" onclick="document.getElementById('modalMember').classList.add('hidden')" class="flex-1 p-4 font-black text-slate-400 uppercase text-xs tracking-widest hover:text-rose-500 transition">Batal</button>
                    <button type="submit" class="flex-1 bg-blue-600 text-white p-4 rounded-2xl font-black shadow-lg shadow-blue-500/40 uppercase text-xs tracking-widest hover:bg-blue-700">Simpan Anggota</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>