<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;

// 1. ARAHKAN KE LOGIN
Route::get('/', function () { return redirect()->route('login'); });

// 2. AUTHENTICATION
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. AREA SETELAH LOGIN (PROTECTED)
Route::middleware(['auth'])->group(function () {
    
    // DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalBuku' => \App\Models\Book::count() ?? 0,
            'totalAnggota' => \App\Models\Member::count() ?? 0
        ]);
    })->name('dashboard');

    // KATALOG (UNTUK USER)
    Route::get('/katalog', [BookController::class, 'indexUser'])->name('katalog.index');

    // MANAJEMEN BUKU (UNTUK ADMIN)
    Route::get('/admin/books', [BookController::class, 'indexAdmin'])->name('admin.books.index');
    Route::get('/admin/books/create', [BookController::class, 'create'])->name('admin.books.create');
    Route::post('/admin/books/store', [BookController::class, 'store'])->name('books-management.store');
    Route::delete('/admin/books/{id}', [BookController::class, 'destroy'])->name('admin.books.destroy');

    // ANGGOTA & TRANSAKSI (BIAR TIDAK ERROR LAGI)
    Route::resource('members', MemberController::class);
    
    // Ini rute yang tadi bikin error karena tidak ada
    Route::get('/admin/loans', function() { 
        return "Halaman Transaksi Sedang Dikembangkan"; 
    })->name('loans.index'); 
});