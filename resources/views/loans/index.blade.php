<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - Library Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none !important; } .ml-72 { margin-left: 0 !important; } }
    </style>
</head>
<body class="bg-slate-50 flex">
    <div class="w-72 bg-slate-900 min-h-screen p-8 text-white fixed no-print">
        <h1 class="text-2xl font-black mb-12 uppercase italic text-blue-400">LIBRARY ADMIN</h1>
        <nav class="space-y-6">
            <a href="{{ route('dashboard') }}" class="block p-4 rounded-2xl hover:bg-slate-800 font-bold text-slate-400 uppercase text-[10px]">🏠 Dashboard</a>
            <a href="{{ route('admin.books.index') }}" class="block p-4 rounded-2xl hover:bg-slate-800 font-bold text-slate-400 uppercase text-[10px]">📚 Data Buku</a>
            <a href="{{ route('members.index') }}" class="block p-4 rounded-2xl hover:bg-slate-800 font-bold text-slate-400 uppercase text-[10px]">👥 Data Anggota</a>
            <a href="{{ route('loans.index') }}" class="block p-4 rounded-2xl bg-blue-600 font-bold text-[10px] uppercase shadow-lg shadow-blue-500/20">📑 Transaksi</a>
        </nav>
    </div>

    <div class="flex-1 ml-72 p-12">
        <div class="flex justify-between items-center mb-10 no-print">
            <div>
                <h2 class="text-5xl font-black text-slate-800 uppercase tracking-tighter">Laporan Transaksi</h2>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('loans.create') }}" class="bg-blue-600 text-white px-8 py-5 rounded-[24px] font-black uppercase text-[11px] tracking-widest shadow-xl shadow-blue-500/30 hover:bg-blue-700 transition">
                    + Pinjam Buku
                </a>
                <button onclick="window.print()" class="bg-emerald-500 text-white px-8 py-5 rounded-[24px] font-black uppercase text-[11px] tracking-widest shadow-xl shadow-emerald-500/30 hover:bg-emerald-600 transition">
                    🖨️ Cetak Laporan
                </button>
            </div>
        </div>

        <div class="bg-white rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b">
                        <th class="p-8 text-[11px] font-black text-slate-400 uppercase tracking-[0.15em]">Peminjam</th>
                        <th class="p-8 text-[11px] font-black text-slate-400 uppercase tracking-[0.15em]">Buku</th>
                        <th class="p-8 text-[11px] font-black text-slate-400 uppercase tracking-[0.15em]">Tgl Pinjam</th>
                        <th class="p-8 text-[11px] font-black text-slate-400 uppercase tracking-[0.15em]">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($loans as $loan)
                    <tr>
                        <td class="p-8 font-extrabold text-slate-800 uppercase">{{ $loan->peminjam }}</td>
                        <td class="p-8 font-bold text-slate-400 italic uppercase">{{ $loan->buku }}</td>
                        <td class="p-8 text-slate-500 font-semibold">{{ $loan->tgl_pinjam }}</td>
                        <td class="p-8">
                            <span class="bg-orange-100 text-orange-600 px-6 py-2 rounded-full text-[10px] font-black uppercase border border-orange-200">
                                {{ $loan->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-20 text-center text-slate-300 font-black uppercase italic">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>