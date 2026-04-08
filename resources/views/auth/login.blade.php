<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Digital Library UKK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-100 h-screen flex items-center justify-center font-sans">
    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-md border-t-8 border-blue-600">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black text-slate-800 uppercase tracking-tighter">
                <i class="fa-solid fa-book-bookmark text-blue-600 mr-2"></i>Login
            </h1>
            <p class="text-slate-400 font-bold text-sm uppercase">Perpustakaan Digital Pro</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-100 text-rose-600 p-4 rounded-xl mb-6 font-bold text-sm italic">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-1">
                <label class="text-xs font-black text-slate-400 uppercase ml-1">Email Address</label>
                <input type="email" name="email" placeholder="admin@ukk.com" class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-blue-500 transition" required>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-slate-400 uppercase ml-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-blue-500 transition" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-black py-4 rounded-2xl shadow-lg hover:bg-blue-700 hover:scale-[1.02] transition-all active:scale-95 uppercase tracking-widest">
                Masuk Sistem <i class="fa-solid fa-arrow-right ml-2"></i>
            </button>
        </form>
    </div>
</body>
</html>