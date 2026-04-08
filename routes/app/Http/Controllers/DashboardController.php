<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Book::count();
        $totalAnggota = User::where('role', 'siswa')->count();
        $totalPinjam = Loan::where('status', 'dipinjam')->count();
        $recentLoans = Loan::with(['user', 'book'])->latest()->take(5)->get();

        return view('dashboard', compact('totalBuku', 'totalAnggota', 'totalPinjam', 'recentLoans'));
    }
}